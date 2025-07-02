<?php

namespace App\Observers;

use App\Models\Attendance;
use App\Models\AttendanceClockHistory;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class AttendanceClockHistoryObserver
{
    public function saved(AttendanceClockHistory $attendanceClockHistory): void
    {
        Log::info('Observer fired for ID: ' . $attendanceClockHistory->id); // debugging
        $attendance = $attendanceClockHistory->attendance;
        if ($attendance) {
            $this->recalculateAttendance($attendance);
        }
    }

    /**
     * Handle the AttendanceClockHistory "created" event.
     */
    public function created(AttendanceClockHistory $attendanceClockHistory): void
    {
        //Log::info('Clock history created:', $attendanceClockHistory->toArray());
    }

    /**
     * Handle the AttendanceClockHistory "updated" event.
     */
    public function updated(AttendanceClockHistory $attendanceClockHistory): void
    {
        //
        //Log::info('Clock history updated:', $attendanceClockHistory->toArray());
    }

    /**
     * Handle the AttendanceClockHistory "deleted" event.
     */
    public function deleted(AttendanceClockHistory $attendanceClockHistory): void
    {
        //
    }

    /**
     * Handle the AttendanceClockHistory "restored" event.
     */
    public function restored(AttendanceClockHistory $attendanceClockHistory): void
    {
        //
    }

    /**
     * Handle the AttendanceClockHistory "force deleted" event.
     */
    public function forceDeleted(AttendanceClockHistory $attendanceClockHistory): void
    {
        //
    }

    public function recalculateAttendance(Attendance $attendance): void
    {

        $today = $attendance->date ?? Carbon::today();
        $histories = $attendance->attendanceClockHistories()->orderBy('clock')->get();
        $logData = [];

        $count = $histories->count();


        Log::info("Clock history for {$attendance->id} is: {$count}");

        if ($count < 2) {
            return;
        }


        $clockIn = Carbon::parse($histories->first()->clock)->setDateFrom($today);
        $clockOut = Carbon::parse($histories->last()->clock)->setDateFrom($today);
        $totalMinutes = $clockIn->diffInMinutes($clockOut, true);

        $employee = $attendance->employee;
        $shift = $employee->shift;

        if($shift) {
            $shiftStart = Carbon::parse($shift->start_time)->setDateFrom($today);
            $shiftEnd = Carbon::parse($shift->end_time)->setDateFrom($today);

            // If it's a night shift (e.g. 22:00 to 06:00)
            if ($shiftEnd->lessThan($shiftStart)) {
                $shiftEnd->addDay();
                $threshold = Carbon::parse('20:00:00')->setDateFrom($today); // 8 PM
            } else {
                $threshold = Carbon::parse('12:00:00')->setDateFrom($today); // 12 PM
            }
        } else {
            // Default values if shift not set
            $shiftStart = Carbon::parse('09:00:00')->setDateFrom($today);
            $shiftEnd = Carbon::parse('17:00:00')->setDateFrom($today);
            $threshold = Carbon::parse('12:00:00')->setDateFrom($today); // Default noon
        }

        $shiftDuration = $shiftStart->diffInMinutes($shiftEnd, true);
        $lateMinutes = $clockIn->greaterThan($shiftStart) ? $clockIn->diffInMinutes($shiftStart, true) : 0;




        for ($i = 0; $i < $count; $i += 2) {
            $clockOut = null;
            // Determine out time
            if(isset($histories[$i + 1]) && $histories[$i + 1]->clock){
                $clockOut = Carbon::parse($histories[$i + 1]->clock)->setDateFrom($today);
            }
        }



        $totalOutsideAfterThreshold  = 0;

        for ($i = 1; $i < $count - 1; $i += 2) {
            $out = Carbon::parse($histories[$i]->clock);
            $nextIn = isset($histories[$i + 1]) ? Carbon::parse($histories[$i + 1]->clock) : null;

            // If out happens before shiftStart, assume it belongs to the shift day
            if ($out->lessThan($shiftStart)) {
                $out->addDay(); // edge case: night shift entries
            }

            if ($nextIn && $out->lt($nextIn)) {
                $gap = $out->diffInMinutes($nextIn, true);
                // $location = optional(json_decode($histories[$i]->extra_info, true))['location'] ?? null;

                if ($out->greaterThanOrEqualTo($threshold)) {
                    $totalOutsideAfterThreshold += $gap;
                }
            }
        }

        $breakMinutes = 0;

        $hasClockOut = !empty($clockOut);
        $isSecondPunch = $count == 2;

        $clockOutWithinRange = $hasClockOut && (
                ($clockOut->gt($threshold) && $clockOut->lessThanOrEqualTo($shiftEnd)) ||
                $clockOut->greaterThanOrEqualTo($shiftEnd)
            );

        if ($totalOutsideAfterThreshold || ($isSecondPunch && $clockOutWithinRange)) {
            $breakMinutes = max($totalOutsideAfterThreshold, 60);
        }


        // Log logic reasoning
        $logData['employee_id'] = $employee->id;
        $logData['date'] = $attendance->date;
        $logData['shift_start'] = $shiftStart->format('H:i');
        $logData['shift_end'] = $shiftEnd->format('H:i');
        $logData['outside_after_threshold'] = $totalOutsideAfterThreshold;
        $logData['break_reason'] = $totalOutsideAfterThreshold >= 60
            ? 'Break based on outside after threshold'
            : 'Default 1hr break used';
        $logData['late_minutes'] = $lateMinutes;

        $productiveMinutes = max(0, $totalMinutes - $breakMinutes);
        $expectedWorkMinutes = $shiftDuration - 60;
        $overTimeMinutes = 0;

        if (isset($employee->meta_fields['overtime_calculated'])) {
            $overTimeMinutes = max(0, $productiveMinutes - $expectedWorkMinutes);
            $logData['overtime'] = round($overTimeMinutes / 60, 2);
        } else {
            $logData['overtime'] = 'N/A - not calculated for this employee';
        }

        // Save calculated fields
        $attendance->update([
            'clock_in'     => $clockIn?->format('H:i:s'),
            'clock_out'    => $clockOut?->format('H:i:s'),
            'total_hours'  => $this->formatHoursAndMinutes($totalMinutes),
            'productive_time'  => $this->formatHoursAndMinutes($productiveMinutes),
            'late_time'    => $this->formatHoursAndMinutes($lateMinutes),
            'over_time'    => $this->formatHoursAndMinutes($overTimeMinutes),
            'break_time'   => $this->formatHoursAndMinutes($breakMinutes),
        ]);

        Log::info('Attendance calculation result:', $logData);
    }

    private function formatHoursAndMinutes($minutes)
    {
        $hours = floor($minutes / 60);
        $remainingMinutes = $minutes % 60;
        return (float) sprintf('%d.%02d', $hours, $remainingMinutes);
    }
}
