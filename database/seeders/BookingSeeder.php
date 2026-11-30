<?php

namespace Database\Seeders;

use App\Models\Booking;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $labs = Booking::labNames();
        $statuses = array_keys(Booking::statusOptions());

        // Create a few specific sample bookings
        $samples = [
            [
                'student_name' => 'Aarav Sharma',
                'student_id' => 'STU-10231',
                'lab_name' => $labs[1],
                'computer_number' => 'PC-12',
                'booking_date' => '2025-11-03',
                'start_time' => '09:00:00',
                'end_time' => '11:00:00',
                'purpose' => 'Java programming assignment - Data Structures',
                'status' => 'approved',
                'notes' => 'Requires JDK installed workstation',
            ],
            [
                'student_name' => 'Priya Patel',
                'student_id' => 'STU-10487',
                'lab_name' => $labs[3],
                'computer_number' => 'PC-05',
                'booking_date' => '2025-11-04',
                'start_time' => '14:00:00',
                'end_time' => '16:30:00',
                'purpose' => 'Photoshop and Illustrator coursework',
                'status' => 'pending',
                'notes' => null,
            ],
            [
                'student_name' => 'Rohan Mehta',
                'student_id' => 'STU-10993',
                'lab_name' => $labs[2],
                'computer_number' => 'PC-18',
                'booking_date' => '2025-11-05',
                'start_time' => '10:00:00',
                'end_time' => '12:00:00',
                'purpose' => 'Cisco packet tracer networking lab',
                'status' => 'approved',
                'notes' => 'Network simulation practical',
            ],
            [
                'student_name' => 'Ananya Reddy',
                'student_id' => 'STU-11045',
                'lab_name' => $labs[4],
                'computer_number' => 'PC-07',
                'booking_date' => '2025-11-06',
                'start_time' => '13:00:00',
                'end_time' => '15:00:00',
                'purpose' => 'SQL database query practice for mid-term',
                'status' => 'completed',
                'notes' => 'Completed all exercises successfully',
            ],
            [
                'student_name' => 'Karan Singh',
                'student_id' => 'STU-11209',
                'lab_name' => $labs[0],
                'computer_number' => 'PC-21',
                'booking_date' => '2025-11-07',
                'start_time' => '11:00:00',
                'end_time' => '13:00:00',
                'purpose' => 'Online research for final year project',
                'status' => 'pending',
                'notes' => 'Needs internet access',
            ],
            [
                'student_name' => 'Sneha Iyer',
                'student_id' => 'STU-11330',
                'lab_name' => $labs[1],
                'computer_number' => 'PC-03',
                'booking_date' => '2025-11-08',
                'start_time' => '15:00:00',
                'end_time' => '17:00:00',
                'purpose' => 'Python machine learning model training',
                'status' => 'approved',
                'notes' => 'Requires GPU-enabled workstation',
            ],
        ];

        foreach ($samples as $sample) {
            Booking::create($sample);
        }

        // Generate additional random bookings
        Booking::factory(14)->create();
    }
}
