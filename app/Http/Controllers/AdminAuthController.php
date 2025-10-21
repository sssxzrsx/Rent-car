<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $admin = DB::table('admins')->where('login', $request->login)->first();

        if ($admin && Hash::check($request->password, $admin->password)) {
            session(['admin_logged_in' => true, 'admin_login' => $admin->login]);
            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Неверный логин или пароль.');
    }

    public function logout()
    {
        session()->forget(['admin_logged_in', 'admin_login']);
        return redirect()->route('admin.login');
    }
}
