<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use App\Models\BloodType;
use App\Models\Govs;
use Illuminate\Http\Request;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class DonorsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $donors = User::where('role_as', '0')->get();
        return view('SuperAdmin.Donors', compact('donors'));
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $User_Donors = User::findOrFail($id);
        $govs = Govs::all(); // لجلب أسماء المحافظات
        $blood_types = BloodType::all();
        return view('SuperAdmin.Donors_edit', compact('User_Donors', 'govs', 'blood_types'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // 1. Validation - Crucial for security and data integrity
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id, // Email must be unique, except for the current user's ID
            'phone' => 'required|string|max:20',
            'gov_id' => 'required|exists:govs,id',
            'gender' => 'required|in:male,female',
            // Assuming blood_types table
            'last_donation_date' => 'nullable|date', // 'nullable' if it can be empty
            'password' => 'nullable|min:8|confirmed', // Optional: if password is updated, it must be at least 8 chars and confirmed
        ]);

        // 2. Find the user (donor)
        // Ensure your User model represents donors or you have a Donor model
        $user = User::findOrFail($id);

        // 3. Update the fields
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->gov_id = $request->gov_id;
        $user->gender = $request->gender;
        // Corrected: Use 'blood_type_id' to match database column and form name
        $user->blood_type_id = $request->blood_type; // Match request name 'blood_type' from form

        // Handle last_donation_date as Carbon instance if not casted in model
        if ($request->filled('last_donation_date')) {
            $user->last_donation_date = Carbon::parse($request->last_donation_date);
        } else {
            $user->last_donation_date = null; // Set to null if empty
        }


        // 4. Handle password update ONLY if provided
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // 5. Save changes
        $user->save();

        // 6. Redirect with corrected success message
        return redirect()->route('Donors')->with('success', 'تم تحديث بيانات المتبرع بنجاح');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        // For added security, you might want to validate the incoming ID
        // (though findOrFail handles existence)
        $request->validate([
            'donor_id' => 'required|exists:users,id',
        ]);

        $donor = User::findOrFail($request->donor_id); // Use the ID from the hidden input
        $donor->delete();

        return redirect()->route('Donors')->with('success', 'تم حذف المتبرع بنجاح.');
    }
}
