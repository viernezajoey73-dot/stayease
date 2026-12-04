<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'requester_name',
        'room_id',
        'issue_type',
        'description',
        'request_date',
        'priority',
        'status',
        'admin_notes',
        'completion_date',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}
