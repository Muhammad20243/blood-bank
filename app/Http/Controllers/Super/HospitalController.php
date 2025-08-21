<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use App\Models\Govs;
use App\Models\Hospital;
use App\Models\User;
use Illuminate\Http\Request;

class HospitalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $Hospitals = Hospital::all();
        return view('SuperAdmin.Hospital', compact('Hospitals'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $govs = Govs::all();

        return view('SuperAdmin.Create_Hospital', compact('govs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'contact_number' => 'required|string|max:20',
            'address' => 'required|string',
            'gov_id' => 'required|exists:govs,id',
        ]);

        Hospital::create($request->all());

        return redirect()->route('Hospital')->with('success', 'تمت العملية بنجاح');
    }

    /**
     * Display the specified resource.
     */
    public function show($id = null)
    {
        $query = User::where('role_as', '1');
        if (!empty($id)) {
            $query->where('hospital_id', $id);
        }
        $Staffs = $query->get();

        return view('SuperAdmin.Hospital_Staff', compact('Staffs'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Hospital $hospital)
    {
        $govs = Govs::all();
        return view('SuperAdmin.Hospital_edit', compact('hospital', 'govs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Hospital $hospital)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'contact_number' => 'required|string|max:20',
            'address' => 'required|string',
            'gov_id' => 'required|exists:govs,id',
            'verified' => 'required|in:0,1',
        ]);

        $hospital->update($request->all());
        return redirect()->route('Hospital')->with('success', 'تم تحديث بيانات المستشفى بنجاح');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $hospital = Hospital::findOrFail($id);
        $hospital->delete();
        return redirect()->route('Hospital')->with('destroy', 'تم حذف المستشفى بنجاح');
    }
}
