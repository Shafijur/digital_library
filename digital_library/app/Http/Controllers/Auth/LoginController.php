<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/home';
    

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * Validate the user login request.
     * Here we ensure 'remember' checkbox is checked.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function validateLogin(Request $request)
    {
        $request->validate([
            $this->username() => 'required|string|email',
            'password' => 'required|string',
            'remember' => 'accepted', // <-- checkbox must be checked
        ], [
            'remember.accepted' => 'You must check "Remember Me" to login.',
        ]);
    }

    /**
     * Override attemptLogin to use remember if checkbox is checked.
     */
    protected function attemptLogin(Request $request)
    {
        $remember = $request->has('remember'); // only true if checkbox is checked
        return $this->guard()->attempt(
            $this->credentials($request),
            $remember
        );
    }
}