<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Maintenance Requests - StayEase</title>
    <style>
        body { font-family: serif; padding: 20px; line-height: 1.6; }
        a { color: #0000ee; text-decoration: underline; }
        .flash-success { background: #d4edda; color: #155724; padding: 10px; margin: 10px 0; border-radius: 4px; }
        table { border-collapse: collapse; width: 100%; margin: 20px 0; }
        th, td { border: 1px solid #ccc; padding: 8px 12px; text-align: left; }
        th { background: #f0f0f0; }
        .status-pending { color: #b8860b; font-weight: bold; }
        .status-in_progress { color: #0066cc; font-weight: bold; }
        .status-completed { color: green; font-weight: bold; }
        .status-cancelled { color: gray; font-weight: bold; }
        .priority-low { color: green; }
        .priority-medium { color: #b8860b; }
        .priority-high { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Maintenance Requests</h1>
    <p>
        <a href="{{ url('/') }}">← Back to Home</a> |
        <a href="{{ route('admin.maintenance-requests.create') }}">+ New Request</a>
    </p>

    @if(session('success'))
        <div class="flash-success">{{ session('success') }}</div>
    @endif

    <table>
        <thead>
            <tr>
                <th>Requester</th>
                <th>Room</th>
                <th>Issue</th>
                <th>Date</th>
                <th>Priority</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($requests as $req)
            <tr>
                <td>{{ $req->requester_name }}</td>
                <td>{{ $req->room?->room_number ?? '—' }}</td>
                <td>{{ $req->issue_type }}</td>
                <td>{{ $req->request_date }}</td>
                <td class="priority-{{ $req->priority }}">{{ ucfirst($req->priority) }}</td>
                <td class="status-{{ $req->status }}">{{ ucwords(str_replace('_', ' ', $req->status)) }}</td>
                <td>
                    <a href="{{ route('admin.maintenance-requests.edit', $req) }}">Edit</a> |
                    <form method="POST" action="{{ route('admin.maintenance-requests.destroy', $req) }}" style="display:inline;" onsubmit="return confirm('Delete this request?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background:none;border:none;color:#0000ee;cursor:pointer;padding:0;font:inherit;text-decoration:underline;">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if($requests->isEmpty())
        <p>No maintenance requests yet. <a href="{{ route('admin.maintenance-requests.create') }}">Submit the first one →</a></p>
    @endif
</body>
</html>
