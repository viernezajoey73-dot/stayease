<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Post Announcement - StayEase</title>
    <style>
        body { font-family: serif; padding: 20px; line-height: 1.8; max-width: 600px; }
        a { color: #0000ee; text-decoration: underline; }
        label { display: inline-block; width: 140px; font-weight: bold; }
        input, textarea { padding: 6px; width: 300px; margin-bottom: 10px; }
        button { padding: 8px 20px; margin-top: 10px; }
        .error { color: red; margin-left: 10px; }
    </style>
</head>
<body>
    <h1>Post New Announcement</h1>
    <p><a href="{{ route('admin.announcements.index') }}">← Back to Announcements</a></p>

    @if($errors->any())
        <p style="color:red;">Please fix the errors below:</p>
    @endif

    <form method="POST" action="{{ route('admin.announcements.store') }}">
        @csrf

        <p>
            <label>Title:</label>
            <input type="text" name="title" value="{{ old('title') }}" required>
            @error('title') <span class="error">{{ $message }}</span> @enderror
        </p>

        <p>
            <label>Content:</label>
            <textarea name="content" rows="6" required>{{ old('content') }}</textarea>
            @error('content') <span class="error">{{ $message }}</span> @enderror
        </p>

        <p>
            <label>Post Date:</label>
            <input type="date" name="post_date" value="{{ old('post_date', date('Y-m-d')) }}" required>
        </p>

        <p>
            <label>Expiry Date:</label>
            <input type="date" name="expiry_date" value="{{ old('expiry_date') }}">
        </p>

        <button type="submit">Post Announcement</button>
    </form>
</body>
</html>
