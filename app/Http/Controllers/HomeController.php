<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {

            if (Auth::user()->role_as == 0) {
                return redirect('/User/dashboard/User')->with('status', 'welcome to Admin Dashboard');
            } else  if (Auth::user()->role_as == 1) {
                return redirect('/admin/dashboard/admin')->with('status', 'logged in successful');
            }else  if (Auth::user()->role_as == 2) {
                return redirect('/Super/dashboard/superadmin')->with('status', 'logged in successful');
            }
             else {
                return redirect('/');
            };
         }
}
