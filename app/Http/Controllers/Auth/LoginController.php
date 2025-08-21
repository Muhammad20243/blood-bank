<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
class LoginController extends Controller
{







    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */

    protected function credentials(\Illuminate\Http\Request $request)
    {
        return [
            'email' => $request->email,
            'password' => $request->password,
            'Status' => 'مفعل',
        ];
    }
    // protected $redirectTo = '/home';
    public function authenticated()
    {

        if (Auth::user()->role_as == '0') {
            return redirect('/User/dashboard/User')->with('status', 'welcome to Admin Dashboard');
        } else  if (Auth::user()->role_as == '1') {
            return redirect('/admin/dashboard/admin')->with('status', 'logged in successful');
        }else  if (Auth::user()->role_as == '2') {
            return redirect('/Super/dashboard/superadmin')->with('status', 'logged in successful');
        }
         else {
            return redirect('/');
        };
    }


      protected function sendFailedLoginResponse(Request $request)
    {
        throw ValidationException::withMessages([
            $this->username() => ['البريد الإلكتروني أو كلمة المرور غير صحيحة.'],
        ]);
    }
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }
}
