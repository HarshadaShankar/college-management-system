<?php

namespace App\Http\Controllers;

use App\Mail\WelcomeEmail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules;
use App\Models\ManagementRole;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function registerAndWelcome(Request $request)
    {

        $user = User::find(1);

        Mail::to($user->email)->send(new WelcomeEmail($user));

        return response()->json(['message' => 'Welcome email sent successfully!']);
    }

    public function createManagementUser()
    {
        $managementRoles = ManagementRole::all();

        return view(
            'management.users.create',
            compact('managementRoles')
        );
    }
    public function storeManagementUser(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'management_role' => ['required', Rule::exists('management_roles', 'name'),],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'management',
            'management_role' => $request->management_role,
        ]);

        return redirect('/management/dashboard')->with('success', 'Management user created successfully');
    }
}
