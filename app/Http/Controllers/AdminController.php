<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Tenant;
use App\Models\Payment;
use App\Models\MaintenanceRequest;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
{
    return view('admin.dashboard', [
        'totalRooms' => Room::count(),
        'availableRooms' => 0,
        'occupiedRooms' => 0,
        'totalTenants' => Tenant::count(),
        'pendingRequests' => 0,
        'totalPayments' => Payment::sum('amount'),
    ]);
}

}
