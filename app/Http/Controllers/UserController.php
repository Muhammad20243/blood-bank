<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

 use App\Models\BloodType;
use App\Models\Donation;
use App\Models\Govs;
use App\Models\Hospital;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        if (Auth::user()->role_as == '2') {
            $data = User::where('role_as', '!=', '0')->orderBy('id', 'DESC')->paginate(5);
            return view('users.show_users', compact('data'))
                ->with('i', ($request->input('page', 1) - 1) * 5);
        } else {
            $data = User::where('role_as', '!=', '0')->where('role_as', '!=', '2')->where('hospital_id' ,  Auth::user()->hospital_id)->orderBy('id', 'DESC')->paginate(5);
            return view('users.show_users', compact('data'))
                ->with('i', ($request->input('page', 1) - 1) * 5);
        }
    }



    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $roles = Role::pluck('name', 'name')->all();

        return view('users.Add_user', compact('roles'));
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|same:confirm-password',
            'roles_name' => 'required'
        ]);

        $input = $request->all();


        $input['password'] = Hash::make($input['password']);

        $user = User::create($input);
        $user->assignRole($request->input('roles_name'));
        return redirect()->route('user.index')
            ->with('success', 'تم اضافة المستخدم بنجاح');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $user = User::find($id);
        return view('users.show', compact('user'));
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $user = User::find($id);
        $roles = Role::pluck('name', 'name')->all();
        $userRole = $user->roles->pluck('name', 'name')->all();
        return view('users.edit', compact('user', 'roles', 'userRole'));
    }
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'same:confirm-password',
            'roles' => 'required'
        ]);
        $input = $request->all();
        if (!empty($input['password'])) {
            $input['password'] = Hash::make($input['password']);
        } else {
            $input = array_except($input, array('password'));
        }
        $user = User::find($id);
        $user->update($input);
        DB::table('model_has_roles')->where('model_id', $id)->delete();
        $user->assignRole($request->input('roles'));
        return redirect()->route('user.index')
            ->with('success', 'تم تحديث معلومات المستخدم بنجاح');
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        User::find($request->user_id)->delete();
        return redirect()->route('user.index')->with('delete', 'تم حذف المستخدم بنجاح');
    }








public function index_profile()
{
    // جلب البيانات اللازمة للعرض (فصائل الدم، المحافظات، المستشفيات)
    $blood_types = BloodType::all();
    $governorates = Govs::all();
    $hospitals = Hospital::all();

    // عد الموظفين التابعين لمستشفى المستخدم الحالي (role_as = 1 يعني موظف)
    $hospitalUsersCount = User::where('role_as', '1')
        ->where('hospital_id', auth()->user()->hospital_id)
        ->count();

    // عد طلبات الدم التابعة لمستشفى المستخدم الحالي
    $DonationRequestCount = DB::table('donation_requests')
        ->where('hospital_id', auth()->user()->hospital_id)
        ->count();

    // عد المتبرعين التابعة لمستشفى المستخدم الحالي
    $DonationCount = Donation::where('hospital_id', auth()->user()->hospital_id)
        ->count();

    return view('users.profile', compact(
        'blood_types',
        'governorates',
        'hospitals',
        'hospitalUsersCount',
        'DonationRequestCount',
        'DonationCount'
    ));
}


public function update_profile(Request $request)
{

    $user = auth()->user();

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'phone' => 'nullable|string|max:255',
        'gender' => 'required|in:ذكر,أنثى',
        'password' => 'nullable|string|min:6|confirmed',
        'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    if ($request->hasFile('profile_image')) {
        $file = $request->file('profile_image');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/profile_images'), $filename);

        if ($user->profile_image && file_exists(public_path('uploads/profile_images/' . $user->profile_image))) {
            unlink(public_path('uploads/profile_images/' . $user->profile_image));
        }

        $user->profile_image = $filename;
    }

    $user->name = $validated['name'];
    $user->email = $validated['email'];
    $user->phone = $validated['phone'] ?? $user->phone;
    $user->gender = $validated['gender'];

    if (!empty($validated['password'])) {
        $user->password = bcrypt($validated['password']);
    }

    $user->save();

    return back()->with('success', 'تم تحديث البيانات بنجاح.');

}




}
