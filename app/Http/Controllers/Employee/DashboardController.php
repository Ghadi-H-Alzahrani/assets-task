<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $assignments = auth()->user()->assignments()
            ->with('asset')
            ->latest()
            ->get();

        return view('employee.dashboard', compact('assignments'));
    }
}