<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BloodType;
use App\Models\Govs;
use App\Models\Hospital;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class StaffController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {



        $Staffs = User::where('role_as', '1')
            ->where('hospital_id', auth()->user()->hospital_id)
            ->get();

        return view('Admin.Staff', compact('Staffs'));
    }

    /**
     * Show the form for creating a new resource.
     */

    public function create()
    {
        $blood_types = BloodType::all();
        $governorates = Govs::all();
        $hospitals = Hospital::all();
        $roles = Role::all(); // جلب جميع الصلاحيات

        return view('Admin.Add_Staff', compact('blood_types', 'governorates', 'hospitals', 'roles'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'phone' => 'nullable|string|max:20',
            'gender' => 'required|in:ذكر,أنثى',
            'Status' => 'required|in:مفعل,غير مفعل',
            'gov_id' => 'nullable|exists:govs,id',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'gender' => $request->gender,
            'Status' => $request->Status,
            'gov_id' => $request->gov_id,
            'role_as' => $request->position_type,
            'blood_type_id' => $request->blood_type_id,
            'hospital_id' => $request->hospital_id ? $request->hospital_id : auth()->user()->hospital_id,
        ]);


        $user->assignRole($request->roles_name); // ✅ التعيين باستخدام Spatie

        return redirect()->route('user.index')->with('success', 'تم إضافة المستخدم بنجاح');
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
        $user = User::findOrFail($id);
        $blood_types = BloodType::all();
        $governorates = Govs::all();
        $hospitals = Hospital::all();
        $roles = Role::all();

        return view('Admin.Edit_Staff', compact('user', 'blood_types', 'governorates', 'hospitals', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'nullable|string|max:20',
            'roles_name' => 'required|array',
            'roles_name.*' => 'exists:roles,name',
            'gender' => 'required|in:ذكر,أنثى',
            'Status' => 'required|in:مفعل,غير مفعل',
            'gov_id' => 'nullable|exists:govs,id',
        ]);

        $user = User::findOrFail($id);
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'roles_name' => json_encode($request->roles_name),
            'gender' => $request->gender,
            'Status' => $request->Status,
            'gov_id' => $request->gov_id,
        ]);

        // تحديث الصلاحيات
        $user->syncRoles($request->roles_name);

        return redirect()->route('user.index')->with('success', 'تم التعديل المستخدم بنجاح');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->back()->with('success', 'تم حذف المستخدم بنجاح');
    }
}
