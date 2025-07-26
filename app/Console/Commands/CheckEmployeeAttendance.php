<?php

namespace App\Console\Commands;

use App\Models\Holiday;
use Illuminate\Console\Command;
use App\Models\Employee;
use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class CheckEmployeeAttendance extends Command
{
    protected $signature = 'attendance:check-missing';
    protected $description = 'Check and create attendance record for employees who missed clock-in and are not on leave';

    public function handle()
    {
        $employees = Employee::with(['shift', 'leaves'])->get();


        foreach ($employees as $employee) {
            if (!$employee->shift) {
                continue;
            }

            //$holidays = Holiday::all();

            $meta_fields = $employee->meta_fields;

            $regionId = $meta_fields['region_id'];

            $holidays = Holiday::where(function ($query) use ($regionId) {
                $query->whereHas('regions', function ($q) use ($regionId) {
                    $q->where('regions.id', $regionId);
                })
                    ->orWhereDoesntHave('regions'); // holidays with no region
            })
            ->get();

            $timezone = $employee->region?->timezone ?? config('app.timezone');
            $nowInZone = now()->setTimezone($timezone);
            $localDate = $nowInZone->toDateString();

            // Skip if attendance already exists
            $attendanceExists = Attendance::where('employee_id', $employee->id)
                ->where('date', $localDate)
                ->exists();

            if ($attendanceExists) {
                continue;
            }

            // Check for approved leave
            $leave = $employee->leaves
                ->where('status', 'approved')
                ->first(function ($leave) use ($localDate) {
                    return $leave->start_date <= $localDate && $leave->end_date >= $localDate;
                });

            if ($leave) {
                $status = $leave->leaveType->short_name ?? ($leave->leaveType->wfh ? 3 : 2);
                $this->logAttendance($employee, $localDate, $status);
                continue;
            }

            // Parse working days from employee's meta_fields
            $workingDays = isset($meta_fields['working_days'])
                ? json_decode($meta_fields['working_days'], true)
                : [1, 2, 3, 4, 5]; // Default Mon–Fri

            $dayOfWeek = $nowInZone->dayOfWeek; // 0 (Sunday) to 6 (Saturday)

            // Check if it's not a working day
            if (!in_array($dayOfWeek, $workingDays)) {
                $this->logAttendance($employee, $localDate, 6); // Not a working day
                continue;
            }

            $isWeekend = $nowInZone->isWeekend();

            if ($isWeekend) {
                $this->logAttendance($employee, $localDate, 5); // Weekend
                continue;
            }

            // Check for holiday
            $holiday = $holidays->first(function ($holiday) use ($localDate) {
                return $holiday->start_date <= $localDate && $holiday->end_date >= $localDate;
            });

            if ($holiday) {
                $this->logAttendance($employee, $localDate, 4); // Holiday
                continue;
            }

            // Check if shift has ended (handle night shift)
            $shiftEnd = Carbon::createFromFormat('H:i:s', $employee->shift->end_time, $timezone);
            $shiftStart = Carbon::createFromFormat('H:i:s', $employee->shift->start_time, $timezone);

            $shiftEndToday = $nowInZone->copy()->setTimeFrom($shiftEnd);

            if ($shiftEnd->lessThan($shiftStart)) {
                // Night shift: shift ends next day
                $shiftEndToday->addDay();
            }

            if ($nowInZone->lt($shiftEndToday)) {
                // Still time left to clock in
                continue;
            }

            // Otherwise mark as absent
            $this->logAttendance($employee, $localDate, 0); // Absent
        }

        $this->info('Attendance check complete.');
    }

    private function logAttendance($employee, $date, $status)
    {
        Attendance::create([
            'employee_id' => $employee->id,
            'date' => $date,
            'status' => $status,
        ]);
    }
}
