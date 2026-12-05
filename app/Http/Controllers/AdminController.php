<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    private function ensureAdmin(): void
    {
        if (! Auth::user()?->isAdmin()) {
            abort(403, 'Akses ditolak! Halaman ini hanya untuk Admin.');
        }
    }

    public function servicesIndex(): View
    {
        $this->ensureAdmin();
        $services = Service::latest()->get();

        return view('admin.services', compact('services'));
    }

    public function vouchersIndex(): View
    {
        $this->ensureAdmin();
        $vouchers = Voucher::latest()->get();

        return view('admin.vouchers', compact('vouchers'));
    }

    public function usersIndex(): View
    {
        $this->ensureAdmin();
        $admins = User::where('role', 'admin')->latest()->get();
        $kasirs = User::where('role', 'kasir')->latest()->get();
        $customers = User::where('role', 'pelanggan')->latest()->get();

        return view('admin.users', compact('admins', 'kasirs', 'customers'));
    }

    public function storeService(Request $request): RedirectResponse
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
            'price_per_kg' => ['required', 'integer', 'min:1000'],
            'unit' => ['required', 'string', 'max:20'],
            'estimated_duration' => ['required', 'string', 'max:50'],
        ]);

        Service::create($data);

        return back()->with('success', 'Layanan baru berhasil ditambahkan.');
    }

    public function updateService(Request $request, Service $service): RedirectResponse
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'price_per_kg' => ['required', 'integer', 'min:1000'],
            'unit' => ['required', 'string', 'max:20'],
            'estimated_duration' => ['required', 'string', 'max:50'],
        ]);

        $service->update($data);

        return back()->with('success', "Layanan {$service->name} berhasil diperbarui.");
    }

    public function deleteService(Service $service): RedirectResponse
    {
        $this->ensureAdmin();
        $service->delete();

        return back()->with('success', 'Layanan berhasil dihapus.');
    }

    public function storeVoucher(Request $request): RedirectResponse
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:vouchers,code'],
            'discount_percent' => ['required', 'integer', 'min:1', 'max:90'],
            'min_transaction' => ['required', 'integer', 'min:0'],
            'quota' => ['required', 'integer', 'min:1'],
        ]);

        $data['code'] = strtoupper(trim($data['code']));
        Voucher::create($data);

        return back()->with('success', 'Voucher promo berhasil ditambahkan.');
    }

    public function updateVoucher(Request $request, Voucher $voucher): RedirectResponse
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:vouchers,code,' . $voucher->id],
            'discount_percent' => ['required', 'integer', 'min:1', 'max:90'],
            'min_transaction' => ['required', 'integer', 'min:0'],
            'quota' => ['required', 'integer', 'min:1'],
        ]);

        $data['code'] = strtoupper(trim($data['code']));
        $voucher->update($data);

        return back()->with('success', "Voucher {$voucher->code} berhasil diperbarui.");
    }

    public function deleteVoucher(Voucher $voucher): RedirectResponse
    {
        $this->ensureAdmin();
        $voucher->delete();

        return back()->with('success', 'Voucher berhasil dihapus.');
    }

    public function toggleVoucherStatus(Voucher $voucher): RedirectResponse
    {
        $this->ensureAdmin();
        $voucher->update(['is_active' => ! $voucher->is_active]);

        return back()->with('success', "Status voucher {$voucher->code} diperbarui.");
    }

    public function storeStaff(Request $request): RedirectResponse
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'name' => ['required', 'string', 'min:4', 'max:255', 'regex:/^[a-zA-Z\s]+$/'],
            'username' => ['required', 'string', 'min:4', 'max:30', 'alpha_dash', 'unique:users,username'],
            'phone' => ['nullable', 'string', 'min:10', 'max:15', 'regex:/^[0-9]+$/'],
            'role' => ['required', 'in:admin,kasir'],
            'password' => ['required', 'string', 'min:8', 'regex:/^(?=.*[A-Za-z])(?=.*\d).+$/'],
        ], [
            'name.min' => 'Nama staf minimal 4 huruf.',
            'name.regex' => 'Nama staf hanya boleh berisi huruf dan spasi.',
            'username.min' => 'Username minimal 4 karakter.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, strip, dan garis bawah.',
            'username.unique' => 'Username sudah digunakan.',
            'phone.regex' => 'Nomor HP hanya boleh berisi angka.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.regex' => 'Password wajib kombinasi huruf dan angka.',
        ]);

        User::create([
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['username'] . '@ravflaundry.test',
            'phone' => $data['phone'] ?? '-',
            'role' => $data['role'],
            'password' => Hash::make($data['password']),
        ]);

        return back()->with('success', 'Staf baru berhasil ditambahkan.');
    }

    public function toggleUserStatus(User $user): RedirectResponse
    {
        $this->ensureAdmin();

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Tidak dapat menonaktifkan akun sendiri.');
        }

        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('success', "Status akun {$user->name} diperbarui.");
    }

    public function laporan(Request $request): View
    {
        $this->ensureAdmin();

        $periode = $request->query('periode', 'mingguan');
        $query = Transaction::with('service')->latest();

        if ($periode === 'mingguan') {
            $query->where('created_at', '>=', now()->subDays(7));
        } elseif ($periode === 'bulanan') {
            $query->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year);
        } elseif ($periode === 'tahunan') {
            $query->whereYear('created_at', now()->year);
        }

        $transactions = $query->get();
        $totalTransaksi = $transactions->count();
        $totalOmset = $transactions->sum('total_price');
        $terbayarLunas = $transactions->where('payment_status', 'Lunas')->sum('total_price');
        $piutang = $transactions->where('payment_status', 'Belum Lunas')->sum('total_price');

        return view('admin.laporan', compact(
            'periode',
            'transactions',
            'totalTransaksi',
            'totalOmset',
            'terbayarLunas',
            'piutang'
        ));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $this->ensureAdmin();

        $transactions = Transaction::with('service')->latest()->get();

        return response()->streamDownload(function () use ($transactions) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Kode Nota', 'Tanggal', 'Pelanggan', 'Layanan', 'Berat (Kg)', 'Total Harga', 'Metode', 'Status Bayar', 'Status Cucian']);

            foreach ($transactions as $t) {
                fputcsv($handle, [
                    $t->invoice_code,
                    $t->created_at->format('Y-m-d H:i'),
                    $t->customer_name,
                    $t->service?->name ?? '-',
                    $t->weight,
                    $t->total_price,
                    strtoupper($t->payment_method),
                    $t->payment_status,
                    $t->laundry_status,
                ]);
            }

            fclose($handle);
        }, 'laporan-laundry-' . now()->format('Ymd') . '.csv');
    }
}
