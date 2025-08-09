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
        $employees = Employee::with(['shift', 'leaves', 'region'])->get();

        foreach ($employees as $employee) {
            if (!$employee->shift) {
                continue;
            }

            $meta_fields = $employee->meta_fields;
            $regionId = $meta_fields['region_id'] ?? null;

            // Fetch holidays for this region
            $holidays = Holiday::where(function ($query) use ($regionId) {
                $query->whereHas('regions', function ($q) use ($regionId) {
                    $q->where('regions.id', $regionId);
                })
                    ->orWhereDoesntHave('regions');
            })->get();

            // Timezone & date
            $timezone = $employee->region?->timezone ?? config('app.timezone');
            $nowInZone = now()->setTimezone($timezone);
            $localDate = $nowInZone->toDateString();
            $dayOfWeek = $nowInZone->dayOfWeek; // 0=Sunday, 6=Saturday

            // 1. Attendance already exists → skip
            if (Attendance::where('employee_id', $employee->id)
                ->where('date', $localDate)
                ->exists()) {
                continue;
            }

            // 2. Approved leave → mark leave type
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

            // 3. Holiday → mark holiday
            $holiday = $holidays->first(function ($holiday) use ($localDate) {
                return $holiday->start_date <= $localDate && $holiday->end_date >= $localDate;
            });

            if ($holiday) {
                $this->logAttendance($employee, $localDate, 4); // Holiday
                continue;
            }

            // Parse working days (default Mon–Fri)
            $workingDays = isset($meta_fields['working_days'])
                ? json_decode($meta_fields['working_days'], true)
                : [1, 2, 3, 4, 5];

            // 4. Not a working day
            if (!in_array($dayOfWeek, $workingDays)) {
                $this->logAttendance($employee, $localDate, 6); // Not a working day
                continue;
            }

            // 5. Weekend but not in working days
            if ($nowInZone->isWeekend() && !in_array($dayOfWeek, $workingDays)) {
                $this->logAttendance($employee, $localDate, 5); // Weekend
                continue;
            }

            // 6. Shift still running → skip until end
            $shiftEnd = Carbon::createFromFormat('H:i:s', $employee->shift->end_time, $timezone);
            $shiftStart = Carbon::createFromFormat('H:i:s', $employee->shift->start_time, $timezone);

            $shiftEndToday = $nowInZone->copy()->setTimeFrom($shiftEnd);
            if ($shiftEnd->lessThan($shiftStart)) {
                $shiftEndToday->addDay(); // night shift
            }

            if ($nowInZone->lt($shiftEndToday)) {
                continue; // Wait until shift ends
            }

            // 7. Mark as Absent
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
