<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        if ($user->isStaff()) {
            $waitingCount = Transaction::where('laundry_status', 'Diterima')->count();
            $processCount = Transaction::whereIn('laundry_status', ['Dicuci', 'Disetrika'])->count();
            $doneCount = Transaction::whereIn('laundry_status', ['Selesai', 'Diambil'])->count();
            $todayRevenue = Transaction::whereDate('created_at', today())
                ->where('payment_status', 'Lunas')
                ->sum('total_price');

            $activeOrders = Transaction::with('service')
                ->whereNotIn('laundry_status', ['Diambil'])
                ->latest()
                ->take(15)
                ->get();

            $chartData = [];
            if ($user->isAdmin()) {
                // Harian (7 hari terakhir)
                $harianLabels = [];
                $harianValues = [];
                for ($i = 6; $i >= 0; $i--) {
                    $date = now()->subDays($i);
                    $harianLabels[] = $date->format('d M');
                    $harianValues[] = (int) Transaction::whereDate('created_at', $date->toDateString())
                        ->where('payment_status', 'Lunas')
                        ->sum('total_price');
                }

                // Mingguan (4 minggu terakhir)
                $mingguanLabels = [];
                $mingguanValues = [];
                for ($i = 3; $i >= 0; $i--) {
                    $start = now()->subWeeks($i)->startOfWeek();
                    $end = now()->subWeeks($i)->endOfWeek();
                    $mingguanLabels[] = $start->format('d M') . ' - ' . $end->format('d M');
                    $mingguanValues[] = (int) Transaction::whereBetween('created_at', [$start, $end])
                        ->where('payment_status', 'Lunas')
                        ->sum('total_price');
                }

                // Bulanan (12 bulan terakhir)
                $bulananLabels = [];
                $bulananValues = [];
                for ($i = 11; $i >= 0; $i--) {
                    $month = now()->subMonths($i);
                    $bulananLabels[] = $month->format('M Y');
                    $bulananValues[] = (int) Transaction::whereYear('created_at', $month->year)
                        ->whereMonth('created_at', $month->month)
                        ->where('payment_status', 'Lunas')
                        ->sum('total_price');
                }

                // Tahunan (5 tahun terakhir)
                $tahunanLabels = [];
                $tahunanValues = [];
                for ($i = 4; $i >= 0; $i--) {
                    $year = now()->subYears($i)->year;
                    $tahunanLabels[] = (string) $year;
                    $tahunanValues[] = (int) Transaction::whereYear('created_at', $year)
                        ->where('payment_status', 'Lunas')
                        ->sum('total_price');
                }

                $chartData = [
                    'harian' => ['labels' => $harianLabels, 'values' => $harianValues],
                    'mingguan' => ['labels' => $mingguanLabels, 'values' => $mingguanValues],
                    'bulanan' => ['labels' => $bulananLabels, 'values' => $bulananValues],
                    'tahunan' => ['labels' => $tahunanLabels, 'values' => $tahunanValues],
                ];
            }

            return view('dashboard', compact(
                'user',
                'waitingCount',
                'processCount',
                'doneCount',
                'todayRevenue',
                'activeOrders',
                'chartData'
            ));
        }

        $waitingCount = Transaction::where('user_id', $user->id)->where('laundry_status', 'Diterima')->count();
        $processCount = Transaction::where('user_id', $user->id)->whereIn('laundry_status', ['Dicuci', 'Disetrika'])->count();
        $doneCount = Transaction::where('user_id', $user->id)->whereIn('laundry_status', ['Selesai', 'Diambil'])->count();
        $totalOrders = Transaction::where('user_id', $user->id)->count();

        $recentOrders = Transaction::with('service')
            ->where('user_id', $user->id)
            ->latest()
            ->take(10)
            ->get();

        return view('dashboard', compact(
            'user',
            'waitingCount',
            'processCount',
            'doneCount',
            'totalOrders',
            'recentOrders'
        ));
    }

    public function storeReview(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:5', 'max:500'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'comment.min' => 'Ulasan minimal 5 karakter.',
            'photo.image' => 'File ulasan harus berupa gambar.',
            'photo.max' => 'Ukuran foto ulasan maksimal 2 MB.',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = 'review_' . Auth::id() . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/reviews'), $filename);
            $photoPath = 'uploads/reviews/' . $filename;
        }

        Review::create([
            'user_id' => Auth::id(),
            'rating' => $data['rating'],
            'comment' => $data['comment'],
            'photo' => $photoPath,
        ]);

        return back()->with('success', 'Terima kasih! Ulasan Anda telah dikirim.');
    }
}
