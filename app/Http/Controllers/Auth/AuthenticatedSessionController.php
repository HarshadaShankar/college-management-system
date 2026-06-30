<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    // public function store(LoginRequest $request): RedirectResponse
    // {
    //     $request->authenticate();

    //     $request->session()->regenerate();

    //     if (Auth::user()->role == 'management') {
    //         return redirect('/management/dashboard');

    //     } elseif (Auth::user()->role == 'staff') {
    //         return redirect('/staff/dashboard');
            
    //     } else {
    //         return redirect('/student/dashboard');
    //     }
    // }

    public function store(LoginRequest $request): RedirectResponse
{
    $request->authenticate();

    $request->session()->regenerate();


    $user = Auth::user();



    // Admin login
    if ($request->is('admin/login')) {


        if (!in_array($user->role, ['management', 'sub_admin'])) {

            Auth::logout();

            return back()->withErrors([
                'email' => 'Only Admin or Sub Admin can login here.'
            ]);

        }


        return redirect('/management/dashboard');
    }





    // Staff login
    if ($request->is('staff/login')) {


        if ($user->role != 'staff') {


            Auth::logout();

            return back()->withErrors([
                'email' => 'Only Staff can login here.'
            ]);

        }


        return redirect('/staff/dashboard');
    }





    // Student login
    if ($request->is('student/login')) {


        if ($user->role != 'student') {


            Auth::logout();

            return back()->withErrors([
                'email' => 'Only Students can login here.'
            ]);

        }


        return redirect('/student/dashboard');
    }



    return redirect('/');
}

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
