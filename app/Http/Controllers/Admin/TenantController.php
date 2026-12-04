<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\Room;
use Illuminate\Http\Request;

class TenantController extends Controller
{
    private function getNavigation()
    {
        return '
        <div style="background: #2563eb; padding: 15px 25px; margin-bottom: 30px;">
            <a href="'.url('/').'" style="color: white; text-decoration: none; font-weight: bold; margin-right: 25px;">🏠 Home</a>
            <a href="'.route('admin.rooms.index').'" style="color: white; text-decoration: none; margin-right: 25px;">🛏️ Rooms</a>
            <a href="'.route('admin.tenants.index').'" style="color: white; text-decoration: none; margin-right: 25px; font-weight: bold; text-decoration: underline;">👤 Tenants</a>
            <a href="'.route('admin.payments.index').'" style="color: white; text-decoration: none; margin-right: 25px;">💰 Payments</a>
            <a href="'.route('admin.announcements.index').'" style="color: white; text-decoration: none; margin-right: 25px;">📢 Announcements</a>
            <a href="'.route('admin.maintenance-requests.index').'" style="color: white; text-decoration: none;">🔧 Maintenance</a>
        </div>
        ';
    }

    public function index()
    {
        $tenants = Tenant::latest()->get();

        $rows = '';
        foreach ($tenants as $tenant) {
            $roomNo = $tenant->room_id ? 'Room '.$tenant->room_id : '—';
            $moveOut = $tenant->move_out_date ?? 'Current';
            
            $rows .= '
            <tr>
                <td>'.$tenant->name.'</td>
                <td>'.$tenant->contact_number.'</td>
                <td>'.$tenant->email.'</td>
                <td>'.$roomNo.'</td>
                <td>'.$tenant->move_in_date.'</td>
                <td>'.$moveOut.'</td>
                <td>'.$tenant->status.'</td>
                <td>
                    <a href="#" style="color: #2563eb; margin-right: 8px;">Edit</a>
                    <a href="#" style="color: #dc2626;">Delete</a>
                </td>
            </tr>
            ';
        }

        if ($tenants->isEmpty()) {
            $rows = '<tr><td colspan="8" style="text-align: center; padding: 20px; color: #666;">No tenants added yet. Click "Add New Tenant" to get started!</td></tr>';
        }

        return $this->getNavigation() . '
        <h1>Tenants List</h1>
        <p><a href="'.route('admin.tenants.create').'" style="background: #16a34a; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block; margin: 15px 0;">+ Add New Tenant</a></p>
        <table border="1" cellpadding="12" style="border-collapse: collapse; width: 100%; margin-top: 20px;">
            <tr style="background: #eff6ff;">
                <th>Name</th>
                <th>Contact No.</th>
                <th>Email</th>
                <th>Room</th>
                <th>Move In</th>
                <th>Move Out</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
            '.$rows.'
        </table>
        ';
    }

    public function create()
    {
        $token = csrf_token();
        $storeUrl = route('admin.tenants.store');
        $rooms = Room::where('status', 'available')->get();
        
        $roomOptions = '<option value="">— Select Room —</option>';
        foreach ($rooms as $room) {
            $roomOptions .= '<option value="'.$room->id.'">'.$room->room_number.'</option>';
        }

        return $this->getNavigation() . '
        <h1>Add New Tenant</h1>
        <form method="POST" action="'.$storeUrl.'" style="max-width: 500px; margin-top: 20px;">
            <input type="hidden" name="_token" value="'.$token.'">
            
            <label style="display: block; margin-top: 15px; font-weight: bold;">Full Name</label>
            <input type="text" name="name" required style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
            
            <label style="display: block; margin-top: 15px; font-weight: bold;">Contact Number</label>
            <input type="text" name="contact_number" required style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
            
            <label style="display: block; margin-top: 15px; font-weight: bold;">Email (Optional)</label>
            <input type="email" name="email" style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
            
            <label style="display: block; margin-top: 15px; font-weight: bold;">Assign Room</label>
            <select name="room_id" style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px;">
                '.$roomOptions.'
            </select>
            
            <label style="display: block; margin-top: 15px; font-weight: bold;">Move-In Date</label>
            <input type="date" name="move_in_date" required style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
            
            <label style="display: block; margin-top: 15px; font-weight: bold;">Notes / Emergency Contact</label>
            <textarea name="notes" rows="3" style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;"></textarea>
            
            <button type="submit" style="margin-top: 25px; padding: 10px 25px; background: #16a34a; color: white; border: none; border-radius: 4px; font-size: 16px; cursor: pointer;">Save Tenant</button>
            <a href="'.route('admin.tenants.index').'" style="margin-left: 15px; text-decoration: none; color: #666;">Cancel</a>
        </form>
        ';
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'contact_number' => 'required|string',
            'email' => 'nullable|email',
            'room_id' => 'nullable|integer',
            'move_in_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        Tenant::create($validated);

        return $this->getNavigation() . '
        <div style="text-align: center; margin-top: 80px;">
            <h1 style="color: #16a34a;">✅ Tenant Added Successfully!</h1>
            <p style="margin-top: 25px;">
                <a href="'.route('admin.tenants.index').'" style="background: #2563eb; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block; margin-right: 15px;">← Back to Tenants</a>
                <a href="'.route('admin.tenants.create').'" style="background: #16a34a; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block;">+ Add Another</a>
            </p>
        </div>
        ';
    }
}
