<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Default semester per sketch
        $semester = '2nd Sem AY 2025-2026';
        return view('dashboard', compact('semester'));
    }
}
