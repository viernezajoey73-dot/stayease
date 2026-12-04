<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceRequest;
use App\Models\Room;
use Illuminate\Http\Request;

class MaintenanceRequestController extends Controller
{
    public function index()
    {
        $requests = MaintenanceRequest::with('room')->latest()->get();
        return view('admin.maintenance-requests.index', compact('requests'));
    }

    public function create()
    {
        $rooms = Room::all();
        return view('admin.maintenance-requests.create', compact('rooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'requester_name' => 'required|string',
            'room_id' => 'nullable|exists:rooms,id',
            'issue_type' => 'required|string',
            'description' => 'required|string',
            'request_date' => 'required|date',
            'priority' => 'required|in:low,medium,high',
        ]);

        MaintenanceRequest::create($request->all());
        return redirect()->route('admin.maintenance-requests.index')->with('success', 'Request submitted successfully!');
    }

    public function edit(MaintenanceRequest $maintenanceRequest)
    {
        $rooms = Room::all();
        return view('admin.maintenance-requests.edit', compact('maintenanceRequest', 'rooms'));
    }

    public function update(Request $request, MaintenanceRequest $maintenanceRequest)
    {
        $request->validate([
            'requester_name' => 'required|string',
            'room_id' => 'nullable|exists:rooms,id',
            'issue_type' => 'required|string',
            'description' => 'required|string',
            'request_date' => 'required|date',
            'priority' => 'required|in:low,medium,high',
            'status' => 'required|in:pending,in_progress,completed,cancelled',
        ]);

        $maintenanceRequest->update($request->all());
        return redirect()->route('admin.maintenance-requests.index')->with('success', 'Request updated successfully!');
    }

    public function destroy(MaintenanceRequest $maintenanceRequest)
    {
        $maintenanceRequest->delete();
        return redirect()->route('admin.maintenance-requests.index')->with('success', 'Request deleted successfully!');
    }
}
