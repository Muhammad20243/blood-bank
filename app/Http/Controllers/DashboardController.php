<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function indexAdmin()
    {
        return view('Admin.indexAdmin');
    }
    public function indexSuper()
    {
        return view('SuperAdmin.SuperAdmin');
    }
    public function indexUser()
    {
        return view('User.indexUser');
    }
}
