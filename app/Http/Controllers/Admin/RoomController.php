<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    // Shared navigation bar
    private function getNavigation()
    {
        return '
        <div style="background: #2563eb; padding: 15px 25px; margin-bottom: 30px;">
            <a href="'.url('/').'" style="color: white; text-decoration: none; font-weight: bold; margin-right: 25px;">🏠 Home</a>
            <a href="'.route('admin.rooms.index').'" style="color: white; text-decoration: none; margin-right: 25px;">🛏️ Rooms</a>
            <a href="#" style="color: white; text-decoration: none; margin-right: 25px;">👤 Tenants</a>
            <a href="#" style="color: white; text-decoration: none; margin-right: 25px;">💰 Payments</a>
            <a href="#" style="color: white; text-decoration: none; margin-right: 25px;">📢 Announcements</a>
            <a href="#" style="color: white; text-decoration: none;">🔧 Maintenance</a>
        </div>
        ';
    }

    public function index()
    {
        $rooms = Room::latest()->get();

        $rows = '';
        foreach ($rooms as $room) {
            $rows .= '
            <tr>
                <td>'.$room->room_number.'</td>
                <td>'.$room->floor.'</td>
                <td>'.$room->capacity.'</td>
                <td>₱'.number_format($room->monthly_rent, 2).'</td>
                <td>'.$room->status.'</td>
                <td>'.$room->description.'</td>
                <td>
                    <a href="#" style="color: #2563eb; margin-right: 8px;">Edit</a>
                    <a href="#" style="color: #dc2626;">Delete</a>
                </td>
            </tr>
            ';
        }

        if ($rooms->isEmpty()) {
            $rows = '<tr><td colspan="7" style="text-align: center; padding: 20px; color: #666;">No rooms added yet. Click "Add New Room" to get started!</td></tr>';
        }

        return $this->getNavigation() . '
        <h1>Rooms List</h1>
        <p><a href="'.route('admin.rooms.create').'" style="background: #2563eb; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block; margin: 15px 0;">+ Add New Room</a></p>
        <table border="1" cellpadding="12" style="border-collapse: collapse; width: 100%; margin-top: 20px;">
            <tr style="background: #eff6ff;">
                <th>Room No.</th>
                <th>Floor</th>
                <th>Capacity</th>
                <th>Monthly Rent</th>
                <th>Status</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
            '.$rows.'
        </table>
        ';
    }

    public function create()
    {
        $token = csrf_token();
        $storeUrl = route('admin.rooms.store');
        
        return $this->getNavigation() . '
        <h1>Add New Room</h1>
        <form method="POST" action="'.$storeUrl.'" style="max-width: 500px; margin-top: 20px;">
            <input type="hidden" name="_token" value="'.$token.'">
            
            <label style="display: block; margin-top: 15px; font-weight: bold;">Room Number</label>
            <input type="text" name="room_number" required style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
            
            <label style="display: block; margin-top: 15px; font-weight: bold;">Floor</label>
            <input type="text" name="floor" required style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
            
            <label style="display: block; margin-top: 15px; font-weight: bold;">Capacity (Persons)</label>
            <input type="number" name="capacity" required style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
            
            <label style="display: block; margin-top: 15px; font-weight: bold;">Monthly Rent (₱)</label>
            <input type="number" step="0.01" name="monthly_rent" required style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
            
            <label style="display: block; margin-top: 15px; font-weight: bold;">Status</label>
            <select name="status" style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px;">
                <option value="available">Available</option>
                <option value="occupied">Occupied</option>
                <option value="maintenance">Under Maintenance</option>
            </select>
            
            <label style="display: block; margin-top: 15px; font-weight: bold;">Description</label>
            <textarea name="description" rows="3" style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;"></textarea>
            
            <button type="submit" style="margin-top: 25px; padding: 10px 25px; background: #2563eb; color: white; border: none; border-radius: 4px; font-size: 16px; cursor: pointer;">Save Room</button>
            <a href="'.route('admin.rooms.index').'" style="margin-left: 15px; text-decoration: none; color: #666;">Cancel</a>
        </form>
        ';
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_number' => 'required|string|unique:rooms',
            'floor' => 'required|string',
            'capacity' => 'required|integer',
            'monthly_rent' => 'required|numeric',
            'status' => 'required|in:available,occupied,maintenance',
            'description' => 'nullable|string',
        ]);

        Room::create($validated);

        return $this->getNavigation() . '
        <div style="text-align: center; margin-top: 80px;">
            <h1 style="color: #16a34a;">✅ Room Added Successfully!</h1>
            <p style="margin-top: 25px;">
                <a href="'.route('admin.rooms.index').'" style="background: #2563eb; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block; margin-right: 15px;">← Back to Rooms</a>
                <a href="'.url('/').'" style="background: #6b7280; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block;">🏠 Go to Home</a>
            </p>
        </div>
        ';
    }

    public function show(string $id)
    {
        return $this->getNavigation() . '<h1>Room Details</h1>';
    }

    public function edit(string $id)
    {
        return $this->getNavigation() . '<h1>Edit Room</h1>';
    }

    public function update(Request $request, string $id)
    {
        return $this->getNavigation() . '
        <h1>Room Updated!</h1>
        <p><a href="'.route('admin.rooms.index').'">← Back to Rooms</a></p>
        ';
    }

    public function destroy(string $id)
    {
        return $this->getNavigation() . '
        <h1>Room Deleted!</h1>
        <p><a href="'.route('admin.rooms.index').'">← Back to Rooms</a></p>
        ';
    }
}
