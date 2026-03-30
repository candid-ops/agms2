<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Vehicle;
use App\Models\Service;
use App\Models\Payment;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_customers' => Customer::count(),
            'total_vehicles'  => Vehicle::count(),
            'active_services' => Service::whereIn('status', ['Pending', 'In Progress'])->count(),
            'completed_today' => Service::where('status', 'Completed')
                                        ->whereDate('updated_at', today())->count(),
            'revenue_today'   => Payment::whereDate('payment_date', today())->sum('amount'),
            'revenue_month'   => Payment::whereMonth('payment_date', now()->month)->sum('amount'),
        ];

        $recentServices  = Service::with(['vehicle.customer'])->latest()->limit(8)->get();
        $pendingServices = Service::with(['vehicle.customer'])
                                  ->where('status', 'Pending')->latest()->limit(5)->get();

        return view('dashboard.index', compact('stats', 'recentServices', 'pendingServices'));
    }
}