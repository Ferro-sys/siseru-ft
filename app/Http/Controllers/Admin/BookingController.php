<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['user', 'room'])->orderBy('created_at', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('date')) {
            $query->where('booking_date', $request->date);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('booking_code', 'like', '%' . $request->search . '%')
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', '%' . $request->search . '%'))
                  ->orWhereHas('room', fn($r) => $r->where('name', 'like', '%' . $request->search . '%'));
            });
        }

        $bookings = $query->paginate(15)->withQueryString();
        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'room']);
        return view('admin.bookings.show', compact('booking'));
    }

    public function approve(Request $request, Booking $booking)
    {
        if ($booking->status !== 'pending') {
            return back()->with('error', 'Hanya peminjaman berstatus pending yang dapat disetujui.');
        }

        // Blok kode untuk memeriksa ketersediaan ruangan di jam yang ditentukan
        $conflict = Booking::where('room_id', $booking->room_id)
            ->where('booking_date', $booking->booking_date)
            ->where('status', 'approved')
            ->where('id', '!=', $booking->id)
            ->where(function ($q) use ($booking) {
                $q->whereBetween('start_time', [$booking->start_time, $booking->end_time])
                  ->orWhereBetween('end_time', [$booking->start_time, $booking->end_time])
                  ->orWhere(function ($q2) use ($booking) {
                      $q2->where('start_time', '<=', $booking->start_time)
                         ->where('end_time', '>=', $booking->end_time);
                  });
            })->exists();

        if ($conflict) {
            return back()->with('error', 'Terdapat konflik jadwal dengan peminjaman lain yang sudah disetujui.');
        }

        $booking->update([
            'status'      => 'approved',
            'admin_notes' => $request->admin_notes,
        ]);

        return back()->with('success', "Peminjaman {$booking->booking_code} berhasil disetujui!");
    }

    public function reject(Request $request, Booking $booking)
    {
        $request->validate([
            'admin_notes' => ['required', 'string', 'max:500'],
        ], [
            'admin_notes.required' => 'Alasan penolakan wajib diisi.',
        ]);

        if ($booking->status !== 'pending') {
            return back()->with('error', 'Hanya peminjaman berstatus pending yang dapat ditolak.');
        }

        $booking->update([
            'status'      => 'rejected',
            'admin_notes' => $request->admin_notes,
        ]);

        return back()->with('success', "Peminjaman {$booking->booking_code} ditolak.");
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();
        return redirect()->route('admin.bookings.index')
            ->with('success', 'Data peminjaman berhasil dihapus!');
    }
}
