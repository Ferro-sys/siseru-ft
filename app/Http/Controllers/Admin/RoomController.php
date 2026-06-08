<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $query = Room::withCount('bookings');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('code', 'like', '%' . $request->search . '%');
            });
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $rooms = $query->paginate(10)->withQueryString();
        return view('admin.rooms.index', compact('rooms'));
    }

    public function create()
    {
        return view('admin.rooms.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'code'        => ['required', 'string', 'max:20', 'unique:rooms'],
            'type'        => ['required', 'in:classroom,meeting_room,lab,auditorium'],
            'capacity'    => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
            'location'    => ['required', 'string', 'max:255'],
            'facilities'  => ['nullable', 'array'],
            'status'      => ['required', 'in:available,maintenance,inactive'],
        ], [
            'name.required'     => 'Nama ruangan wajib diisi.',
            'code.required'     => 'Kode ruangan wajib diisi.',
            'code.unique'       => 'Kode ruangan sudah digunakan.',
            'type.required'     => 'Tipe ruangan wajib dipilih.',
            'capacity.required' => 'Kapasitas wajib diisi.',
            'location.required' => 'Lokasi wajib diisi.',
        ]);

        $validated['facilities'] = $request->input('facilities', []);

        Room::create($validated);
        return redirect()->route('admin.rooms.index')
            ->with('success', 'Ruangan berhasil ditambahkan!');
    }

    public function show(Room $room)
    {
        $bookings = $room->bookings()->with('user')
            ->orderBy('booking_date', 'desc')
            ->paginate(10);

        return view('admin.rooms.show', compact('room', 'bookings'));
    }

    public function edit(Room $room)
    {
        return view('admin.rooms.edit', compact('room'));
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'code'        => ['required', 'string', 'max:20', 'unique:rooms,code,' . $room->id],
            'type'        => ['required', 'in:classroom,meeting_room,lab,auditorium'],
            'capacity'    => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
            'location'    => ['required', 'string', 'max:255'],
            'facilities'  => ['nullable', 'array'],
            'status'      => ['required', 'in:available,maintenance,inactive'],
        ]);

        $validated['facilities'] = $request->input('facilities', []);

        $room->update($validated);
        return redirect()->route('admin.rooms.index')
            ->with('success', 'Data ruangan berhasil diperbarui!');
    }

    public function destroy(Room $room)
    {
        if ($room->bookings()->whereIn('status', ['pending', 'approved'])->exists()) {
            return back()->with('error', 'Ruangan tidak dapat dihapus karena masih ada peminjaman aktif.');
        }

        $room->delete();
        return redirect()->route('admin.rooms.index')
            ->with('success', 'Ruangan berhasil dihapus!');
    }
}
