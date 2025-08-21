<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BloodType;
use App\Models\Donation;
use App\Models\DonationRequest;
use App\Models\Govs;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Notifications\BloodAlert;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;

use App\Mail\WelcomeEmail;

class BloodRequestController extends Controller
{


    public function __construct()
{
    // حماية عرض الطلبات النشطة والأرشيف والتفاصيل
    $this->middleware('permission:عرض طلب', ['only' => ['index', 'show', 'GET_BDA', 'Archive_donation']]);

    // حماية إنشاء الطلب
    $this->middleware('permission:انشاء طلب', ['only' => ['create', 'store']]);

    // تأكيد التبرع (لو حبيت تحميها)
    $this->middleware('permission:تأكيد تبرع', ['only' => ['confirmDonation']]);

    // حذف الطلب
    $this->middleware('permission:حذف طلب', ['only' => ['destroy']]);
}



    public function index()
    {
        $types = BloodType::all();
        $govs = Govs::all();

        return view('Admin.Blood_request', compact('types', 'govs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {


        $Active_donation_requests = DonationRequest::where('hospital_id', auth()->user()->hospital_id)
            ->get();
        $request->validate([
            'blood_type_id' => 'required|exists:blood_types,id',
            'units_needed' => 'required|integer|min:1',
            'notes' => 'nullable|string',
            'donation_date' => 'required|date',
            'urgent' => 'nullable|boolean',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);
        if ($request->location_type == 'hospital') {
            $gov_id = Auth::user()->hospital->gov_id;
        } elseif (!empty($request->gov_id)) {
            $gov_id = $request->gov_id;
        } else {
            return redirect()->back()->with('sessions', 'لا يمكن تحديد المحافظة، يرجى اختيارها.');
        }



        $donationRequest = DonationRequest::create([
            'hospital_id' => Auth::user()->hospital_id,
            'blood_type_id' => $request->blood_type_id,
            'quantity_needed' => $request->units_needed,
            'description' => $request->notes,
            'donation_date' => $request->donation_date,
            'urgent' => $request->has('urgent'),
            'gov_id' => $gov_id,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        $User_donations = User::where('role_as', '0')
            ->where('gov_id', $donationRequest->gov_id)
            ->where('blood_type_id', $donationRequest->blood_type_id)
            ->whereDoesntHave('donations', function ($query) {
                $query->where('created_at', '>=', Carbon::now()->subMonth());
            })
            ->get();

        $name_hospital = Auth::user()->hospital->name;
        $userIds = $User_donations->pluck('id')->toArray();

        // إرسال إشعار لكل المستخدمين المطابقين للشروط
        \Illuminate\Support\Facades\Notification::send($User_donations, new \App\Notifications\BloodAlert($donationRequest->id, $name_hospital));


        //         $userEmail = 'aabuzour5@smail.ucas.edu.ps'; // استبدله ببريدك
        // $userName = 'محمد أبو زور';

        // Mail::to($userEmail)->send(new WelcomeEmail($userName));


        return redirect()->route('Active_donation_requests')->with('success_2', 'تم إرسال طلب التبرع بنجاح.');
    }


    /**
     * Display the specified resource.
     */
    public function show()
    {

        $Active_donation_requests = DonationRequest::where('hospital_id', auth()->user()->hospital_id)
            ->get();

        return view('Admin.Active_donation_requests', compact('Active_donation_requests'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }
    public function donation($id)
    {
        $donationRequest = DonationRequest::findOrFail($id);

        $User_donations = User::where('role_as', '0')
            ->where('gov_id', $donationRequest->gov_id)
            ->where('blood_type_id', $donationRequest->blood_type_id)
            ->whereDoesntHave('donations', function ($query) {
                $query->where('created_at', '>=', Carbon::now()->subMonth());
            })
            ->get();

        return view('Admin.donation', compact('User_donations', 'donationRequest'));
    }
    public function confirmDonation(Request $request)
    {
        try {
            $request->validate([
                'donationRequest' => 'required|exists:donation_requests,id',
                'donor_id' => 'required|exists:users,id'
            ]);

            // التحقق من أن طلب التبرع ينتمي إلى المستشفى الحالي
            $donationRequest = DonationRequest::where('id', $request->donationRequest)
                ->where('hospital_id', Auth::user()->hospital_id)
                ->first();

            if (!$donationRequest) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'طلب التبرع غير موجود أو لا ينتمي إلى مستشفاك'
                ], 404);
            }

            // التحقق من أن المتبرع لم يتبرع خلال الشهر الماضي
            $lastDonation = Donation::where('donor_id', $request->donor_id)
                ->where('created_at', '>=', Carbon::now()->subMonth())
                ->first();

            if ($lastDonation) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'لا يمكن للمتبرع التبرع مرة أخرى قبل مرور شهر على آخر تبرع'
                ], 400);
            }

            Donation::create([
                'hospital_id' => Auth::user()->hospital_id,
                'donation_requests_id' => $request->donationRequest,
                'donor_id' => $request->donor_id,
                'date' => Carbon::now()->format('Y-m-d'),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'تم تأكيد التبرع بنجاح'
            ]);
        } catch (\Exception $e) {
            Log::error('Donation confirmation error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'حدث خطأ أثناء تأكيد التبرع: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $request = DonationRequest::findOrFail($id);
        $request->delete(); // هذا الحذف الآن سيكون soft delete

        return redirect()->back()->with('success', 'تم اكتمال التبرع بنجاح.');
    }


    public function GET_BDA()
    {
        $BDAs = DonationRequest::onlyTrashed()
            ->where('hospital_id', Auth::user()->hospital_id)
            ->get();

        return view('Admin.Blood_Donations_Archive', compact('BDAs'));
    }



    public function Archive_donation($id)
    {
        // $donationRequest = DonationRequest::findOrFail($id);

        $requests_donations = Donation::where('donation_requests_id', $id)->get();

        $donorIds = $requests_donations->pluck('donor_id')->unique(); // جمع كل المعرفات بدون تكرار

        $User_donations = User::whereIn('id', $donorIds)->get();
        // dd($User_donations);
        return view('Admin.Archive_donation', compact('User_donations'));
    }
}
