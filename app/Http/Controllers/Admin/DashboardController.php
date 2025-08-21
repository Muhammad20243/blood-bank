<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\User;
use Carbon\Carbon;
use App\Models\DonationRequest;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function indexAdmin()
    {
        $hospitalId = auth()->user()->hospital_id;

        $donationQuery = function ($query) use ($hospitalId) {
            $query->where('role_as', '0')->where('hospital_id', $hospitalId);
        };

        $donors_count = User::where('role_as', '0')
            ->where('hospital_id', $hospitalId)->count();

        $currentMonthDonors = User::where('role_as', '0')
            ->where('hospital_id', $hospitalId)
            ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->count();

        $lastMonthDonors = User::where('role_as', '0')
            ->where('hospital_id', $hospitalId)
            ->whereBetween('created_at', [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()])
            ->count();

        $change = $lastMonthDonors == 0 ? ($currentMonthDonors > 0 ? 100 : 0)
            : (($currentMonthDonors - $lastMonthDonors) / $lastMonthDonors) * 100;

        $todayDonations = Donation::whereHas('donor', $donationQuery)
            ->whereDate('created_at', now())->count();

        $yesterdayDonations = Donation::whereHas('donor', $donationQuery)
            ->whereDate('created_at', now()->subDay())->count();

        $changeFromYesterday = $yesterdayDonations == 0 ? ($todayDonations > 0 ? 100 : 0)
            : (($todayDonations - $yesterdayDonations) / $yesterdayDonations) * 100;

        // ✅ تم التعديل هنا
        $thisWeekRequests = DonationRequest::withTrashed()
            ->where('hospital_id', $hospitalId)
            ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->count();

        // ✅ تم التعديل هنا أيضاً
        $lastWeekRequests = DonationRequest::withTrashed()
            ->where('hospital_id', $hospitalId)
            ->whereBetween('created_at', [now()->subWeek()->startOfWeek(), now()->subWeek()->endOfWeek()])
            ->count();

        $requestChangePercent = $lastWeekRequests == 0 ? ($thisWeekRequests > 0 ? 100 : 0)
            : (($thisWeekRequests - $lastWeekRequests) / $lastWeekRequests) * 100;

        $currentMonthDonations = Donation::whereHas('donor', $donationQuery)
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();

        $lastMonthDonations = Donation::whereHas('donor', $donationQuery)
            ->whereYear('created_at', now()->subMonth()->year)
            ->whereMonth('created_at', now()->subMonth()->month)
            ->count();

        $donationChangePercent = $lastMonthDonations == 0 ? ($currentMonthDonations > 0 ? 100 : 0)
            : (($currentMonthDonations - $lastMonthDonations) / $lastMonthDonations) * 100;

        $monthlyDonations = Donation::whereHas('donor', $donationQuery)
            ->select(DB::raw('WEEK(created_at) as week'), DB::raw('COUNT(*) as count'))
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->groupBy('week')
            ->orderBy('week')
            ->get();

        $bloodTypes = Donation::whereHas('donor', $donationQuery)
            ->join('donation_requests', 'donations.donation_requests_id', '=', 'donation_requests.id')
            ->join('blood_types', 'donation_requests.blood_type_id', '=', 'blood_types.id')
            ->select('blood_types.type', DB::raw('COUNT(*) as count'))
            ->groupBy('blood_types.type')
            ->get();

        $donationsChartData = [
            'labels' => $monthlyDonations->pluck('week')->map(fn($week) => 'الأسبوع ' . $week),
            'data' => $monthlyDonations->pluck('count')
        ];

        $bloodTypeChartData = [
            'labels' => $bloodTypes->pluck('type'),
            'data' => $bloodTypes->pluck('count')
        ];

        return view('Admin.indexAdmin', compact(
            'donors_count',
            'change',
            'todayDonations',
            'changeFromYesterday',
            'thisWeekRequests',
            'requestChangePercent',
            'currentMonthDonations',
            'lastMonthDonations',
            'donationChangePercent',
            'donationsChartData',
            'bloodTypeChartData'
        ));
    }
}
