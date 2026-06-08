<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'code', 'type', 'capacity', 'description',
        'location', 'facilities', 'status', 'image'
    ];

    protected $casts = [
        'facilities' => 'array',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function approvedBookings()
    {
        return $this->hasMany(Booking::class)->where('status', 'approved');
    }

    public function isAvailableAt($date, $startTime, $endTime, $excludeId = null)
    {
        $query = $this->bookings()
            ->where('booking_date', $date)
            ->where('status', 'approved')
            ->where(function ($q) use ($startTime, $endTime) {
                $q->whereBetween('start_time', [$startTime, $endTime])
                  ->orWhereBetween('end_time', [$startTime, $endTime])
                  ->orWhere(function ($q2) use ($startTime, $endTime) {
                      $q2->where('start_time', '<=', $startTime)
                         ->where('end_time', '>=', $endTime);
                  });
            });

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->count() === 0;
    }

    public function getTypeLabel()
    {
        return match($this->type) {
            'classroom'    => 'Kelas',
            'meeting_room' => 'Ruang Rapat',
            'lab'          => 'Laboratorium',
            'auditorium'   => 'Auditorium',
            default        => ucfirst($this->type),
        };
    }

    public function getStatusBadge()
    {
        return match($this->status) {
            'available'   => '<span class="badge bg-success">Tersedia</span>',
            'maintenance' => '<span class="badge bg-warning">Maintenance</span>',
            'inactive'    => '<span class="badge bg-danger">Tidak Aktif</span>',
            default       => '<span class="badge bg-secondary">Unknown</span>',
        };
    }
}
