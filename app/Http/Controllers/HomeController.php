<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Room;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $announcements = Announcement::latest()->take(3)->get();
        $rooms = Room::where('status', 'available')->get();
        return view('home', compact('announcements', 'rooms'));
    }
}
