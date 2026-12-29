<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Seat;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Demo data. Passwords are plain here, but the User model hashes them automatically.
     *
     * Admin login:   admin@readingroom.test / Admin@12345
     * Student login: see README (all students use Student@12345; students cannot log in to the admin panel)
     */
    public function run(): void
    {
        // ---- Users -------------------------------------------------------------
        User::updateOrCreate(['email' => 'admin@readingroom.test'], [
            'name' => 'Library Admin', 'phone' => '9000000000',
            'password' => 'Admin@12345', 'role' => 'admin',
        ]);

        $students = [];
        foreach ([
            ['Alice Johnson', 'alice@student.test', '9000000001'],
            ['Bob Smith',     'bob@student.test',   '9000000002'],
            ['Carol Davis',   'carol@student.test', '9000000003'],
            ['David Lee',     'david@student.test', '9000000004'],
        ] as [$name, $email, $phone]) {
            $students[] = User::updateOrCreate(['email' => $email], [
                'name' => $name, 'phone' => $phone,
                'password' => 'Student@12345', 'role' => 'student',
            ]);
        }

        // ---- Seats (15): R-01..R-08 standard, R-09..R-12 premium, R-13..R-15 quiet zone ----
        $seats = [];
        for ($i = 1; $i <= 15; $i++) {
            $number = sprintf('R-%02d', $i);
            $type = $i <= 8 ? 'standard' : ($i <= 12 ? 'premium' : 'quiet_zone');

            $seats[$i] = Seat::updateOrCreate(['seat_number' => $number], [
                'seat_type' => $type,
                'status'    => $i === 8 ? 'inactive' : 'active', // R-08 is out of service for the demo
                'notes'     => match (true) {
                    $i === 8      => 'Out of service - broken chair.',
                    $type === 'premium'    => 'Power socket and desk lamp.',
                    $type === 'quiet_zone' => 'Silent area, no talking.',
                    default       => null,
                },
            ]);
        }

        // ---- Bookings (only when the table is empty so re-seeding doesn't duplicate) ----
        if (Booking::count() === 0) {
            $today = now()->toDateString();
            $tomorrow = now()->addDay()->toDateString();
            $yesterday = now()->subDay()->toDateString();

            $rows = [
                // user, seat, date, start, end, status, purpose
                [0, 1, $today,     '09:00', '11:00', 'confirmed', 'Exam revision'],
                [1, 1, $today,     '11:00', '13:00', 'pending',   'Group assignment'],   // back-to-back, same seat: allowed
                [2, 2, $today,     '09:00', '11:00', 'confirmed', 'Reading'],            // same time, different seat: allowed
                [3, 1, $today,     '09:00', '11:00', 'cancelled', 'Cancelled - ignored by conflict check'],
                [0, 9, $tomorrow,  '14:00', '16:00', 'pending',   'Project work'],
                [1, 13, $tomorrow, '10:00', '12:00', 'confirmed', 'Thesis writing'],
                [2, 3, $yesterday, '10:00', '12:00', 'completed', 'Study session'],
            ];

            foreach ($rows as [$u, $s, $date, $start, $end, $status, $purpose]) {
                Booking::create([
                    'user_id' => $students[$u]->id,
                    'seat_id' => $seats[$s]->id,
                    'booking_date' => $date,
                    'start_time' => $start,
                    'end_time' => $end,
                    'status' => $status,
                    'purpose' => $purpose,
                ]);
            }
        }
    }
}
