<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $query = Room::where('status', 'available');

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('capacity')) {
            $query->where('capacity', '>=', $request->capacity);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('code', 'like', '%' . $request->search . '%')
                  ->orWhere('location', 'like', '%' . $request->search . '%');
            });
        }

        $rooms = $query->paginate(9)->withQueryString();
        return view('rooms.index', compact('rooms'));
    }

    public function show(Room $room)
    {
        $upcomingBookings = $room->approvedBookings()
            ->where('booking_date', '>=', today())
            ->orderBy('booking_date')
            ->orderBy('start_time')
            ->take(10)
            ->get();

        return view('rooms.show', compact('room', 'upcomingBookings'));
    }

    public function schedule(Request $request)
    {
        $rooms = Room::where('status', 'available')->get();
        $selectedDate = $request->get('date', today()->format('Y-m-d'));

        $bookings = Booking::with(['room', 'user'])
            ->where('booking_date', $selectedDate)
            ->where('status', 'approved')
            ->orderBy('start_time')
            ->get();

        return view('rooms.schedule', compact('rooms', 'bookings', 'selectedDate'));
    }

    public function checkAvailability(Request $request)
    {
        $request->validate([
            'room_id'    => 'required|exists:rooms,id',
            'date'       => 'required|date|after_or_equal:today',
            'start_time' => 'required',
            'end_time'   => 'required|after:start_time',
        ]);

        $room = Room::findOrFail($request->room_id);
        $available = $room->isAvailableAt(
            $request->date,
            $request->start_time,
            $request->end_time
        );

        return response()->json([
            'available' => $available,
            'message'   => $available ? 'Ruangan tersedia!' : 'Ruangan sudah dibooking pada waktu ini.',
        ]);
    }
}
