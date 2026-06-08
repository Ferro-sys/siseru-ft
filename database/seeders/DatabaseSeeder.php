<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Room;
use App\Models\Booking;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        $admin = User::create([
            'name'       => 'Administrator',
            'email'      => 'admin@uhamka.ac.id',
            'nim_nip'    => 'ADMIN001',
            'phone'      => '081234567890',
            'role'       => 'admin',
            'department' => 'IT Department',
            'password'   => Hash::make('admin123'),
        ]);

        // Regular users
        $users = [
            ['name' => 'Perdylasta',            'email' => 'perdylasta@uhamka.ac.id',   'nim_nip' => '2403015006', 'department' => 'Teknik Informatika'],
            ['name' => 'Rahmawati Fauziah',     'email' => 'rahmawati@uhamka.ac.id',    'nim_nip' => '2403015103', 'department' => 'Teknik Informatika'],
            ['name' => 'Aan',                   'email' => 'aan@uhamka.ac.id',          'nim_nip' => '2403015013', 'department' => 'Teknik Informatika'],
        ];

        foreach ($users as $userData) {
            User::create(array_merge($userData, [
                'phone'    => '08' . rand(1000000000, 9999999999),
                'role'     => 'user',
                'password' => Hash::make('password'),
            ]));
        }

        // Rooms
        $rooms = [
            [
                'name'       => 'Ruang Kelas A101',
                'code'       => 'A101',
                'type'       => 'classroom',
                'capacity'   => 40,
                'location'   => 'Gedung A, Lantai 1',
                'description' => 'Ruang kelas standar dengan fasilitas lengkap.',
                'facilities' => ['Proyektor', 'AC', 'Papan Tulis', 'WiFi'],
                'status'     => 'available',
            ],
            [
                'name'       => 'Ruang Kelas B202',
                'code'       => 'B202',
                'type'       => 'classroom',
                'capacity'   => 35,
                'location'   => 'Gedung B, Lantai 2',
                'description' => 'Ruang kelas dengan kursi beroda untuk diskusi.',
                'facilities' => ['Proyektor', 'AC', 'Papan Tulis'],
                'status'     => 'available',
            ],
            [
                'name'       => 'Lab Komputer 1',
                'code'       => 'LAB01',
                'type'       => 'lab',
                'capacity'   => 30,
                'location'   => 'Gedung C, Lantai 1',
                'description' => 'Lab komputer dengan 30 unit PC spesifikasi tinggi.',
                'facilities' => ['30 Unit PC', 'AC', 'Proyektor', 'WiFi', 'Server'],
                'status'     => 'available',
            ],
            [
                'name'       => 'Ruang Rapat Utama',
                'code'       => 'RR01',
                'type'       => 'meeting_room',
                'capacity'   => 20,
                'location'   => 'Gedung Rektorat, Lantai 2',
                'description' => 'Ruang rapat eksekutif dengan peralatan konferensi.',
                'facilities' => ['TV Conference', 'AC', 'Whiteboard', 'WiFi', 'Sound System'],
                'status'     => 'available',
            ],
            [
                'name'       => 'Aula Serbaguna',
                'code'       => 'AULA01',
                'type'       => 'auditorium',
                'capacity'   => 200,
                'location'   => 'Gedung Pusat, Lantai 1',
                'description' => 'Aula besar untuk kegiatan seminar dan acara kampus.',
                'facilities' => ['Sound System', 'AC', 'Proyektor Ganda', 'Panggung', 'WiFi'],
                'status'     => 'available',
            ],
            [
                'name'       => 'Ruang Kelas C303',
                'code'       => 'C303',
                'type'       => 'classroom',
                'capacity'   => 45,
                'location'   => 'Gedung C, Lantai 3',
                'description' => 'Ruang kelas kapasitas besar.',
                'facilities' => ['Proyektor', 'AC', 'Papan Tulis'],
                'status'     => 'maintenance',
            ],
        ];

        $createdRooms = [];
        foreach ($rooms as $roomData) {
            $createdRooms[] = Room::create($roomData);
        }

        // Sample bookings
        $allUsers = User::where('role', 'user')->get();
        $availableRooms = Room::where('status', 'available')->get();

        $sampleBookings = [
            ['status' => 'approved', 'days_offset' => 1],
            ['status' => 'approved', 'days_offset' => 2],
            ['status' => 'pending',  'days_offset' => 3],
            ['status' => 'pending',  'days_offset' => 4],
            ['status' => 'rejected', 'days_offset' => -2],
            ['status' => 'approved', 'days_offset' => 5],
        ];

        $purposes = ['Kuliah Pengganti', 'Rapat Organisasi', 'Seminar', 'Praktikum Tambahan', 'Bimbingan Skripsi'];

        foreach ($sampleBookings as $i => $sample) {
            $user = $allUsers[$i % $allUsers->count()];
            $room = $availableRooms[$i % $availableRooms->count()];
            $startHour = 8 + ($i * 2) % 10;

            Booking::create([
                'user_id'      => $user->id,
                'room_id'      => $room->id,
                'booking_code' => Booking::generateCode(),
                'purpose'      => $purposes[$i % count($purposes)],
                'description'  => 'Deskripsi kegiatan ' . ($i + 1),
                'booking_date' => now()->addDays($sample['days_offset'])->format('Y-m-d'),
                'start_time'   => sprintf('%02d:00', $startHour),
                'end_time'     => sprintf('%02d:00', $startHour + 2),
                'attendees'    => rand(10, 30),
                'status'       => $sample['status'],
                'admin_notes'  => $sample['status'] === 'rejected' ? 'Jadwal bentrok dengan kegiatan lain.' : null,
            ]);
        }
    }
}
