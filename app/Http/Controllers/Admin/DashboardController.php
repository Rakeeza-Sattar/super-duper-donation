<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\User;
use App\Models\Pledge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:super_admin']);
    }

    public function index()
    {
        // Dashboard Statistics
        $stats = [
            'total_donors' => User::role('donor')->count(),
            'total_donations' => Donation::approved()->sum('amount'),
            'total_anonymous_donations' => Donation::approved()->anonymous()->sum('amount'),
            'total_pledges' => Pledge::active()->count(),
            'pending_donations' => Donation::pending()->count(),
            'monthly_donors' => User::whereHas('pledge', function($q) {
                $q->active();
            })->count(),
        ];

        // Monthly donation trends (last 12 months)
        $monthlyTrends = Donation::approved()
            ->where('created_at', '>=', now()->subMonths(12))
            ->select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('SUM(amount) as total_amount'),
                DB::raw('COUNT(*) as total_count')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Recent donations
        $recentDonations = Donation::with(['user', 'approvedBy'])
            ->latest()
            ->take(10)
            ->get();

        // Donation by payment method
        $paymentMethods = Donation::approved()
            ->select('payment_method', DB::raw('COUNT(*) as count'), DB::raw('SUM(amount) as total'))
            ->groupBy('payment_method')
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'monthlyTrends',
            'recentDonations',
            'paymentMethods'
        ));
    }

    // API endpoint for dashboard data
    public function apiData()
    {
        $stats = [
            'total_donors' => User::role('donor')->count(),
            'total_donations' => Donation::approved()->sum('amount'),
            'total_anonymous_donations' => Donation::approved()->anonymous()->sum('amount'),
            'total_pledges' => Pledge::active()->count(),
        ];

        $monthlyTrends = Donation::approved()
            ->where('created_at', '>=', now()->subMonths(6))
            ->select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('SUM(amount) as total')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return response()->json([
            'success' => true,
            'stats' => $stats,
            'trends' => $monthlyTrends,
        ]);
    }
}