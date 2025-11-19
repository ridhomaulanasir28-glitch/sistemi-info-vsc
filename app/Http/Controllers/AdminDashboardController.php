<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Alumni;
use App\Models\Major;
use App\Models\Batch;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalAlumni = Alumni::count();
        $totalAdmins = User::where('role', 'admin')->count();
        $totalMajors = Major::count();
        $totalBatches = Batch::count();

        // Data terbaru untuk ringkasan di dashboard
        $latestAlumni = Alumni::with('user')->latest()->take(5)->get();
        $latestUsers = User::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalUsers', 'totalAlumni', 'totalAdmins',
            'totalMajors', 'totalBatches', 'latestAlumni', 'latestUsers'
        ));
    }
}