<?php
namespace App\Http\Controllers\Tenant;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $tenant = Auth::user()->tenant;
        $activeContract = $tenant ? $tenant->contracts()->where('status', 'active')->with('space.floor')->first() : null;
        return view('tenant.dashboard', compact('tenant', 'activeContract'));
    }
}