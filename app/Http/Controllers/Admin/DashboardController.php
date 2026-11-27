<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ServiceTariff;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $activeUsers = User::where('status', 1)->count();
        $totalTariffs = ServiceTariff::count();
        return view('admin.dashboard', compact('totalUsers', 'activeUsers', 'totalTariffs'));
    }
}