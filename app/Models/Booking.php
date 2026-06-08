<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'room_id', 'booking_code', 'purpose', 'description',
        'booking_date', 'start_time', 'end_time', 'attendees', 'status', 'admin_notes'
    ];

    protected $casts = [
        'booking_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public static function generateCode()
    {
        $prefix = 'BK';
        $date = now()->format('Ymd');
        $random = strtoupper(substr(uniqid(), -4));
        return "{$prefix}-{$date}-{$random}";
    }

    public function getStatusBadge()
    {
        return match($this->status) {
            'pending'   => '<span class="badge bg-warning text-dark">Menunggu</span>',
            'approved'  => '<span class="badge bg-success">Disetujui</span>',
            'rejected'  => '<span class="badge bg-danger">Ditolak</span>',
            'cancelled' => '<span class="badge bg-secondary">Dibatalkan</span>',
            default     => '<span class="badge bg-light text-dark">Unknown</span>',
        };
    }

    public function getDurationInHours()
    {
        $start = \Carbon\Carbon::createFromTimeString($this->start_time);
        $end   = \Carbon\Carbon::createFromTimeString($this->end_time);
        return $start->diffInMinutes($end) / 60;
    }
}
