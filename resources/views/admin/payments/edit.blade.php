<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Payment - StayEase</title>
    <style>
        body { font-family: serif; padding: 20px; line-height: 1.8; max-width: 600px; }
        a { color: #0000ee; text-decoration: underline; }
        label { display: inline-block; width: 140px; font-weight: bold; }
        input, select, textarea { padding: 6px; width: 300px; margin-bottom: 10px; }
        button { padding: 8px 20px; margin-top: 10px; }
        .error { color: red; margin-left: 10px; }
    </style>
</head>
<body>
    <h1>Edit Payment</h1>
    <p><a href="{{ route('admin.payments.index') }}">← Back to Payments</a></p>

    <form method="POST" action="{{ route('admin.payments.update', $payment) }}">
        @csrf
        @method('PUT')

        <p>
            <label>Tenant:</label>
            <select name="tenant_id" required>
                @foreach($tenants as $tenant)
                    <option value="{{ $tenant->id }}" {{ old('tenant_id', $payment->tenant_id) == $tenant->id ? 'selected' : '' }}>
                        {{ $tenant->name }} — Room {{ $tenant->room?->room_number ?? 'No Room' }}
                    </option>
                @endforeach
            </select>
            @error('tenant_id') <span class="error">{{ $message }}</span> @enderror
        </p>

        <p>
            <label>Amount (₱):</label>
            <input type="number" step="0.01" name="amount" value="{{ old('amount', $payment->amount) }}" required>
            @error('amount') <span class="error">{{ $message }}</span> @enderror
        </p>

        <p>
            <label>Payment Date:</label>
            <input type="date" name="payment_date" value="{{ old('payment_date', $payment->payment_date) }}" required>
        </p>

        <p>
            <label>Month Paid For:</label>
            <input type="month" name="month_paid_for" value="{{ old('month_paid_for', $payment->month_paid_for) }}" required>
        </p>

        <p>
            <label>Status:</label>
            <select name="status" required>
                <option value="paid" {{ old('status', $payment->status) == 'paid' ? 'selected' : '' }}>Paid</option>
                <option value="partial" {{ old('status', $payment->status) == 'partial' ? 'selected' : '' }}>Partial</option>
                <option value="unpaid" {{ old('status', $payment->status) == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
            </select>
        </p>

        <p>
            <label>Notes:</label>
            <textarea name="notes" rows="3">{{ old('notes', $payment->notes) }}</textarea>
        </p>

        <button type="submit">Update Payment</button>
    </form>
</body>
</html>
