<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // Show dashboard page
    public function index()
    {
        $userInfo = session('dashboard_info', []);
        return view('dashboard', compact('userInfo'));
    }

    // Save dashboard form info
    public function save(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|string',
            'address' => 'required|string',
            'payment' => 'required|string',
        ]);

        session([
            'dashboard_info' => [
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'payment' => $request->payment,
            ]
        ]);

        return redirect()->back()->with('success', 'Dashboard information saved successfully!');
    }
}
