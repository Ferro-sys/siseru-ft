<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Auth::user()->bookings()
            ->with('room')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    public function create(Request $request)
    {
        $rooms = Room::where('status', 'available')->orderBy('name')->get();
        $selectedRoom = $request->room_id ? Room::find($request->room_id) : null;
        return view('bookings.create', compact('rooms', 'selectedRoom'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id'     => ['required', 'exists:rooms,id'],
            'purpose'     => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time'  => ['required', 'date_format:H:i'],
            'end_time'    => ['required', 'date_format:H:i', 'after:start_time'],
            'attendees'   => ['required', 'integer', 'min:1'],
        ], [
            'room_id.required'      => 'Pilih ruangan terlebih dahulu.',
            'purpose.required'      => 'Tujuan peminjaman wajib diisi.',
            'booking_date.required' => 'Tanggal peminjaman wajib diisi.',
            'booking_date.after_or_equal' => 'Tanggal harus hari ini atau setelahnya.',
            'start_time.required'   => 'Jam mulai wajib diisi.',
            'end_time.required'     => 'Jam selesai wajib diisi.',
            'end_time.after'        => 'Jam selesai harus setelah jam mulai.',
            'attendees.required'    => 'Jumlah peserta wajib diisi.',
            'attendees.min'         => 'Jumlah peserta minimal 1.',
        ]);

        $room = Room::findOrFail($validated['room_id']);

        // Check capacity
        if ($validated['attendees'] > $room->capacity) {
            return back()->withErrors(['attendees' => "Jumlah peserta melebihi kapasitas ruangan ({$room->capacity} orang)."])->withInput();
        }

        // Check availability
        if (!$room->isAvailableAt($validated['booking_date'], $validated['start_time'], $validated['end_time'])) {
            return back()->withErrors(['booking_date' => 'Ruangan sudah dibooking pada waktu tersebut.'])->withInput();
        }

        $booking = Booking::create([
            'user_id'      => Auth::id(),
            'room_id'      => $validated['room_id'],
            'booking_code' => Booking::generateCode(),
            'purpose'      => $validated['purpose'],
            'description'  => $validated['description'] ?? null,
            'booking_date' => $validated['booking_date'],
            'start_time'   => $validated['start_time'],
            'end_time'     => $validated['end_time'],
            'attendees'    => $validated['attendees'],
            'status'       => 'pending',
        ]);

        return redirect()->route('bookings.show', $booking)
            ->with('success', "Peminjaman berhasil diajukan! Kode: {$booking->booking_code}");
    }

    public function show(Booking $booking)
    {
        // Users can only see their own bookings
        if (!Auth::user()->isAdmin() && $booking->user_id !== Auth::id()) {
            abort(403);
        }
        $booking->load(['room', 'user']);
        return view('bookings.show', compact('booking'));
    }

    public function cancel(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        if (!in_array($booking->status, ['pending', 'approved'])) {
            return back()->with('error', 'Peminjaman tidak dapat dibatalkan.');
        }

        $booking->update(['status' => 'cancelled']);
        return redirect()->route('bookings.index')
            ->with('success', 'Peminjaman berhasil dibatalkan.');
    }
}
