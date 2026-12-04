<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>StayEase — Boarding House Management</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background: #f8fafc; color: #1e293b; line-height: 1.6; }
        
        /* Header & Navigation */
        header { background: #1e40af; color: white; padding: 1rem 2rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .nav-wrapper { max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 1.5rem; font-weight: bold; color: white; text-decoration: none; }
        nav a { color: #e0e7ff; text-decoration: none; margin-left: 1.5rem; font-weight: 500; }
        nav a:hover { color: white; text-decoration: underline; }
        
        /* Main Container */
        main { max-width: 1200px; margin: 0 auto; padding: 2rem; }
        
        /* Hero Section */
        .hero { text-align: center; padding: 3rem 1rem; }
        .hero h1 { font-size: 2.5rem; color: #1e40af; margin-bottom: 0.5rem; }
        .hero p { font-size: 1.15rem; color: #64748b; margin-bottom: 1.5rem; }
        .btn { display: inline-block; background: #1e40af; color: white; padding: 0.75rem 1.75rem; border-radius: 6px; text-decoration: none; font-weight: 600; transition: background 0.2s; }
        .btn:hover { background: #1e3a8a; }
        
        /* Sections */
        section { margin: 3rem 0; }
        h2 { font-size: 1.5rem; color: #1e40af; margin-bottom: 1.25rem; border-bottom: 2px solid #e2e8f0; padding-bottom: 0.5rem; }
        
        /* Rooms Grid */
        .rooms-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem; }
        .room-card { background: white; border-radius: 10px; padding: 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.04); border-left: 4px solid #3b82f6; transition: transform 0.2s; }
        .room-card:hover { transform: translateY(-3px); }
        .room-card h3 { color: #1e40af; margin-bottom: 0.75rem; font-size: 1.1rem; }
        .room-card p { color: #475569; margin: 0.35rem 0; font-size: 0.95rem; }
        .room-price { font-size: 1.1rem; font-weight: bold; color: #16a34a; margin-top: 0.5rem; }
        .room-status { display: inline-block; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.8rem; font-weight: 600; margin-top: 0.5rem; }
        .status-available { background: #dcfce7; color: #166534; }
        .status-occupied { background: #fef3c7; color: #92400e; }
        
        /* Announcements */
        .announcement-card { background: white; border-left: 4px solid #1e40af; padding: 1.25rem; margin-bottom: 1rem; border-radius: 0 8px 8px 0; box-shadow: 0 2px 8px rgba(0,0,0,0.04); }
        .announcement-card h3 { color: #1e40af; margin-bottom: 0.4rem; font-size: 1.05rem; }
        .announcement-date { font-size: 0.8rem; color: #94a3b8; margin-bottom: 0.5rem; }
        .announcement-card p { color: #334155; }
        
        /* Empty State */
        .empty-box { text-align: center; padding: 3rem; color: #94a3b8; background: white; border-radius: 8px; font-style: italic; }
        
        /* Footer */
        footer { text-align: center; padding: 2rem; color: #94a3b8; font-size: 0.9rem; margin-top: 3rem; border-top: 1px solid #e2e8f0; }
    </style>
</head>
<body>

<header>
    <div class="nav-wrapper">
        <a href="{{ url('/') }}" class="logo">🏨 StayEase</a>
        <nav>
            <a href="{{ url('/') }}">Home</a>
            @guest
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @else
                <a href="{{ url('/admin/dashboard') }}">Dashboard</a>
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
            @endguest
        </nav>
    </div>
</header>

<main>
    <!-- Hero Section -->
    <div class="hero">
        <h1>Welcome to StayEase</h1>
        <p>Your simple boarding house management system — comfortable living, hassle-free management</p>
        @guest
            <a href="{{ route('login') }}" class="btn">Login to Get Started</a>
        @else
            <a href="{{ url('/admin/dashboard') }}" class="btn">Go to Admin Dashboard</a>
        @endguest
    </div>

    <!-- Available Rooms Section -->
    <section>
        <h2>Available Rooms</h2>
        @php
            $rooms = \App\Models\Room::where('status', 'available')->latest()->get();
        @endphp
        
        @if($rooms->isNotEmpty())
            <div class="rooms-grid">
                @foreach($rooms as $room)
                    <div class="room-card">
                        <h3>Room {{ $room->room_number }}</h3>
                        <p><strong>Floor:</strong> {{ $room->floor }}</p>
                        <p><strong>Capacity:</strong> {{ $room->capacity }} person(s)</p>
                        <p class="room-price">₱{{ number_format($room->monthly_rent, 2) }} / month</p>
                        <span class="room-status status-{{ $room->status }}">{{ ucfirst($room->status) }}</span>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-box">
                No rooms available at the moment. Please check back later.
            </div>
        @endif
    </section>

    <!-- Announcements Section -->
    <section>
        <h2>Announcements</h2>
        @php
    $announcements = \App\Models\Announcement::latest()->take(3)->get();
@endphp
        
        @if($announcements->isNotEmpty())
            @foreach($announcements as $announcement)
                <div class="announcement-card">
                    <h3>{{ $announcement->title }}</h3>
                    <p class="announcement-date">📅 Posted: {{ $announcement->post_date }}</p>
                    <p>{{ $announcement->content }}</p>
                </div>
            @endforeach
        @else
            <div class="empty-box">
                No announcements yet.
            </div>
        @endif
    </section>
</main>

<footer>
    © {{ date('Y') }} StayEase — Boarding House Management System. All rights reserved.
</footer>

</body>
</html>
