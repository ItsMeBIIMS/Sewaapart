<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Apartment;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalApartments = Apartment::count();
        $availableApartments = Apartment::where('status', 'available')->count();
        $rentedApartments = Apartment::where('status', 'rented')->count();
        $observationApartments = Apartment::where('status', 'observation')->count();
        $pendingBookings = Booking::where('status', 'pending')->count();
        $recentBookings = Booking::with('apartment')->latest()->take(5)->get();

        // -------------------------------------------------------------
        // Grafik Tren Sewa per Bulan (6 Bulan Terakhir)
        // -------------------------------------------------------------
        $monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        $chartLabels = [];
        $chartTotalBookings = [];
        $chartApprovedBookings = [];

        for ($i = 5; $i >= 0; $i--) {
            $targetDate = Carbon::now()->subMonths($i);
            $year = (int) $targetDate->format('Y');
            $month = (int) $targetDate->format('n');

            $chartLabels[] = $monthNames[$month - 1].' '.$year;

            $total = Booking::whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->count();

            $approved = Booking::whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->where('status', 'approved')
                ->count();

            $chartTotalBookings[] = $total;
            $chartApprovedBookings[] = $approved;
        }

        // Perbandingan Tren: Bulan Ini vs Bulan Kemarin
        $thisMonthDate = Carbon::now();
        $lastMonthDate = Carbon::now()->subMonth();

        $currentMonthCount = Booking::whereYear('created_at', $thisMonthDate->year)
            ->whereMonth('created_at', $thisMonthDate->month)
            ->count();

        $lastMonthCount = Booking::whereYear('created_at', $lastMonthDate->year)
            ->whereMonth('created_at', $lastMonthDate->month)
            ->count();

        $diffCount = $currentMonthCount - $lastMonthCount;

        if ($lastMonthCount > 0) {
            $percentageChange = round((abs($diffCount) / $lastMonthCount) * 100, 1);
        } elseif ($currentMonthCount > 0) {
            $percentageChange = 100.0;
        } else {
            $percentageChange = 0.0;
        }

        $trendStatus = $diffCount > 0 ? 'up' : ($diffCount < 0 ? 'down' : 'same');
        $currentMonthName = $monthNames[(int) $thisMonthDate->format('n') - 1].' '.$thisMonthDate->format('Y');
        $lastMonthName = $monthNames[(int) $lastMonthDate->format('n') - 1].' '.$lastMonthDate->format('Y');

        return view('admin.dashboard', compact(
            'totalApartments',
            'availableApartments',
            'rentedApartments',
            'observationApartments',
            'pendingBookings',
            'recentBookings',
            'chartLabels',
            'chartTotalBookings',
            'chartApprovedBookings',
            'currentMonthCount',
            'lastMonthCount',
            'diffCount',
            'percentageChange',
            'trendStatus',
            'currentMonthName',
            'lastMonthName'
        ));
    }
}
