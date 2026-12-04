<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Tenant;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    private function getNavigation()
    {
        return '
        <div style="background: #2563eb; padding: 15px 25px; margin-bottom: 30px;">
            <a href="'.url('/admin/dashboard').'" style="color: white; text-decoration: none; font-weight: bold; margin-right: 25px;">🏠 Dashboard</a>
            <a href="'.route('admin.rooms.index').'" style="color: white; text-decoration: none; margin-right: 25px;">🛏️ Rooms</a>
            <a href="'.route('admin.tenants.index').'" style="color: white; text-decoration: none; margin-right: 25px;">👤 Tenants</a>
            <a href="'.route('admin.payments.index').'" style="color: white; text-decoration: none; margin-right: 25px; font-weight: bold; text-decoration: underline;">💰 Payments</a>
            <a href="'.route('admin.announcements.index').'" style="color: white; text-decoration: none; margin-right: 25px;">📢 Announcements</a>
            <a href="'.route('admin.maintenance-requests.index').'" style="color: white; text-decoration: none;">🔧 Maintenance</a>
        </div>
        ';
    }

    public function index()
    {
        $payments = Payment::latest()->get();

        $rows = '';
        foreach ($payments as $payment) {
            $tenantName = $payment->tenant_id ? 'Tenant #'.$payment->tenant_id : '—';
            $statusColor = match($payment->status) {
                'paid' => '✅',
                'partial' => '⚠️',
                default => '❌'
            };
            
            $rows .= '
            <tr>
                <td>'.$payment->id.'</td>
                <td>'.$tenantName.'</td>
                <td>₱'.number_format($payment->amount, 2).'</td>
                <td>'.$payment->payment_date.'</td>
                <td>'.$payment->month_paid_for.'</td>
                <td>'.$statusColor.' '.$payment->status.'</td>
                <td>
                    <a href="#" style="color: #2563eb; margin-right: 8px;">Edit</a>
                    <a href="#" style="color: #dc2626;">Delete</a>
                </td>
            </tr>
            ';
        }

        if ($payments->isEmpty()) {
            $rows = '<tr><td colspan="7" style="text-align: center; padding: 20px; color: #666;">No payments recorded yet. Click "Record Payment" to get started!</td></tr>';
        }

        return $this->getNavigation().'
        <h1>Payment Records</h1>
        <p><a href="'.route('admin.payments.create').'" style="background: #eab308; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block; margin: 15px 0;">+ Record Payment</a></p>
        <table border="1" cellpadding="12" style="border-collapse: collapse; width: 100%; margin-top: 20px;">
            <tr style="background: #eff6ff;">
                <th>ID</th>
                <th>Tenant</th>
                <th>Amount</th>
                <th>Date Paid</th>
                <th>Month</th>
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
        $storeUrl = route('admin.payments.store');
        $tenants = Tenant::latest()->get();
        
        $tenantOptions = '<option value="">— Select Tenant —</option>';
        foreach ($tenants as $tenant) {
            $tenantOptions .= '<option value="'.$tenant->id.'">'.$tenant->name.'</option>';
        }

        return $this->getNavigation().'
        <h1>Record New Payment</h1>
        <form method="POST" action="'.$storeUrl.'" style="max-width: 500px; margin-top: 20px;">
            <input type="hidden" name="_token" value="'.$token.'">
            
            <label style="display: block; margin-top: 15px; font-weight: bold;">Tenant</label>
            <select name="tenant_id" required style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px;">
                '.$tenantOptions.'
            </select>
            
            <label style="display: block; margin-top: 15px; font-weight: bold;">Amount (₱)</label>
            <input type="number" step="0.01" name="amount" required style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px;">
            
            <label style="display: block; margin-top: 15px; font-weight: bold;">Payment Date</label>
            <input type="date" name="payment_date" required style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px;">
            
            <label style="display: block; margin-top: 15px; font-weight: bold;">Month Paid For</label>
            <input type="month" name="month_paid_for" required style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px;">
            
            <label style="display: block; margin-top: 15px; font-weight: bold;">Payment Status</label>
            <select name="status" style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px;">
                <option value="paid">✅ Paid</option>
                <option value="partial">⚠️ Partial Payment</option>
                <option value="unpaid">❌ Unpaid</option>
            </select>
            
            <label style="display: block; margin-top: 15px; font-weight: bold;">Notes</label>
            <textarea name="notes" rows="3" style="width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px;"></textarea>
            
            <button type="submit" style="margin-top: 25px; padding: 10px 25px; background: #16a34a; color: white; border: none; border-radius: 4px; font-size: 16px; cursor: pointer;">Save Payment</button>
            <a href="'.route('admin.payments.index').'" style="margin-left: 15px; text-decoration: none; color: #666;">Cancel</a>
        </form>
        ';
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tenant_id' => 'required|integer',
            'amount' => 'required|numeric',
            'payment_date' => 'required|date',
            'month_paid_for' => 'required|string',
            'status' => 'required|in:paid,unpaid,partial',
            'notes' => 'nullable|string',
        ]);

        Payment::create($validated);

        return $this->getNavigation().'
        <div style="text-align: center; margin-top: 80px;">
            <h1 style="color: #16a34a;">✅ Payment Recorded Successfully!</h1>
            <p style="margin-top: 25px;">
                <a href="'.route('admin.payments.index').'" style="background: #2563eb; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block; margin-right: 15px;">← Back to Payments</a>
                <a href="'.route('admin.payments.create').'" style="background: #eab308; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block;">+ Record Another</a>
            </p>
        </div>
        ';
    }
}
