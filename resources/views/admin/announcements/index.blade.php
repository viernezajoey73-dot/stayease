<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Announcements - StayEase</title>
    <style>
        body { font-family: serif; padding: 20px; line-height: 1.6; }
        a { color: #0000ee; text-decoration: underline; }
        .flash-success { background: #d4edda; color: #155724; padding: 10px; margin: 10px 0; border-radius: 4px; }
        table { border-collapse: collapse; width: 100%; margin: 20px 0; }
        th, td { border: 1px solid #ccc; padding: 8px 12px; text-align: left; }
        th { background: #f0f0f0; }
        .status-active { color: green; font-weight: bold; }
        .status-inactive { color: #888; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Announcements</h1>
    <p>
        <a href="{{ url('/') }}">← Back to Home</a> |
        <a href="{{ route('admin.announcements.create') }}">+ Post Announcement</a>
    </p>

    @if(session('success'))
        <div class="flash-success">{{ session('success') }}</div>
    @endif

    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Posted</th>
                <th>Expires</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($announcements as $announcement)
            <tr>
                <td>{{ $announcement->title }}</td>
                <td>{{ $announcement->post_date }}</td>
                <td>{{ $announcement->expiry_date ?? '—' }}</td>
                <td class="{{ $announcement->is_active ? 'status-active' : 'status-inactive' }}">
                    {{ $announcement->is_active ? 'Active' : 'Inactive' }}
                </td>
                <td>
                    <a href="{{ route('admin.announcements.edit', $announcement) }}">Edit</a> |
                    <form method="POST" action="{{ route('admin.announcements.destroy', $announcement) }}" style="display:inline;" onsubmit="return confirm('Delete this announcement?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background:none;border:none;color:#0000ee;cursor:pointer;padding:0;font:inherit;text-decoration:underline;">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if($announcements->isEmpty())
        <p>No announcements yet. <a href="{{ route('admin.announcements.create') }}">Post your first announcement →</a></p>
    @endif
</body>
</html>
