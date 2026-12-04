<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payments - StayEase</title>
    <style>
        body { font-family: serif; padding: 20px; line-height: 1.6; }
        a { color: #0000ee; text-decoration: underline; }
        .flash-success { background: #d4edda; color: #155724; padding: 10px; margin: 10px 0; border-radius: 4px; }
        table { border-collapse: collapse; width: 100%; margin: 20px 0; }
        th, td { border: 1px solid #ccc; padding: 8px 12px; text-align: left; }
        th { background: #f0f0f0; }
        .status-paid { color: green; font-weight: bold; }
        .status-unpaid { color: red; font-weight: bold; }
        .status-partial { color: #b8860b; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Payment Records</h1>
    <p>
        <a href="{{ url('/') }}">← Back to Home</a> |
        <a href="{{ route('admin.payments.create') }}">+ Record Payment</a>
    </p>

    @if(session('success'))
        <div class="flash-success">{{ session('success') }}</div>
    @endif

    <table>
        <thead>
            <tr>
                <th>Tenant</th>
                <th>Amount</th>
                <th>Date Paid</th>
                <th>Month</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($payments as $payment)
            <tr>
                <td>{{ $payment->tenant->name }}</td>
                <td>₱{{ number_format($payment->amount, 2) }}</td>
                <td>{{ $payment->payment_date }}</td>
                <td>{{ $payment->month_paid_for }}</td>
                <td class="status-{{ $payment->status }}">{{ ucfirst($payment->status) }}</td>
                <td>
                    <a href="{{ route('admin.payments.edit', $payment) }}">Edit</a> |
                    <form method="POST" action="{{ route('admin.payments.destroy', $payment) }}" style="display:inline;" onsubmit="return confirm('Delete this payment record?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background:none;border:none;color:#0000ee;cursor:pointer;padding:0;font:inherit;text-decoration:underline;">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if($payments->isEmpty())
        <p>No payments recorded yet. <a href="{{ route('admin.payments.create') }}">Record your first payment →</a></p>
    @endif
</body>
</html>
