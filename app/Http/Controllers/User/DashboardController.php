<?php

namespace App\Http\Controllers\User;

use App\Models\Donation;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller; // ✅ هذا السطر مهم
use App\Models\BloodType;
use App\Models\DonationRequest;
use App\Models\Govs;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Psy\Command\Command;

class DashboardController extends Controller
{
    public function login_2()
    {
        $bloodTypes = BloodType::all();
        return view('auth.login_2', compact('bloodTypes'));
    }
    public function indexUser()
    {
        $donor = User::where('id', auth()->id())->first();
        $governorates = Govs::all();
        $donor_count = Donation::where('donor_id', auth()->id())->count();
        $lastDonation = Donation::where('donor_id', auth()->id())
            ->latest('created_at') // الأحدث حسب تاريخ الإنشاء
            ->first();
        if ($lastDonation) {
            $daysSinceLastDonation = Carbon::now()->diffInDays($lastDonation->created_at);
        } else {
            $daysSinceLastDonation = null; 
        };
        $hospitalsDonatedTo = Donation::where('donor_id', auth()->id())
            ->distinct('hospital_id')
            ->count('hospital_id');

        $lastDonation = Donation::with('hospital')
            ->where('donor_id', auth()->id())
            ->latest('date')
            ->first();
        $donations = Donation::with(['donationRequest.hospital'])
            ->where('donor_id', auth()->id())
            ->orderBy('date', 'desc')
            ->take(2)
            ->get();
        return view('User.indexUser', compact('governorates', 'lastDonation', 'donor', 'donor_count', 'daysSinceLastDonation', 'hospitalsDonatedTo', 'donations'));
    }

    public function store(Request $request)
    {
        // التحقق من البيانات المدخلة


        return redirect()->back()->with('success', 'تم إنشاء الطلب بنجاح');
    }

    public function Notifications_user($id)
    {
        $donation_requests = DonationRequest::findOrFail($id);

        $notificationIDs = DB::table('notifications')
            ->where('data->donationRequest_id', $id)->where('notifiable_id', Auth::user()->id)
            ->pluck('id');

        // تحديث الحالة إلى مقروءة
        DB::table('notifications')
            ->whereIn('id', $notificationIDs)
            ->update(['read_at' => now()]);

        // return $donation_requests;
        return view('User.Donation_details', compact('donation_requests'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'phone'      => 'required|string|max:20',
            'email'      => 'required|email',
            'gender'     => 'required|in:male,female',
            'blood_type' => 'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'address'    => 'required|string|max:255',
        ]);

        $donor = User::findOrFail($id);

        if ($donor->id !== auth()->id()) {
            abort(403);
        }

        $donor->update([
            'name'       => $request->name,
            'phone'      => $request->phone,
            'email'      => $request->email,
            'gender'     => $request->gender,
            'blood_type' => $request->blood_type,
            'address'    => $request->address,
        ]);

        return redirect()->route('index_User')->with('success', 'تم تحديث البيانات بنجاح');
    }
}
