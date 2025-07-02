<?php
namespace App\Http\Services;

use App\Models\Attendance;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AttendanceAnalyticsService
{
    protected $employee;
    protected $isClockIn;
    protected $isClockOut;
    protected $clockIn;
    protected $clockOut;

    public function __construct($employee)
    {
        $this->employee = $employee;
        $this->isClockIn = false;
        $this->isClockOut = false;
        $this->clockIn = '';
        $this->clockOut = '';
    }

    /**
     * Get working days of the employee from meta fields, defaulting to Monday-Friday.
     */
    private function getWorkingDays(): array
    {
        return isset($this->employee->meta_fields['working_days'])
            ? json_decode($this->employee->meta_fields['working_days'])
            : [1, 2, 3, 4, 5]; // Default Mon–Fri
    }

    /**
     * Get shift hours of the employee, defaulting to 8 hours.
     */
    private function getShiftHours(): int
    {
        $shift = $this->employee->shift;
        if ($shift) {
            $start = Carbon::createFromFormat('H:i:s', $shift->start_time);
            $end = Carbon::createFromFormat('H:i:s', $shift->end_time);
            return $start->diffInHours($end);
        }
        return 8; // Default 8 hours shift
    }

    private function formatHoursAndMinutes($minutes)
    {
        $hours = floor($minutes / 60);
        $remainingMinutes = $minutes % 60;
        return (float) sprintf('%d.%02d', $hours, $remainingMinutes);
    }


    /**
     * Get worked minutes between two dates (including clock history).
     */
    private function getWorkedMinutesBetweenDates(Carbon $startDate, Carbon $endDate, $clockInOut = false): int
    {
        $attendances = Attendance::where('employee_id', $this->employee->id)
            ->whereBetween('date', [$startDate->toDateString(), $endDate->toDateString()])
            ->get();

        return $attendances->reduce(function ($totalMinutes, $attendance) use ($startDate, $clockInOut) {
            return $totalMinutes + $this->calculateAttendanceMinutes($attendance, $clockInOut);
        }, 0);
    }

    /**
     * Helper method to calculate worked minutes for a specific attendance.
     */
    private function calculateAttendanceMinutes($attendance, $clockInOut = false): int
    {
        $date = Carbon::parse($attendance->date)->toDateString();
        $minutes = 0;

        $clockHistory = DB::table('attendance_clock_history')
            ->where('attendance_id', $attendance->id)
            ->orderBy('clock')
            ->get();

        if ($clockHistory->isNotEmpty()) {
            for ($i = 0; $i < count($clockHistory); $i += 2) {
                $in = Carbon::parse("$date {$clockHistory[$i]->clock}");
                if($clockInOut) {
                    $this->isClockIn = true;
                    $this->clockIn = $in;
                }
                if(isset($clockHistory[$i + 1])) {
                    $out = Carbon::parse("$date {$clockHistory[$i + 1]->clock}");
                    if($clockInOut) {
                        $this->isClockOut = true;
                        $this->clockOut = $out;
                    }

                }else {
                    $out = Carbon::now();
                }

                if ($out->lessThan($in)) {
                    $out->addDay();
                }



                $minutes += $out->diffInMinutes($in, true);
            }
        } elseif ($attendance->clock_in) {
            $in = Carbon::parse("$date {$attendance->clock_in}");
            if($clockInOut) {
                $this->isClockIn = true;
                $this->clockIn = $in;
            }
            if(isset($attendance->clock_out)) {
                $out = Carbon::parse("$date {$attendance->clock_out}");
                if($clockInOut) {
                    $this->isClockOut = true;
                    $this->clockOut = $out;
                }
            }else {
                $out = Carbon::now();
            }

            if ($out->lessThan($in)) {
                $out->addDay();
            }

            $minutes += $in->diffInMinutes($out, true);
        }

        return $minutes;
    }

    private function calculateBreakMinutesFromClockHistory($attendance): int
    {
        $date = Carbon::parse($attendance->date)->toDateString();
        $breakMinutes = 0;

        $clockHistory = DB::table('attendance_clock_history')
            ->where('attendance_id', $attendance->id)
            ->orderBy('clock')
            ->get();

        for ($i = 1; $i < count($clockHistory) - 1; $i += 2) {
            $out = Carbon::parse("$date {$clockHistory[$i]->clock}");
            $nextIn = Carbon::parse("$date {$clockHistory[$i + 1]->clock}");

            if ($nextIn->lessThan($out)) {
                $nextIn->addDay();
            }

            $breakMinutes += $nextIn->diffInMinutes($out, true);
        }

        return $breakMinutes;
    }


    /**
     * Get worked hours for the current week.
     */
    public function getWorkedHoursForWeek(Carbon $date): float
    {
        $start = $date->copy()->startOfWeek();
        $end = $date->copy()->endOfWeek();
        $minutes = $this->getWorkedMinutesBetweenDates($start, $end);
        return $this->formatHoursAndMinutes($minutes);
    }

    /**
     * Get worked hours for the current month.
     */
    public function getWorkedHoursForMonth(Carbon $date, ?Carbon $endDate = null): float
    {
        $start = $date->copy()->startOfMonth();
        $end = $endDate ?? $date->copy()->endOfMonth();
        $minutes = $this->getWorkedMinutesBetweenDates($start, $end);
        return $this->formatHoursAndMinutes($minutes);
    }

    /**
     * Get the number of working days in the current month.
     */
    public function getWorkingDaysInMonth(Carbon $date, ?Carbon $endDate = null): int
    {
        $workingDays = $this->getWorkingDays();

        $start = $date->copy()->startOfMonth();
        $end = $endDate ?? $date->copy()->endOfMonth();

        $period = CarbonPeriod::create($start, $end);

        return collect($period)->filter(fn ($day) => in_array($day->dayOfWeek, $workingDays))->count();
    }

    /**
     * Calculate percentage change between two values.
     */
    public function getPercentageChange($current, $previous): float
    {
        if ($previous == 0) return $current > 0 ? 100 : 0;
        return round((($current - $previous) / $previous) * 100, 2);
    }

    /**
     * Get worked hours for today.
     */
    public function getTodayWorkedHours(): float
    {
        $today = Carbon::today()->toDateString();

        $attendance = Attendance::where('employee_id', $this->employee->id)
            ->where('date', $today)
            ->first();

        if (!$attendance) {
            return 0; // No attendance today
        }

        $minutes = $this->calculateAttendanceMinutes($attendance, true);

        return $this->formatHoursAndMinutes($minutes);
    }

    /**
     * Get attendance for today.
     */
    public function getTodayAttendance()
    {
        $today = Carbon::today()->toDateString();

        $attendance = Attendance::where('employee_id', $this->employee->id)
            ->where('date', $today)
            ->first();

        if (!$attendance) {
            return 0; // No attendance today
        }


        return $attendance;
    }

    /**
     * Get today's progress percentage towards weekly target.
     */
    public function getTodayProgressPercentage(): float
    {
        $todayHours = $this->getTodayWorkedHours();
        $avgSoFar = $this->getWeekToDateAvg(Carbon::now(), true); // exclude today

        return $avgSoFar > 0 ? round(($todayHours / $avgSoFar) * 100, 2) : 0;
    }


    public function getWorkedHoursForDate(Carbon $date)
    {
        $minutes = $this->getWorkedMinutesBetweenDates($date->copy()->startOfDay(), $date->copy()->endOfDay(), true);
        return $this->formatHoursAndMinutes($minutes);
    }


    /**
     * Format trend data for percentage change.
     */
    private function formatTrend($value): array
    {
        $icon = $value > 0 ? 'ti-arrow-up' : ($value < 0 ? 'ti-arrow-down' : 'ti-minus');
        $color = $value > 0 ? 'bg-success' : ($value < 0 ? 'bg-danger' : 'bg-primary');
        $text = $value > 0 ? "{$value}%" : ($value < 0 ? "{$value}%" : "0%");

        return compact('icon', 'color', 'text');
    }

    /**
     * Get worked hours from start of week to the given day (inclusive/exclusive).
     */
    private function getWeekToDateHours(Carbon $date, $excludeToday = false): float
    {
        $startOfWeek = $date->copy()->startOfWeek();
        $endDate = $excludeToday ? $date->copy()->subDay() : $date;

        if ($endDate->lessThan($startOfWeek)) {
            return 0;
        }

        $minutes = $this->getWorkedMinutesBetweenDates($startOfWeek, $endDate);
        return $this->formatHoursAndMinutes($minutes);
    }

    /**
     * Get average worked hours for week to date.
     */
    private function getWeekToDateAvg(Carbon $date, $excludeToday = false): float
    {
        $startOfWeek = $date->copy()->startOfWeek();
        $endDate = $excludeToday ? $date->copy()->subDay() : $date;

        if ($endDate->lessThan($startOfWeek)) {
            return 0;
        }

        $days = $startOfWeek->diffInDaysFiltered(function (Carbon $day) {
            return in_array($day->dayOfWeek, $this->getWorkingDays());
        }, $endDate);

        if ($days === 0) return 0;

        $totalHours = $this->getWeekToDateHours($date, $excludeToday);
        return round($totalHours / $days, 2);
    }


    /**
     * Get detailed stats: today, week, month, and trends.
     */
    public function getStats(): array
    {
        $now = Carbon::now();
        $yesterday = $now->copy()->subDay();
        $lastWeek = $now->copy()->subWeek();
        $lastMonth = $now->copy()->subMonth();

        $shiftHours = $this->getShiftHours();
        $workingDays = $this->getWorkingDays();

        // Target hours
        $weeklyTargetHours = $shiftHours * count($workingDays);
        // Full month
        $monthlyTargetHours = $shiftHours * $this->getWorkingDaysInMonth($now);
        // Until today
        $upToToday = $this->getWorkingDaysInMonth($now, $now);

        // Today
        $today = $now->copy()->startOfDay();
        $todayHours = $this->getWorkedHoursForDate($today);

        // Current week: from Monday to today
        $currentWeekStart = $now->copy()->startOfWeek();
        $daysPassedThisWeek = $now->diffInDaysFiltered(function (Carbon $date) use ($workingDays) {
                return in_array($date->dayOfWeek, $workingDays);
            }, $currentWeekStart) + 1;

        $thisWeekSoFarStart = $now->copy()->startOfWeek();
        $thisWeekSoFarEnd = $now->copy()->endOfDay();
        $thisWeekSoFarMinutes = $this->getWorkedMinutesBetweenDates($thisWeekSoFarStart, $thisWeekSoFarEnd);
        $thisWeekSoFarMinutes = $this->formatHoursAndMinutes($thisWeekSoFarMinutes);
        $thisWeekSoFarAvgHours = round(($daysPassedThisWeek > 0 ? $thisWeekSoFarMinutes / $daysPassedThisWeek : 0), 2);

        // Last week: same number of working days
        $lastWeekStart = $now->copy()->subWeek()->startOfWeek();
        $lastWeekToDate = $lastWeekStart->copy()->addDays($daysPassedThisWeek - 1);
        $lastWeekSoFarMinutes = $this->getWorkedMinutesBetweenDates($lastWeekStart, $lastWeekToDate);
        $lastWeekSoFarMinutes = $this->formatHoursAndMinutes($lastWeekSoFarMinutes);
        $lastWeekSoFarAvgHours = round(($daysPassedThisWeek > 0 ? $lastWeekSoFarMinutes / $daysPassedThisWeek : 0), 2);

        // Full week
        $thisWeekHours = $this->getWorkedHoursForWeek($now);
        $lastWeekHours = $this->getWorkedHoursForWeek($lastWeek);

        // Current month: from 1st to today
        $monthStart = $now->copy()->startOfMonth();
        $daysPassedThisMonth = $now->diffInDaysFiltered(function (Carbon $date) use ($workingDays) {
                return in_array($date->dayOfWeek, $workingDays);
            }, $monthStart) + 1;

        $thisMonthSoFarMinutes = $this->getWorkedMinutesBetweenDates($monthStart, $now->copy()->endOfDay());
        $thisMonthSoFarAvg = round(($daysPassedThisMonth > 0 ? $thisMonthSoFarMinutes / 60 / $daysPassedThisMonth : 0), 2);

        $lastMonthStart = $lastMonth->copy()->startOfMonth();
        $lastMonthSameDays = $lastMonthStart->copy()->addDays($daysPassedThisMonth - 1);
        $lastMonthSoFarMinutes = $this->getWorkedMinutesBetweenDates($lastMonthStart, $lastMonthSameDays);
        $lastMonthSoFarAvg = round(($daysPassedThisMonth > 0 ? $lastMonthSoFarMinutes / 60 / $daysPassedThisMonth : 0), 2);

        $thisMonthHours = $this->getWorkedHoursForMonth($now);
        $lastMonthHours = $this->getWorkedHoursForMonth($lastMonth);

        // Calculate Overtime (this month & last month)
        $thisMonthHoursTillToday = $this->getWorkedHoursForMonth($now, $now);
        $thisMonthOvertime = max(0, $thisMonthHoursTillToday - $monthlyTargetHours);
        $lastMonthOvertime = max(0, $lastMonthHours - $monthlyTargetHours);
        $thisMonthWorkingDays = $this->getWorkingDaysInMonth($now, $now);

        // % change based on logic
        $todayChange = $this->getPercentageChange($todayHours, $thisWeekSoFarAvgHours);
        $weekChange = $this->getPercentageChange($thisWeekHours, $lastWeekSoFarAvgHours * $daysPassedThisWeek);
        $monthChange = $this->getPercentageChange($thisMonthHours, $lastMonthSoFarAvg * $daysPassedThisMonth);
        $overtimeChange = $this->getPercentageChange($thisMonthOvertime, $lastMonthOvertime);

        // Break time
        $attendance = $this->getTodayAttendance();

        $breakMinutes = $attendance ? $this->calculateBreakMinutesFromClockHistory($attendance): 0;


        return [
            'isClockIn' => $this->isClockIn,
            'isClockOut' => $this->isClockOut,

            'today' => [
                'clockIn' => $this->clockIn,
                'clockOut' => $this->clockOut,
                'worked_hours' => $todayHours,
                'target_hours' => $shiftHours,
                'progress_pct' => $this->getTodayProgressPercentage(),
                'change' => $this->formatTrend($todayChange),
            ],

            'week' => [
                'worked_hours' => $thisWeekHours,
                'target_hours' => $weeklyTargetHours,
                'change' => $this->formatTrend($weekChange),
            ],

            'last_week' => [
                'worked_hours' => $lastWeekHours,
                'target_hours' => $weeklyTargetHours,
            ],

            'month' => [
                'worked_hours' => $thisMonthHours,
                'target_hours' => $monthlyTargetHours,
                'change' => $this->formatTrend($monthChange),
            ],

            'last_month' => [
                'worked_hours' => $lastMonthHours,
                'target_hours' => $monthlyTargetHours,
            ],

            'overtime' => [
                'this_month' => $thisMonthOvertime,
                'this_month_working_days' => $thisMonthWorkingDays,
                'last_month' => $lastMonthOvertime,
                'change' => $this->formatTrend($overtimeChange),
            ],

        ];
    }


}
