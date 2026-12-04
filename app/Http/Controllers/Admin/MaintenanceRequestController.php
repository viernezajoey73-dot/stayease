<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MaintenanceRequest;
use App\Models\Tenant;
use Illuminate\Http\Request;

class MaintenanceRequestController extends Controller
{
    private function getNavigation()
    {
        return '
        <div style="background: #2563eb; padding: 15px 25px; margin-bottom: 30px;">
            <a href="'.url('/admin/dashboard').'" style="color: white; text-decoration: none; font-weight: bold; margin-right: 25px;">🏠 Dashboard</a>
            <a href="'.route('admin.rooms.index').'" style="color: white; text-decoration: none; margin-right: 25px;">🛏️ Rooms</a>
            <a href="'.route('admin.tenants.index').'" style="color: white; text-decoration: none; margin-right: 25px;">👤 Tenants</a>
            <a href="'.route('admin.payments.index').'" style="color: white; text-decoration: none; margin-right: 25px;">💰 Payments</a>
            <a href="'.route('admin.announcements.index').'" style="color: white; text-decoration: none; margin-right: 25px;">📢 Announcements</a>
            <a href="'.route('admin.maintenance-requests.index').'" style="color: white; text-decoration: none; margin-right: 25px; font-weight: bold; text-decoration: underline;">🔧 Maintenance</a>
        </div>
        ';
    }

    public function index()
    {
        $requests = MaintenanceRequest::latest()->get();

        $rows = '';
        foreach ($requests as $req) {
            $statusBadge = match($req->status) {
                'pending' => '⏳ Pending',
                'in_progress' => '🔧 In Progress',
                'resolved' => '✅ Resolved',
                default => '❌ Unknown'
            };
            
            $tenantName = $req->tenant_id ? 'Tenant #'.$req->tenant_id : '—';
            
            $rows .= '
            <tr>
                <td>'.$req->id.'</td>
                <td>'.$tenantName.'</td>
                <td>'.$req->issue_type.'</td>
                <td>'.substr($req->description, 0, 40).'...</td>
                <td>'.$req->request_date.'</td>
                <td>'.$statusBadge.'</td>
                <td>
                    <a href="#" style="color: #2563eb; margin-right: 8px;">Edit</a>
                    <a href="#" style="color: #dc2626;">Delete</a>
                </td>
            </tr>
            ';
        }

        if ($requests->isEmpty()) {
            $rows = '<tr><td colspan="7" style="text-align: center; padding: 20px; color: #666;">No maintenance requests yet. Click "New Request" to get started!</td></tr>';
        }

        return $this->getNavigation() . '
        <h1>Maintenance Requests</h1>
        <p><a href="'.route('admin.maintenance-requests.create').'" style="background: #f59e0b; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block; margin: 15px 0;">+ New Request</a></p>
        <table border="1" cellpadding="12" style="border-collapse: collapse; width: 100%; margin-top: 20px;">
            <tr style="background: #eff6ff;">
                <th>ID</th>
                <th>Tenant</th>
                <th>Issue Type</th>
                <th>Description</th>
                <th>Date Reported</th>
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
        $storeUrl = route('admin.maintenance-requests.store');
        $tenants = Tenant::latest()->get();
        
        $tenantOptions = '<option value="">— Select Tenant —</option>';
        foreach ($tenants as $tenant) {
            $tenantOptions .= '<option value="'.$tenant->id.'">'.$tenant->name.'</option>';
        }

        return $this->getNavigation() . '
        <h1>Submit New Maintenance Request</h1>
        <form method="POST" action="'.$storeUrl.'" style="max-width: 600px; margin-top: 20px;">
            <input type="hidden" name="_token" value="'.$token.'">
            
            <label style="display: block; margin-top: 15px; font-weight: bold;">Tenant</label>
            <select name="tenant_id" required style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px;">
                '.$tenantOptions.'
            </select>
            
            <label style="display: block; margin-top: 15px; font-weight: bold;">Issue Type</label>
            <select name="issue_type" required style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px;">
                <option value="">— Select Type —</option>
                <option value="plumbing">🚰 Plumbing</option>
                <option value="electrical">⚡ Electrical</option>
                <option value="furniture">🪑 Furniture</option>
                <option value="appliance">📺 Appliance</option>
                <option value="cleaning">🧹 Cleaning</option>
                <option value="other">📝 Other</option>
            </select>
            
            <label style="display: block; margin-top: 15px; font-weight: bold;">Description</label>
            <textarea name="description" rows="4" required placeholder="Describe the issue in detail..." style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;"></textarea>
            
            <label style="display: block; margin-top: 15px; font-weight: bold;">Request Date</label>
            <input type="date" name="request_date" required style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px;">
            
            <label style="display: block; margin-top: 15px; font-weight: bold;">Status</label>
            <select name="status" style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px;">
                <option value="pending" selected>⏳ Pending</option>
                <option value="in_progress">🔧 In Progress</option>
                <option value="resolved">✅ Resolved</option>
            </select>
            
            <button type="submit" style="margin-top: 25px; padding: 10px 25px; background: #16a34a; color: white; border: none; border-radius: 4px; font-size: 16px; cursor: pointer;">Submit Request</button>
            <a href="'.route('admin.maintenance-requests.index').'" style="margin-left: 15px; text-decoration: none; color: #666;">Cancel</a>
        </form>
        ';
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tenant_id' => 'nullable|integer',
            'issue_type' => 'required|string',
            'description' => 'required|string',
            'request_date' => 'required|date',
            'status' => 'required|in:pending,in_progress,resolved',
        ]);

        MaintenanceRequest::create($validated);

        return $this->getNavigation() . '
        <div style="text-align: center; margin-top: 80px;">
            <h1 style="color: #16a34a;">✅ Request Submitted Successfully!</h1>
            <p style="margin-top: 25px;">
                <a href="'.route('admin.maintenance-requests.index').'" style="background: #2563eb; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block; margin-right: 15px;">← Back to Requests</a>
                <a href="'.route('admin.maintenance-requests.create').'" style="background: #f59e0b; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block;">+ New Request</a>
            </p>
        </div>
        ';
    }

    // Empty methods required by Route::resource
    public function show($id) {}
    public function edit($id) {}
    public function update(Request $request, $id) {}
    public function destroy($id) {}
}
