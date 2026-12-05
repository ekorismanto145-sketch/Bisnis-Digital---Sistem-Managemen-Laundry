<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function pos(): View
    {
        if (! Auth::user()->isKasir()) {
            abort(403, 'Halaman POS hanya untuk Kasir.');
        }

        $services = Service::where('is_active', true)->get();
        $vouchers = Voucher::where('is_active', true)->where('quota', '>', 0)->get();

        return view('transactions.pos', compact('services', 'vouchers'));
    }

    public function create(): View
    {
        $user = Auth::user();
        if ($user->isAdmin()) {
            abort(403, 'Admin tidak perlu membuat transaksi baru.');
        }
        $services = Service::where('is_active', true)->get();
        $vouchers = Voucher::where('is_active', true)->where('quota', '>', 0)->get();
        $customers = $user->isStaff()
            ? User::where('role', 'pelanggan')->orderBy('name')->get()
            : collect();

        return view('transactions.create', compact('user', 'services', 'vouchers', 'customers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();
        if ($user->isAdmin()) {
            abort(403, 'Admin tidak perlu membuat transaksi baru.');
        }

        $data = $request->validate([
            'customer_id' => ['nullable', 'exists:users,id'],
            'customer_name' => ['nullable', 'string', 'min:4', 'max:255', 'regex:/^[a-zA-Z\s]+$/'],
            'customer_phone' => ['nullable', 'string', 'min:10', 'max:15', 'regex:/^[0-9]+$/'],
            'service_id' => ['required', 'exists:services,id'],
            'weight' => ['required', 'numeric', 'min:0.5', 'max:200'],
            'speed' => ['required', 'in:reguler,express'],
            'delivery_type' => ['required', 'in:drop_point,antar_jemput'],
            'delivery_address' => ['nullable', 'string', 'max:500'],
            'distance_km' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'use_points' => ['nullable', 'boolean'],
            'voucher_code' => ['nullable', 'string', 'max:50'],
            'payment_method' => ['required', 'in:cash,qris,transfer'],
            'payment_status' => ['nullable', 'in:Belum Lunas,Lunas'],
            'payment_proof' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'customer_name.min' => 'Nama pelanggan minimal 4 huruf.',
            'customer_name.regex' => 'Nama pelanggan hanya boleh berisi huruf dan spasi.',
            'customer_phone.min' => 'Nomor HP pelanggan minimal 10 digit.',
            'customer_phone.max' => 'Nomor HP pelanggan maksimal 15 digit.',
            'customer_phone.regex' => 'Nomor HP pelanggan hanya boleh berisi angka.',
            'weight.min' => 'Berat cucian minimal 0.5 Kg.',
            'weight.max' => 'Berat cucian maksimal 200 Kg.',
        ]);

        $service = Service::findOrFail($data['service_id']);
        $targetUser = null;

        if ($user->isStaff()) {
            if (! empty($data['customer_id'])) {
                $targetUser = User::find($data['customer_id']);
            }
            $customerName = $targetUser?->name ?? ($data['customer_name'] ?: 'Pelanggan Umum');
            $customerPhone = $targetUser?->phone ?? ($data['customer_phone'] ?? '-');
        } else {
            $targetUser = $user;
            $customerName = $user->name;
            $customerPhone = $user->phone ?? '-';
        }

        $weight = (float) $data['weight'];
        $subtotal = (int) round($weight * $service->price_per_kg);
        $expressFee = $data['speed'] === 'express' ? (int) round($weight * 2000) : 0;
        $distanceKm = (float) ($data['distance_km'] ?? 0);
        $deliveryFee = 0;
        if ($data['delivery_type'] === 'antar_jemput') {
            $extraKm = $distanceKm > 1 ? (int) ceil($distanceKm - 1) : 0;
            $deliveryFee = 5000 + ($extraKm * 1000);
        }
        $notes = $data['notes'] ?? '';
        if ($data['delivery_type'] === 'antar_jemput' && ! empty($data['delivery_address'])) {
            $notes = trim("Alamat Antar-Jemput: {$data['delivery_address']}" . ($distanceKm > 0 ? " ({$distanceKm} km)" : '') . ($notes ? "\nCatatan: {$notes}" : ''));
        }

        $pointsUsed = 0;
        $pointsDiscount = 0;
        if ($targetUser && $request->boolean('use_points') && $targetUser->points >= 10) {
            $pointsUsed = 10;
            $pointsDiscount = $service->price_per_kg; // Gratis 1 Kg
            $targetUser->decrement('points', 10);
        }

        $beforeVoucher = max(0, ($subtotal + $expressFee + $deliveryFee) - $pointsDiscount);

        $voucherCode = null;
        $voucherDiscount = 0;
        if (! empty($data['voucher_code'])) {
            $voucher = Voucher::where('code', strtoupper(trim($data['voucher_code'])))
                ->where('is_active', true)
                ->where('quota', '>', 0)
                ->first();

            if (! $voucher) {
                return back()->withErrors(['voucher_code' => 'Voucher tidak aktif atau kuota sudah habis.'])->withInput();
            }

            if ($beforeVoucher < $voucher->min_transaction) {
                return back()->withErrors(['voucher_code' => 'Minimal transaksi untuk voucher ' . $voucher->code . ' adalah Rp ' . number_format($voucher->min_transaction, 0, ',', '.') . '.'])->withInput();
            }

            $voucherCode = $voucher->code;
            $voucherDiscount = (int) round($beforeVoucher * ($voucher->discount_percent / 100));
            $voucher->decrement('quota');
        }

        $totalPrice = max(0, $beforeVoucher - $voucherDiscount);
        $paymentProofPath = null;
        if ($request->hasFile('payment_proof')) {
            $file = $request->file('payment_proof');
            $filename = 'proof_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/payments'), $filename);
            $paymentProofPath = 'uploads/payments/' . $filename;
        }

        if ($data['payment_method'] !== 'cash') {
            $paymentStatus = 'Lunas';
        } else {
            $paymentStatus = ($user->isStaff() && ! empty($data['payment_status']))
                ? $data['payment_status']
                : 'Belum Lunas';
        }

        $invoiceCode = 'RAVF-' . now()->format('Ymd') . '-' . str_pad((string) (Transaction::count() + 1), 3, '0', STR_PAD_LEFT);

        $transaction = Transaction::create([
            'invoice_code' => $invoiceCode,
            'user_id' => $targetUser?->id,
            'customer_name' => $customerName,
            'customer_phone' => $customerPhone,
            'service_id' => $service->id,
            'weight' => $weight,
            'speed' => $data['speed'],
            'delivery_type' => $data['delivery_type'],
            'express_fee' => $expressFee,
            'delivery_fee' => $deliveryFee,
            'points_used' => $pointsUsed,
            'points_discount' => $pointsDiscount,
            'voucher_code' => $voucherCode,
            'voucher_discount' => $voucherDiscount,
            'total_price' => $totalPrice,
            'payment_method' => $data['payment_method'],
            'payment_status' => $paymentStatus,
            'payment_proof' => $paymentProofPath,
            'laundry_status' => 'Diterima',
            'notes' => $notes ?: null,
            'estimated_finish' => $data['speed'] === 'express' ? now()->addDay() : now()->addDays(2),
        ]);

        if ($paymentStatus === 'Lunas' && $targetUser) {
            $earnedPoints = (int) floor($totalPrice / 5000);
            if ($earnedPoints > 0) {
                $targetUser->increment('points', $earnedPoints);
            }
        }

        return redirect()->route('transactions.nota', $transaction)->with('success', 'Transaksi berhasil dibuat!');
    }

    public function history(Request $request): View
    {
        $user = Auth::user();
        $query = Transaction::with('service')->latest();

        if (! $user->isStaff()) {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('dari')) {
            $query->whereDate('created_at', '>=', $request->query('dari'));
        }
        if ($request->filled('sampai')) {
            $query->whereDate('created_at', '<=', $request->query('sampai'));
        }
        if ($request->filled('q')) {
            $q = $request->query('q');
            $query->where(function ($sub) use ($q) {
                $sub->where('invoice_code', 'like', "%{$q}%")
                    ->orWhere('customer_name', 'like', "%{$q}%");
            });
        }

        $transactions = $query->paginate(12)->withQueryString();

        return view('transactions.history', compact('transactions'));
    }

    public function nota(Transaction $transaction): View
    {
        $user = Auth::user();
        if (! $user->isStaff() && $transaction->user_id !== $user->id) {
            abort(403, 'Akses ditolak.');
        }

        $transaction->load('service', 'user');

        return view('transactions.nota', compact('transaction'));
    }

    public function updateStatus(Request $request, Transaction $transaction): RedirectResponse
    {
        if (! Auth::user()->isStaff()) {
            abort(403, 'Hanya Admin atau Kasir yang dapat mengubah status.');
        }

        $data = $request->validate([
            'laundry_status' => ['required', 'in:Diterima,Dicuci,Disetrika,Selesai,Diambil'],
            'payment_status' => ['required', 'in:Belum Lunas,Lunas'],
        ]);

        $wasUnpaid = $transaction->payment_status !== 'Lunas';

        $transaction->update([
            'laundry_status' => $data['laundry_status'],
            'payment_status' => $data['payment_status'],
        ]);

        if ($wasUnpaid && $data['payment_status'] === 'Lunas' && $transaction->user) {
            $earnedPoints = (int) floor($transaction->total_price / 5000);
            if ($earnedPoints > 0) {
                $transaction->user->increment('points', $earnedPoints);
            }
        }

        return back()->with('success', "Status nota {$transaction->invoice_code} berhasil diperbarui.");
    }
}
