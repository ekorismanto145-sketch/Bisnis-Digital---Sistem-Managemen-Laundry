<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Service;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $services = Service::where('is_active', true)->get();
        $reviews = Review::with('user')->latest()->take(6)->get();
        $avgRating = Review::avg('rating') ?? 0;

        $trackingQuery = trim((string) $request->query('q', ''));
        $trackedOrders = collect();

        if ($trackingQuery !== '') {
            $trackedOrders = Transaction::with('service')
                ->where('invoice_code', 'like', "%{$trackingQuery}%")
                ->orWhere('customer_name', 'like', "%{$trackingQuery}%")
                ->orWhere('customer_phone', 'like', "%{$trackingQuery}%")
                ->latest()
                ->take(10)
                ->get();
        }

        return view('home', compact('services', 'reviews', 'avgRating', 'trackingQuery', 'trackedOrders'));
    }
}
