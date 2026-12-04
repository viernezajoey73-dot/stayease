<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Request - StayEase</title>
    <style>
        body { font-family: serif; padding: 20px; line-height: 1.8; max-width: 600px; }
        a { color: #0000ee; text-decoration: underline; }
        label { display: inline-block; width: 150px; font-weight: bold; }
        input, select, textarea { padding: 6px; width: 300px; margin-bottom: 10px; }
        button { padding: 8px 20px; margin-top: 10px; }
    </style>
</head>
<body>
    <h1>Edit Maintenance Request</h1>
    <p><a href="{{ route('admin.maintenance-requests.index') }}">← Back to Requests</a></p>

    <form method="POST" action="{{ route('admin.maintenance-requests.update', $maintenanceRequest) }}">
        @csrf
        @method('PUT')

        <p>
            <label>Requester Name:</label>
            <input type="text" name="requester_name" value="{{ old('requester_name', $maintenanceRequest->requester_name) }}" required>
        </p>

        <p>
            <label>Room:</label>
            <select name="room_id">
                <option value="">— Not Room-Specific —</option>
                @foreach($rooms as $room)
                    <option value="{{ $room->id }}" {{ old('room_id', $maintenanceRequest->room_id) == $room->id ? 'selected' : '' }}>
                        {{ $room->room_number }} (Floor {{ $room->floor }})
                    </option>
                @endforeach
            </select>
        </p>

        <p>
            <label>Issue Type:</label>
            <input type="text" name="issue_type" value="{{ old('issue_type', $maintenanceRequest->issue_type) }}" required>
        </p>

        <p>
            <label>Description:</label>
            <textarea name="description" rows="5" required>{{ old('description', $maintenanceRequest->description) }}</textarea>
        </p>

        <p>
            <label>Request Date:</label>
            <input type="date" name="request_date" value="{{ old('request_date', $maintenanceRequest->request_date) }}" required>
        </p>

        <p>
            <label>Priority:</label>
            <select name="priority" required>
                <option value="low" {{ old('priority', $maintenanceRequest->priority) == 'low' ? 'selected' : '' }}>Low</option>
                <option value="medium" {{ old('priority', $maintenanceRequest->priority) == 'medium' ? 'selected' : '' }}>Medium</option>
                <option value="high" {{ old('priority', $maintenanceRequest->priority) == 'high' ? 'selected' : '' }}>High</option>
            </select>
        </p>

        <p>
            <label>Status:</label>
            <select name="status" required>
                <option value="pending" {{ old('status', $maintenanceRequest->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="in_progress" {{ old('status', $maintenanceRequest->status) == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                <option value="completed" {{ old('status', $maintenanceRequest->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="cancelled" {{ old('status', $maintenanceRequest->status) == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </p>

        <p>
            <label>Admin Notes:</label>
            <textarea name="admin_notes" rows="3">{{ old('admin_notes', $maintenanceRequest->admin_notes) }}</textarea>
        </p>

        <p>
            <label>Completion Date:</label>
            <input type="date" name="completion_date" value="{{ old('completion_date', $maintenanceRequest->completion_date) }}">
        </p>

        <button type="submit">Update Request</button>
    </form>
</body>
</html>
