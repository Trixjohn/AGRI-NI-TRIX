<?php

namespace App\Http\Controllers;

use App\Models\Crop;

class AdminController extends Controller
{
    public function index()
    {
        if (! auth()->user()?->is_admin) {
            return redirect()->route('dashboard');
        }

        $crops = Crop::all();

        return view('admin-dashboard', compact('crops'));
    }
}