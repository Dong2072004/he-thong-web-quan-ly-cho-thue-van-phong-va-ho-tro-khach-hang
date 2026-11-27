<?php
namespace App\Http\Controllers\Manager;
use App\Http\Controllers\Controller;
use App\Models\OfficeSpace;
use App\Models\Contract;
use App\Models\Incident;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSpaces = OfficeSpace::count();
        $availableSpaces = OfficeSpace::where('status', 'available')->count();
        $activeContracts = Contract::where('status', 'active')->count();
        $pendingIncidents = Incident::whereIn('status', ['pending', 'processing'])->count();
        return view('manager.dashboard', compact('totalSpaces', 'availableSpaces', 'activeContracts', 'pendingIncidents'));
    }
}