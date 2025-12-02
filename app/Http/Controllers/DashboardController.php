<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $orders = Order::whereDate('created_at', '>=', now()->subDays(7))->get()
            ->where('status', 'completed');

        // get list date last 7 days
        $today = now();
        $dates = collect();
        $startDate = $today->copy()->subDays(7);
        $endDate = $today;

        for ($i = 7; $i >= 0; $i--) {
            $dates->push($today->copy()->subDays($i)->format('d F Y'));
        }

        $categories = $dates->map(fn($date) => Carbon::parse($date)->format('d F Y'))->toArray();

        $sales = [];
        foreach ($dates as $date) {
            $sales[] = Order::whereDate('created_at', date('Y-m-d', strtotime($date)))
                ->where('status', 'completed')
                ->sum('total_amount');
        }

        

        return view('dashboard', compact('orders', 'categories', 'sales'));
    }
}
