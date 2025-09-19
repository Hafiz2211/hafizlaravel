<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    // Redirect users to admin dashboard after login
    protected function redirectTo()
    {
        return '/admin/dashboard'; // FIXED: Direct URL path
    }

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
}