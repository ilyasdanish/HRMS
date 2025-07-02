<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\Attendance;

class EmployeeAttendanceSeeder extends Seeder
{
    public function run()
    {
        $employeeId = '844b57f7-ccd4-4ff0-bb21-3ae3e2d61598';
        $startDate = Carbon::now()->subMonths(3)->startOfMonth();
        $endDate = Carbon::now()->endOfMonth();

        $absentDays = collect([
            '2024-03-31', // Public holiday
            '2025-04-01', // Public holiday
            '2024-02-10', '2024-03-12', '2025-03-15', '2025-04-9', '2025-04-15',// Random absent days
        ]);

        $clockIn = '08:00:00';
        $clockOut = '17:00:00';

        $date = $startDate->copy();

        while ($date->lte($endDate)) {
            $day = $date->format('Y-m-d');

            // Skip weekends (Sat: 6, Sun: 0), public holidays, or absent days
            if (in_array($date->dayOfWeek, [0, 6]) || $absentDays->contains($day)) {
                $date->addDay();
                continue;
            }

            $attendanceId = Str::uuid()->toString();

            // Insert attendance
            DB::table('attendances')->insert([
                'id' => $attendanceId,
                'employee_id' => $employeeId,
                'date' => $day,
                'clock_in' => $clockIn,
                'clock_out' => $clockOut,
                'total_hours' => 9.00,
                'status' => 1,
                'created_by' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Insert clock history (2 entries)
            DB::table('attendance_clock_history')->insert([
                [
                    'id' => Str::uuid()->toString(),
                    'attendance_id' => $attendanceId,
                    'clock' => $clockIn,
                    'extra_info' => json_encode(['source' => 'seed']),
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'id' => Str::uuid()->toString(),
                    'attendance_id' => $attendanceId,
                    'clock' => $clockOut,
                    'extra_info' => json_encode(['source' => 'seed']),
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);

            $date->addDay();
        }

        $this->command->info('Attendance records seeded successfully for last 3 months.');
    }
}
