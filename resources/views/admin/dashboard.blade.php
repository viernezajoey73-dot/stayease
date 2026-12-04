<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Dashboard — StayEase</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: Arial, sans-serif; }
        body { background: #f1f5f9; }
        
        /* Sidebar */
        .sidebar { width: 220px; background: #1e40af; min-height: 100vh; position: fixed; top: 0; left: 0; padding-top: 1rem; }
        .sidebar h2 { color: white; padding: 1rem 1.5rem; font-size: 1.2rem; border-bottom: 1px solid rgba(255,255,255,0.2); }
        .sidebar a { display: block; color: #e0e7ff; padding: 0.75rem 1.5rem; text-decoration: none; }
        .sidebar a:hover { background: rgba(255,255,255,0.1); color: white; }
        
        /* Main Content */
        .main { margin-left: 220px; padding: 2rem; }
        h1 { color: #1e40af; margin-bottom: 2rem; }
        h2 { color: #475569; margin: 2.5rem 0 1rem; font-size: 1.2rem; }
        
        /* Stats Grid */
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 2rem; }
        .card { background: white; border-radius: 8px; padding: 1.5rem; box-shadow: 0 2px 6px rgba(0,0,0,0.05); border-top: 4px solid #cbd5e1; }
        .card.blue { border-top-color: #3b82f6; }
        .card.green { border-top-color: #22c55e; }
        .card.yellow { border-top-color: #eab308; }
        .card.purple { border-top-color: #8b5cf6; }
        .card.orange { border-top-color: #f97316; }
        .card h3 { font-size: 0.9rem; color: #64748b; margin-bottom: 0.5rem; }
        .card .num { font-size: 2rem; font-weight: bold; color: #1e293b; }
        
        /* Quick Links */
        .btn-group { display: flex; flex-wrap: wrap; gap: 1rem; margin-top: 1rem; }
        .btn { padding: 0.75rem 1.25rem; border-radius: 6px; text-decoration: none; font-weight: bold; color: white; }
        .btn.blue { background: #1e40af; }
        .btn.green { background: #16a34a; }
        .btn.yellow { background: #ca8a04; }
        .btn.orange { background: #ea580c; }
        .btn:hover { opacity: 0.9; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>🏨 StayEase</h2>
    <a href="{{ url('/admin/dashboard') }}">📊 Dashboard</a>
    <a href="{{ route('admin.rooms.index') }}">🚪 Rooms</a>
    <a href="{{ route('admin.tenants.index') }}">👤 Tenants</a>
    <a href="{{ route('admin.payments.index') }}">💰 Payments</a>
    <a href="{{ route('admin.announcements.index') }}">📢 Announcements</a>
    <a href="{{ route('admin.maintenance-requests.index') }}">🔧 Maintenance</a>
    <hr style="border-color: rgba(255,255,255,0.1); margin: 1rem 0;">
    <a href="{{ url('/') }}">🏠 Back to Home</a>
</div>

<div class="main">
    <h1>Welcome to StayEase Admin Dashboard</h1>

    <!-- Stats Cards -->
    <div class="grid">
        <div class="card blue">
            <h3>Total Rooms</h3>
            <div class="num">{{ $totalRooms }}</div>
        </div>
        <div class="card green">
            <h3>Available Rooms</h3>
            <div class="num">{{ $availableRooms }}</div>
        </div>
        <div class="card yellow">
            <h3>Occupied Rooms</h3>
            <div class="num">{{ $occupiedRooms }}</div>
        </div>
        <div class="card purple">
            <h3>Active Tenants</h3>
            <div class="num">{{ $totalTenants }}</div>
        </div>
        <div class="card orange">
            <h3>Pending Requests</h3>
            <div class="num">{{ $pendingRequests }}</div>
        </div>
        <div class="card">
            <h3>Total Income</h3>
            <div class="num">₱{{ number_format($totalPayments, 0) }}</div>
        </div>
    </div>

    <!-- Quick Actions -->
    <h2>Quick Actions</h2>
    <div class="btn-group">
        <a href="{{ route('admin.rooms.create') }}" class="btn blue">+ Add New Room</a>
        <a href="{{ route('admin.tenants.create') }}" class="btn green">+ Add New Tenant</a>
        <a href="{{ route('admin.payments.create') }}" class="btn yellow">+ Record Payment</a>
        <a href="{{ route('admin.maintenance-requests.create') }}" class="btn orange">+ New Request</a>
    </div>
</div>

</body>
</html>
