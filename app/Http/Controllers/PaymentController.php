<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Tenant;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('tenant')->latest()->get();
        return view('admin.payments.index', compact('payments'));
    }

    public function create()
    {
        $tenants = Tenant::where('status', 'active')->get();
        return view('admin.payments.create', compact('tenants'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
            'amount' => 'required|numeric',
            'payment_date' => 'required|date',
            'month_paid_for' => 'required|string',
            'status' => 'required|in:paid,unpaid,partial',
        ]);

        Payment::create($request->all());
        return redirect()->route('admin.payments.index')->with('success', 'Payment recorded successfully!');
    }

    public function edit(Payment $payment)
    {
        $tenants = Tenant::all();
        return view('admin.payments.edit', compact('payment', 'tenants'));
    }

    public function update(Request $request, Payment $payment)
    {
        $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
            'amount' => 'required|numeric',
            'payment_date' => 'required|date',
            'month_paid_for' => 'required|string',
            'status' => 'required|in:paid,unpaid,partial',
        ]);

        $payment->update($request->all());
        return redirect()->route('admin.payments.index')->with('success', 'Payment updated successfully!');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return redirect()->route('admin.payments.index')->with('success', 'Payment deleted successfully!');
    }
}
