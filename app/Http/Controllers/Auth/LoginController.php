<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller; // <--- PENTING: Import ini harus ada
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller // <--- PENTING: Harus extends Controller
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
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // Kode ini yang tadi error karena tidak extends Controller
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    protected function authenticated(Request $request, $user)
    {
        // Cek Role User
        if ($user->role == 'admin') {
            // Jika Admin, lempar ke Dashboard Admin
            return redirect()->route('admin.dashboard');
        }

    // Default user biasa
    return redirect('/home');
}
}