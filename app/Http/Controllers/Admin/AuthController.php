<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $credentials = [
            'admindue75' => ['password' => 'Due#Secure@75!', 'role' => 'due'],
            'superadmin99' => ['password' => 'Master#Super@99!', 'role' => 'super']
        ];

        $username = strtolower($request->username);
        
        if (isset($credentials[$username]) && $credentials[$username]['password'] === $request->password) {
            session([
                'admin_logged_in' => true,
                'admin_name' => $request->username,
                'admin_role' => $credentials[$username]['role']
            ]);

            if ($credentials[$username]['role'] === 'super') {
                return redirect()->route('admin.all');
            } else {
                return redirect()->route('admin.due');
            }
        }

        return back()->withErrors(['error' => 'Identifiants incorrects']);
    }

    public function logout()
    {
        session()->flush();
        return redirect()->route('admin.login');
    }
}
