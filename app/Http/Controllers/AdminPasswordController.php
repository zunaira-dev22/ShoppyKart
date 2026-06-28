<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminPasswordController extends Controller
{
    public function showForm()
    {
        return view('admin-password');
    }

    public function verify(Request $request)
    {
        $request->validate([
            'password' => 'required',
        ]);

        if ($request->password === config('app.admin_panel_password')) {
            session(['admin_verified' => true]);
            return redirect()->route('dashboard');
        }

        return back()->with('error', 'Incorrect password!');
    }
}