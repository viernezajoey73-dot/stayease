<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    private function getNavigation()
    {
        return '
        <div style="background: #2563eb; padding: 15px 25px; margin-bottom: 30px;">
            <a href="'.url('/admin/dashboard').'" style="color: white; text-decoration: none; font-weight: bold; margin-right: 25px;">🏠 Dashboard</a>
            <a href="'.route('admin.rooms.index').'" style="color: white; text-decoration: none; margin-right: 25px;">🛏️ Rooms</a>
            <a href="'.route('admin.tenants.index').'" style="color: white; text-decoration: none; margin-right: 25px;">👤 Tenants</a>
            <a href="'.route('admin.payments.index').'" style="color: white; text-decoration: none; margin-right: 25px;">💰 Payments</a>
            <a href="'.route('admin.announcements.index').'" style="color: white; text-decoration: none; margin-right: 25px; font-weight: bold; text-decoration: underline;">📢 Announcements</a>
            <a href="'.route('admin.maintenance-requests.index').'" style="color: white; text-decoration: none;">🔧 Maintenance</a>
        </div>
        ';
    }

    public function index()
    {
        $announcements = Announcement::latest()->get();

        $rows = '';
        foreach ($announcements as $ann) {
            $statusBadge = $ann->is_active ? '✅ Active' : '⏸️ Inactive';
            $expiry = $ann->expiry_date ?? 'No expiry';
            
            $rows .= '
            <tr>
                <td>'.$ann->title.'</td>
                <td>'.substr($ann->content, 0, 50).'...</td>
                <td>'.$ann->post_date.'</td>
                <td>'.$expiry.'</td>
                <td>'.$statusBadge.'</td>
                <td>
                    <a href="#" style="color: #2563eb; margin-right: 8px;">Edit</a>
                    <a href="#" style="color: #dc2626;">Delete</a>
                </td>
            </tr>
            ';
        }

        if ($announcements->isEmpty()) {
            $rows = '<tr><td colspan="6" style="text-align: center; padding: 20px; color: #666;">No announcements posted yet. Click "Post Announcement" to get started!</td></tr>';
        }

        return $this->getNavigation() . '
        <h1>Announcements</h1>
        <p><a href="'.route('admin.announcements.create').'" style="background: #f59e0b; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block; margin: 15px 0;">+ Post Announcement</a></p>
        <table border="1" cellpadding="12" style="border-collapse: collapse; width: 100%; margin-top: 20px;">
            <tr style="background: #eff6ff;">
                <th>Title</th>
                <th>Content</th>
                <th>Post Date</th>
                <th>Expiry Date</th>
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
        $storeUrl = route('admin.announcements.store');

        return $this->getNavigation() . '
        <h1>Post New Announcement</h1>
        <form method="POST" action="'.$storeUrl.'" style="max-width: 600px; margin-top: 20px;">
            <input type="hidden" name="_token" value="'.$token.'">
            
            <label style="display: block; margin-top: 15px; font-weight: bold;">Title</label>
            <input type="text" name="title" required style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
            
            <label style="display: block; margin-top: 15px; font-weight: bold;">Content</label>
            <textarea name="content" rows="5" required style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;"></textarea>
            
            <label style="display: block; margin-top: 15px; font-weight: bold;">Post Date</label>
            <input type="date" name="post_date" required style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px;">
            
            <label style="display: block; margin-top: 15px; font-weight: bold;">Expiry Date (Optional)</label>
            <input type="date" name="expiry_date" style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px;">
            
            <label style="display: block; margin-top: 15px; font-weight: bold;">
                <input type="checkbox" name="is_active" checked> Active
            </label>
            
            <button type="submit" style="margin-top: 25px; padding: 10px 25px; background: #16a34a; color: white; border: none; border-radius: 4px; font-size: 16px; cursor: pointer;">Post Announcement</button>
            <a href="'.route('admin.announcements.index').'" style="margin-left: 15px; text-decoration: none; color: #666;">Cancel</a>
        </form>
        ';
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'content' => 'required|string',
            'post_date' => 'required|date',
            'expiry_date' => 'nullable|date',
        ]);

        $validated['is_active'] = $request->has('is_active');

        Announcement::create($validated);

        return $this->getNavigation() . '
        <div style="text-align: center; margin-top: 80px;">
            <h1 style="color: #16a34a;">✅ Announcement Posted!</h1>
            <p style="margin-top: 25px;">
                <a href="'.route('admin.announcements.index').'" style="background: #2563eb; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block; margin-right: 15px;">← Back to Announcements</a>
                <a href="'.route('admin.announcements.create').'" style="background: #f59e0b; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block;">+ Post Another</a>
            </p>
        </div>
        ';
    }
}
