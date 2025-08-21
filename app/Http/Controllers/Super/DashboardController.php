<?php

namespace App\Http\Controllers\Super;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller; // ✅ هذا السطر مهم
use App\Models\Donation;
use App\Models\User;
use Carbon\Carbon;
use App\Models\DonationRequest;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{

   public function indexSuper()
{
    // إحصائيات المتبرعين - تجاهل المستخدمين غير المتبرعين
    $donors_count = User::where('role_as', '0')->count();

    // حساب نسبة التغيير للمتبرعين (جميع المتبرعين وليس فقط الجدد)
    $currentMonthDonors = User::where('role_as', '0')
        ->where('created_at', '>=', now()->startOfMonth())
        ->where('created_at', '<=', now()->endOfMonth())
        ->count();

    $lastMonthDonors = User::where('role_as', '0')
        ->where('created_at', '>=', now()->subMonth()->startOfMonth())
        ->where('created_at', '<=', now()->subMonth()->endOfMonth())
        ->count();

    // حساب نسبة التغيير للمتبرعين
    if ($lastMonthDonors == 0) {
        $change = $currentMonthDonors > 0 ? 100 : 0;
    } else {
        $change = (($currentMonthDonors - $lastMonthDonors) / $lastMonthDonors) * 100;
    }

    // إحصائيات التبرعات اليومية
    $todayDonations = Donation::whereHas('donor', function($query) {
        $query->where('role_as', '0');
    })->whereDate('created_at', now())->count();

    $yesterday = now()->subDay();
    $yesterdayDonations = Donation::whereHas('donor', function($query) {
        $query->where('role_as', '0');
    })->whereDate('created_at', $yesterday)->count();
    
    // حساب نسبة التغيير اليومية للتبرعات
    if ($yesterdayDonations == 0) {
        $changeFromYesterday = $todayDonations > 0 ? 100 : 0;
    } else {
        $changeFromYesterday = (($todayDonations - $yesterdayDonations) / $yesterdayDonations) * 100;
    }

    // إحصائيات طلبات الدم
    $thisWeekStart = Carbon::now()->startOfWeek();
    $thisWeekEnd = Carbon::now()->endOfWeek();
    $thisWeekRequests = DonationRequest::withTrashed()
        ->whereBetween('created_at', [$thisWeekStart, $thisWeekEnd])
        ->count();

    $lastWeekStart = Carbon::now()->subWeek()->startOfWeek();
    $lastWeekEnd = Carbon::now()->subWeek()->endOfWeek();
    $lastWeekRequests = DonationRequest::withTrashed()
        ->whereBetween('created_at', [$lastWeekStart, $lastWeekEnd])
        ->count();

    $totalRequests = $thisWeekRequests;

    // حساب نسبة تغيير طلبات الدم
    if ($lastWeekRequests == 0) {
        $requestChangePercent = $thisWeekRequests > 0 ? 100 : 0;
    } else {
        $requestChangePercent = (($thisWeekRequests - $lastWeekRequests) / $lastWeekRequests) * 100;
    }

    // إحصائيات التبرعات الشهرية
    $currentMonthDonations = Donation::whereHas('donor', function($query) {
        $query->where('role_as', '0');
    })->whereYear('created_at', now()->year)
        ->whereMonth('created_at', now()->month)
        ->count();

    $lastMonthDonations = Donation::whereHas('donor', function($query) {
        $query->where('role_as', '0');
    })->whereYear('created_at', now()->subMonth()->year)
        ->whereMonth('created_at', now()->subMonth()->month)
        ->count();

    // حساب نسبة التغيير الشهرية للتبرعات
    if ($lastMonthDonations == 0) {
        $donationChangePercent = $currentMonthDonations > 0 ? 100 : 0;
    } else {
        $donationChangePercent = (($currentMonthDonations - $lastMonthDonations) / $lastMonthDonations) * 100;
    }

    // بيانات الرسم البياني للتبرعات خلال الشهر
    $monthlyDonations = Donation::whereHas('donor', function($query) {
        $query->where('role_as', '0');
    })->select(
        DB::raw('WEEK(created_at) as week'),
        DB::raw('COUNT(*) as count')
    )
    ->whereYear('created_at', now()->year)
    ->whereMonth('created_at', now()->month)
    ->groupBy('week')
    ->orderBy('week')
    ->get();

    // بيانات توزيع فصائل الدم
    $bloodTypes = Donation::whereHas('donor', function($query) {
        $query->where('role_as', '0');
    })->join('donation_requests', 'donations.donation_requests_id', '=', 'donation_requests.id')
        ->join('blood_types', 'donation_requests.blood_type_id', '=', 'blood_types.id')
        ->select('blood_types.type', DB::raw('COUNT(*) as count'))
        ->groupBy('blood_types.type')
        ->get();

    // تحضير بيانات الرسوم البيانية
    $donationsChartData = [
        'labels' => $monthlyDonations->pluck('week')->map(function($week) {
            return 'الأسبوع ' . $week;
        }),
        'data' => $monthlyDonations->pluck('count')
    ];

    $bloodTypeChartData = [
        'labels' => $bloodTypes->pluck('type'),
        'data' => $bloodTypes->pluck('count')
    ];

    return view('SuperAdmin.SuperAdmin', compact(
        'donors_count',
        'change',
        'todayDonations',
        'changeFromYesterday',
        'totalRequests',
        'requestChangePercent',
        'currentMonthDonations',
        'lastMonthDonations',
        'donationChangePercent',
        'donationsChartData',
        'bloodTypeChartData'
    ));
}


}
