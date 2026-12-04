<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Announcement - StayEase</title>
    <style>
        body { font-family: serif; padding: 20px; line-height: 1.8; max-width: 600px; }
        a { color: #0000ee; text-decoration: underline; }
        label { display: inline-block; width: 140px; font-weight: bold; }
        input, textarea { padding: 6px; width: 300px; margin-bottom: 10px; }
        button { padding: 8px 20px; margin-top: 10px; }
    </style>
</head>
<body>
    <h1>Edit Announcement</h1>
    <p><a href="{{ route('admin.announcements.index') }}">← Back to Announcements</a></p>

    <form method="POST" action="{{ route('admin.announcements.update', $announcement) }}">
        @csrf
        @method('PUT')

        <p>
            <label>Title:</label>
            <input type="text" name="title" value="{{ old('title', $announcement->title) }}" required>
        </p>

        <p>
            <label>Content:</label>
            <textarea name="content" rows="6" required>{{ old('content', $announcement->content) }}</textarea>
        </p>

        <p>
            <label>Post Date:</label>
            <input type="date" name="post_date" value="{{ old('post_date', $announcement->post_date) }}" required>
        </p>

        <p>
            <label>Expiry Date:</label>
            <input type="date" name="expiry_date" value="{{ old('expiry_date', $announcement->expiry_date) }}">
        </p>

        <p>
            <label>Active:</label>
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $announcement->is_active) ? 'checked' : '' }}>
        </p>

        <button type="submit">Update Announcement</button>
    </form>
</body>
</html>
