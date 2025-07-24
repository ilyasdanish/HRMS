<?php

namespace App\Http\Services;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Shift;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Log;

class AttendanceStatisticsService
{
    protected Employee $employee;
    protected bool $isClockIn;
    protected bool $isClockOut;
    protected string $clockIn;
    protected string $clockOut;
    protected array $todayStats;

    protected Shift $shift;

    public array $emptyStatistics = [
        'worked_hours' => 0,
        'overtime' => 0,
        'late' => 0,
        'break' => 0,
        'productive' => 0,
        'hourly_segments' => [],
    ];

    public function __construct(Shift $shift)
    {

        $this->isClockIn = false;
        $this->isClockOut = false;
        $this->clockIn = '';
        $this->clockOut = '';
        $this->todayStats = [];
        $this->shift = $shift;

    }
    public function getStatistics($employee)
    {

        $this->employee = $employee;
        $this->shift = $this->employee->shift;
        $today = Carbon::today();

        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();

        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();



        return [
            'today' => $this->getTodayStats($today),
            'week'  => $this->getStatsByDates($startOfWeek, $endOfWeek, 'weekly'),
            'month' => $this->getStatsByDates($startOfMonth, $endOfMonth, 'monthly'),
        ];
    }
    private function calculateTodayFromHistory(Carbon $date, $clockInOut = false): array
    {

        $attendance = Attendance::where('employee_id', $this->employee->id)
            ->whereDate('date', $date)
            ->first();

        if (!$attendance || !$attendance->attendanceClockHistories) {
            return $this->emptyStatistics;
        }

        $clockEntries = $attendance->attendanceClockHistories()->orderBy('clock')->get();
        if ($clockEntries->isEmpty()) {
            return $this->emptyStatistics;
        }


        $totalWorkedMinutes = 0;
        $now = Carbon::now();


        $shift = $this->shift;
        $today = Carbon::today();

        if ($shift) {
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


        $shiftHours = $this->getShiftHours(); // ← Default to 8 if not set

        $totalWorkingHoursTillNow = $shiftStart->diffInMinutes($now, true);

        // Loop through clock entries and pair IN/OUT
        $count = $clockEntries->count();
        for ($i = 0; $i < $count; $i += 2) {
            $in = Carbon::parse($clockEntries[$i]->clock);
            if($clockInOut) {
                $this->isClockIn = true;
                $this->clockIn = $in;
                $this->isClockOut = false;
                $this->clockOut = '';
            }

            // Determine out time
            $out = null;
            if ($i + 1 < $count) {
                $out = Carbon::parse($clockEntries[$i + 1]->clock);
            } elseif ($shiftEnd && $shiftEnd->lt($now)) {
                $out = $shiftEnd; // forgot checkout → use shift end if shift passed
            } else {
                $out = $now; // still during shift → use now
            }

            if($clockInOut && isset($clockEntries[$i + 1]) && $clockEntries[$i + 1]->clock){
                $this->isClockOut = true;
                $this->clockOut = $out;
            }
            $totalWorkedMinutes += $in->diffInMinutes($out, true);
        }

        // Break time (between OUT and next IN)
//        for ($i = 1; $i < $count - 2; $i += 2) {
//            $out = Carbon::parse($clockEntries[$i]->clock);
//            $nextIn = Carbon::parse($clockEntries[$i + 1]->clock);
//            $breakMinutes += $out->diffInMinutes($nextIn, true);
//        }

        $totalOutsideAfterThreshold  = 0;

        for ($i = 1; $i < $count - 1; $i += 2) {
            $out = Carbon::parse($clockEntries[$i]->clock);
            $nextIn = isset($clockEntries[$i + 1]) ? Carbon::parse($clockEntries[$i + 1]->clock) : null;

            // If out happens before shiftStart, assume it belongs to the shift day
            if ($out->lessThan($shiftStart)) {
                $out->addDay(); // edge case: night shift entries
            }



            if ($nextIn && $out->lt($nextIn)) {
                $gap = $out->diffInMinutes($nextIn, true);
                //$location = optional(json_decode($clockEntries[$i]->extra_info, true))['location'] ?? null;

                if ($out->greaterThanOrEqualTo($threshold)) {
                    $totalOutsideAfterThreshold += $gap;
                }
            }
        }

        $breakMinutes = $totalOutsideAfterThreshold ? max($totalOutsideAfterThreshold, 60) : 0;

        // Late time (difference between shift start and first clock-in)
        $firstClockIn = Carbon::parse($clockEntries->first()->clock);
        $lateMinutes = 0;
        if ($firstClockIn->gt($shiftStart)) {
            $lateMinutes = $firstClockIn->diffInMinutes($shiftStart, true);
        }

        // ✅ Effective work time = worked - breaks
        $effectiveMinutes = max($totalWorkedMinutes - $breakMinutes, 0);
        $expectedMinutes = $shiftHours * 60;

        // ✅ Overtime = effective - expected (if > 0)
        $overTimeMinutes = 0;
        if (isset($this->employee->meta_fields['overtime_calculated'])) {
            $overTimeMinutes = max($effectiveMinutes - $expectedMinutes, 0);
        }

        $formattedStatistics = [
            'worked_hours_formatted' => $this->formatHoursAndMinutesWithHHMM($totalWorkingHoursTillNow),
            'overtime_formatted' => $this->formatHoursAndMinutesWithHHMM($overTimeMinutes),
            'late_formatted' => $this->formatHoursAndMinutesWithHHMM($lateMinutes),
            'break_formatted' => $this->formatHoursAndMinutesWithHHMM($breakMinutes),
            'productive_formatted' => $this->formatHoursAndMinutesWithHHMM($totalWorkedMinutes),
            'time' => $now->copy()->toTimeString(),
        ];

        $getHourlyWorkSegments = $this->getHourlyWorkSegments($date, $attendance);

        return array_merge([
            'worked_hours' => $this->formatHoursAndMinutes($totalWorkedMinutes),
            'overtime' => $this->formatHoursAndMinutes($overTimeMinutes),
            'late' => $this->formatHoursAndMinutes($lateMinutes),
            'break' => $this->formatHoursAndMinutes($breakMinutes ),
            'productive'  => $this->formatHoursAndMinutes($totalWorkedMinutes),
            'hourly_segments' => $getHourlyWorkSegments,
        ],$formattedStatistics);
    }

    public function getHourlyWorkSegments(Carbon $date, $attendance): array
    {
        $shift = $this->shift;
        $shiftStart = $shift ? Carbon::parse($shift->start_time) : Carbon::parse('09:00:00');
        $shiftEnd = $shift ? Carbon::parse($shift->end_time) : Carbon::parse('17:00:00');

        $shiftStart->setDateFrom($date);
        $shiftEnd->setDateFrom($date);

        $rangeStart = $shiftStart->copy()->subHours(2);
        $rangeEnd = Carbon::now()->copy()->addHours(2);

        $segments = [];
        $totalWorked = 0;
        $totalBreak = 0;
        $lateMinutes = 0;
        $lastOut = null;
        $overtimeMinutes = 0;
        $targetMinutes = 0;
        $rangeTargetMinutes = $rangeStart->diffInMinutes($rangeEnd, true);

        $clockEntries = $attendance->attendanceClockHistories()->orderBy('clock')->get();

        if ($clockEntries->isEmpty()) {
            // No clock-ins — fill whole range as empty
            $segments[] = [
                'start' => $rangeStart->toDateTimeString(),
                'end' => $rangeEnd->toDateTimeString(),
                'type' => 'empty',
                'color_class' => 'bg-transparent',
                'minutes' => $rangeStart->diffInMinutes($rangeEnd, true)
            ];
        } else {
            $firstClockIn = Carbon::parse($clockEntries->first()->clock);

            // ➤ Add empty segment before shift start
            if ($firstClockIn->gt($shiftStart)) {
                // Late exists → Empty = rangeStart to shiftStart
                $segments[] = [
                    'start' => $rangeStart->toDateTimeString(),
                    'end' => $shiftStart->toDateTimeString(),
                    'type' => 'empty',
                    'color_class' => 'bg-transparent',
                    'minutes' => $rangeStart->diffInMinutes($shiftStart, true)
                ];

                // Late segment
                $lateMinutes = $firstClockIn->diffInMinutes($shiftStart, true);
                $segments[] = [
                    'start' => $shiftStart->toDateTimeString(),
                    'end' => $firstClockIn->toDateTimeString(),
                    'type' => 'late',
                    'color_class' => 'bg-danger',
                    'minutes' => $lateMinutes
                ];
            } else {
                // On time → Empty = rangeStart to firstClockIn
                $segments[] = [
                    'start' => $rangeStart->toDateTimeString(),
                    'end' => $firstClockIn->toDateTimeString(),
                    'type' => 'empty',
                    'color_class' => 'bg-transparent',
                    'minutes' => $rangeStart->diffInMinutes($firstClockIn, true)
                ];
            }

            // Process segments as before
            for ($i = 0; $i < $clockEntries->count(); $i += 2) {
                $in = Carbon::parse($clockEntries[$i]->clock)->copy();
                $out = ($i + 1 < $clockEntries->count()) ? Carbon::parse($clockEntries[$i + 1]->clock) : Carbon::now();

                if ($in->gt($rangeEnd) || $out->lt($rangeStart)) continue;

                $in = $in->copy()->max($rangeStart);
                $out = $out->copy()->min($rangeEnd);

                if ($lastOut && $in->gt($lastOut)) {
                    $breakStart = $lastOut->copy();
                    $breakEnd = $in->copy();
                    $breakMinutes = $breakStart->diffInMinutes($breakEnd, true);
                    $segments[] = [
                        'start' => $breakStart->toDateTimeString(),
                        'end' => $breakEnd->toDateTimeString(),
                        'type' => 'break',
                        'color_class' => 'bg-warning',
                        'minutes' => $breakMinutes
                    ];
                    $totalBreak += $breakMinutes;
                }

                $workedMinutes = $in->diffInMinutes($out, true);
                $totalWorked += $workedMinutes;

                $type = 'worked';
                $color = 'bg-success';

                if ($out->lte($shiftStart) || $in->gte($shiftEnd)) {
                    $type = 'overtime';
                    $color = 'bg-info';
                } elseif ($in->lt($shiftStart) || $out->gt($shiftEnd)) {
                    $type = 'mixed';
                    $color = 'bg-success';
                }

                $segments[] = [
                    'start' => $in->toDateTimeString(),
                    'end' => $out->toDateTimeString(),
                    'type' => $type,
                    'color_class' => $color,
                    'minutes' => $workedMinutes
                ];

                $lastOut = $out;
            }


            $targetMinutes = $shiftEnd->diffInMinutes($shiftStart, true);
            $effectiveMinutes = max($totalWorked - $totalBreak, 0);
            $overtimeMinutes = max($effectiveMinutes - $targetMinutes, 0);

            // ➤ Add empty segment at the end if no overtime
            //if ($lastOut) {
                $expectedEnd = Carbon::now();
                if ($expectedEnd->lt($rangeEnd)) {
                    $segments[] = [
                        'start' => $expectedEnd->toDateTimeString(),
                        'end' => $rangeEnd->toDateTimeString(),
                        'type' => 'empty',
                        'color_class' => 'bg-transparent',
                        'minutes' => $expectedEnd->diffInMinutes($rangeEnd, true)
                    ];
                }
            //}
        }

        $hoursArray = [];
        $current = $rangeStart->copy();

        // Loop through each hour and add it to the array
        while ($current->lte($rangeEnd)) {
            $hoursArray[] = $current->format('H:i'); // Format as 'H:i' (e.g., '06:00')
            $current->addHour(); // Increment the time by one hour
        }

        return [
            'segments' => $segments,
            'summary' => [
                'worked' => round($totalWorked / 60, 2),
                'break' => round($totalBreak / 60, 2),
                'late' => round($lateMinutes / 60, 2),
                'overtime' => round($overtimeMinutes / 60, 2),
                'target' => round($targetMinutes / 60, 2),
                'rangeTargetMinutes' => round($rangeTargetMinutes / 60, 2),
                'range' => $hoursArray,
            ]
        ];
    }




    private function calculateTargetHours($startDate, $endDate)
    {
        $workingDays = $this->getWorkingDays();
        $shiftHours = $this->getShiftHours();

        $daysInRange = $this->countEmployeeWorkingDaysInRange($workingDays, $startDate, $endDate);
        return $daysInRange * $shiftHours;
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
        $shift = $this->shift;
        if ($shift) {
            $start = Carbon::createFromFormat('H:i:s', $shift->start_time);
            $end = Carbon::createFromFormat('H:i:s', $shift->end_time);
            return $start->diffInHours($end);
        }
        return 8; // Default 8 hours shift
    }

    private function countEmployeeWorkingDaysInRange(array $workingDays, Carbon $startDate, Carbon $endDate): int
    {
        $period = CarbonPeriod::create($startDate, $endDate);

        return collect($period)->filter(function (Carbon $day) use ($workingDays) {
            return in_array($day->dayOfWeek, $workingDays);
        })->count();
    }

    private function getLastNAttendances(int $n, Carbon $today)
    {
        return Attendance::where('employee_id', $this->employee->id)
            ->whereDate('date', '<', $today)
            ->orderByDesc('date')
            ->take($n)
            ->get(['total_hours', 'over_time', 'late_time', 'break_time', 'productive_time']);
    }


    public function formatHoursAndMinutes($minutes)
    {
        $hours = floor($minutes / 60);
        $remainingMinutes = $minutes % 60;
        return (float) sprintf('%d.%02d', $hours, $remainingMinutes);
    }

    private function formatHoursAndMinutesWithHHMM($minutes): string
    {
        $hours = floor($minutes / 60);
        $remainingMinutes = $minutes % 60;

        $parts = [];
        if ($hours > 0) {
            $parts[] = $hours . ' h';
        }
        if ($remainingMinutes > 0) {
            $parts[] = $remainingMinutes . ' mins';
        }

        return implode(' ', $parts);
    }
    private function getTodayStats(Carbon $date): array
    {
        $todayStats = $this->calculateTodayFromHistory($date, true);
        $this->todayStats = $todayStats;
        $targetHours = $this->calculateTargetHours($date, $date);

        $last3 = $this->getLastNAttendances(1, $date);
        $trend = $this->generateTrendFromAverages($todayStats, $last3);

        $todayStats['isClockIn'] = $this->isClockIn;
        $todayStats['isClockOut'] = $this->isClockOut;
        $todayStats['clockIn'] = $this->clockIn;
        $todayStats['clockOut'] = $this->clockOut;

        // Progress bar
        $workedMinutes = (int) floor($todayStats['worked_hours'] * 60);
        $targetMinutes = (int) floor($targetHours * 60);

        $progressPercent = ($targetMinutes > 0) ? min(100, ($workedMinutes / $targetMinutes) * 100) : 0;

        // Calculate rotations for each half of the progress circle
        $leftRotation = 0;

        if ($progressPercent <= 50) {
            $rightRotation = ($progressPercent / 50) * 180;
        } else {
            $rightRotation = 180;
            $leftRotation = (($progressPercent - 50) / 50) * 180;
        }
        return array_merge($todayStats, [
            'target_hours' => $targetHours,
            'progress_percent' => round($progressPercent, 2),
            'progress_rotation' => [
                'left' => round($leftRotation, 2),
                'right' => round($rightRotation, 2),
            ],
            'trendChange' => $trend
        ]);
    }
    private function getStatsByDates(Carbon $start, Carbon $end, $by = 'weekly'): array
    {

        $rangeStats = $this->getRangeStats($start, $end->copy()->subDay(), true);
        // Manually add today's stats from clock history
        $todayStats = $this->todayStats;
        $rangeStats = $this->sumStatArrays($rangeStats, $todayStats);
        $targetHours = $this->calculateTargetHours($start, $end);

        return array_merge($rangeStats, [
            'target_hours' => $targetHours,
            'trendChange' => $by == 'weekly' ? $this->getWeeklyTrend() : $this->getMonthlyTrend(),
        ]);
    }

    private function getRangeStats(Carbon $start, Carbon $end, $excludeToday = false): array
    {
        $query = Attendance::where('employee_id', $this->employee->id)
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()]);

        if ($excludeToday) {
            $query->whereDate('date', '!=', Carbon::today()->toDateString());
        }

        $attendances = $query->get(['total_hours', 'over_time', 'late_time', 'break_time', 'productive_time']);

        // Convert each time to minutes and sum
        $totalWorked = $this->sumAsMinutes($attendances->pluck('total_hours'));
        $totalOvertime = $this->sumAsMinutes($attendances->pluck('over_time'));
        $totalLate = $this->sumAsMinutes($attendances->pluck('late_time'));
        $totalBreak = $this->sumAsMinutes($attendances->pluck('break_time'));
        $totalProductive = $this->sumAsMinutes($attendances->pluck('productive_time'));

        return [
            'worked_hours' => $this->formatHoursAndMinutes($totalWorked),
            'overtime' => $this->formatHoursAndMinutes($totalOvertime),
            'late' => $this->formatHoursAndMinutes($totalLate),
            'break' => $this->formatHoursAndMinutes($totalBreak),
            'productive' => $this->formatHoursAndMinutes($totalProductive),
        ];
    }


    private function sumAsMinutes($values): int
    {
        return (int) $values->reduce(function ($carry, $decimal) {
            $hours = floor($decimal);
            $minutesDecimal = ($decimal - $hours) * 100;
            return $carry + ($hours * 60) + $minutesDecimal;
        }, 0);
    }


    private function generateTrendFromAverages(array $currentStats, $previousAttendances)
    {
        if ($previousAttendances->count() === 0) return null;

        $avg = [
            'worked_hours' => round($previousAttendances->avg('total_hours'), 2),
            'overtime'     => round($previousAttendances->avg('over_time'), 2),
            'late'         => round($previousAttendances->avg('late_time'), 2),
            'break'        => round($previousAttendances->avg('break_time'), 2),
            'productive'   => round($previousAttendances->avg('productive_time'), 2),
        ];

        return [
            'worked_hours' => $this->formatPercentageTrend($currentStats['worked_hours'], $avg['worked_hours']),
            'overtime'     => $this->formatPercentageTrend($currentStats['overtime'], $avg['overtime']),
            'late'         => $this->formatPercentageTrend($currentStats['late'], $avg['late']),
            'break'        => $this->formatPercentageTrend($currentStats['break'], $avg['break']),
            'productive'   => $this->formatPercentageTrend($currentStats['productive'], $avg['productive']),
        ];
    }

    private function getWeeklyTrend(): array
    {
        // This week
        $today = Carbon::now();
        $startOfWeek = Carbon::now()->startOfWeek();

        // Previous week and month for trend comparison
        $lastWeekStart = Carbon::now()->subWeek()->startOfWeek();
        $lastWeekEnd = Carbon::now()->subWeek()->endOfWeek();
        // Get weekly stats excluding today
        $yesterday = Carbon::now()->subDay();
        $thisWeekStats = $this->getRangeStats($startOfWeek, $yesterday);

        // Manually add today's stats from clock history
        $todayStats = $this->calculateTodayFromHistory($today);

        $thisWeekStats = $this->sumStatArrays($thisWeekStats, $todayStats);

        // Weekly target hours (including today)
        $thisWeekTarget = $this->calculateTargetHours($startOfWeek, $today);
        // Last week
        $lastWeekStats = $this->getRangeStats($lastWeekStart, $lastWeekEnd);
        $lastWeekTarget = $this->calculateTargetHours($lastWeekStart, $lastWeekEnd);

        return [
            'worked_hours' => $this->formatPercentageTrend(
                $this->calculateUtilizationPercent($thisWeekStats['worked_hours'], $thisWeekTarget),
                $this->calculateUtilizationPercent($lastWeekStats['worked_hours'], $lastWeekTarget)
            ),
            'this_week_worked_hours' => [$thisWeekStats['worked_hours'], $thisWeekTarget],
            'last_week_worked_hours' => [$lastWeekStats['worked_hours'], $lastWeekTarget],
            'productive' => $this->formatPercentageTrend(
                $this->calculateUtilizationPercent($thisWeekStats['productive'], $thisWeekTarget),
                $this->calculateUtilizationPercent($lastWeekStats['productive'], $lastWeekTarget)
            ),
        ];
    }

    private function getMonthlyTrend(): array
    {
        $today = Carbon::today();

        $startOfMonth = $today->copy()->startOfMonth();
        $yesterday = $today->copy()->subDay();

        $lastMonthStart = $today->copy()->subMonth()->startOfMonth();
        $lastMonthEnd = $today->copy()->subMonth()->endOfMonth();

        // Get this month stats up to yesterday
        $thisMonthStats = $this->getRangeStats($startOfMonth, $yesterday);
        // Add today’s live data
        $todayStats = $this->calculateTodayFromHistory($today);
        $thisMonthStats = $this->sumStatArrays($thisMonthStats, $todayStats);

        // Target hours up to today
        $thisMonthTarget = $this->calculateTargetHours($startOfMonth, $today);

        // Last month stats
        $lastMonthStats = $this->getRangeStats($lastMonthStart, $lastMonthEnd);
        $lastMonthTarget = $this->calculateTargetHours($lastMonthStart, $lastMonthEnd);


        return [
            'worked_hours' => $this->formatPercentageTrend(
                $this->calculateUtilizationPercent($thisMonthStats['worked_hours'], $thisMonthTarget),
                $this->calculateUtilizationPercent($lastMonthStats['worked_hours'], $lastMonthTarget)
            ),
            'overtime' => $this->formatPercentageTrend(
                $this->calculateUtilizationPercent($thisMonthStats['overtime'], $thisMonthTarget),
                $this->calculateUtilizationPercent($lastMonthStats['overtime'], $lastMonthTarget)
            ),
            'this_month_working_days' => $this->getWorkingDaysInMonth($startOfMonth, $today),
            'this_month_worked_hours' => [$thisMonthStats['worked_hours'], $thisMonthTarget],
            'last_month_worked_hours' => [$lastMonthStats['worked_hours'], $lastMonthTarget],
        ];
    }


    private function sumStatArrays(array $a, array $b): array
    {
        return [
            'worked_hours' => $this->sumTimeFields($a['worked_hours'], $b['worked_hours']),
            'overtime'     => $this->sumTimeFields($a['overtime'], $b['overtime']),
            'late'         => $this->sumTimeFields($a['late'], $b['late']),
            'break'        => $this->sumTimeFields($a['break'], $b['break']),
            'productive'   => $this->sumTimeFields($a['productive'], $b['productive']),
        ];
    }

    private function sumTimeFields($decimalA, $decimalB)
    {
        // Convert both to total minutes first
        $minutesA = $this->decimalToMinutes($decimalA);
        $minutesB = $this->decimalToMinutes($decimalB);

        $totalMinutes = $minutesA + $minutesB;

        // Return properly formatted back to HH.MM
        return $this->minutesToDecimal($totalMinutes);
    }

    private function decimalToMinutes($decimal): int
    {
        $hours = floor($decimal);
        $minutesDecimal = round(($decimal - $hours) * 100); // Treat ".53" as 53 minutes
        return ($hours * 60) + $minutesDecimal;
    }

    private function minutesToDecimal($minutes): float
    {
        $hours = floor($minutes / 60);
        $remainingMinutes = $minutes % 60;
        return (float) number_format($hours + ($remainingMinutes / 100), 2);
    }


    private function totalMinutes($hoursA, $hoursB)
    {
        $minutesA = (int) floor($hoursA * 60);
        $minutesB = (int) floor($hoursB * 60);
        $totalMinutes = $minutesA + $minutesB;

        return $this->formatHoursAndMinutes($totalMinutes); // Properly formatted to decimal hours
    }


    private function calculateUtilizationPercent(float $worked, float $target): float
    {
        if ($target == 0) return 0;
        return round(($worked / $target) * 100, 2);
    }

    private function formatPercentageTrend($currentPercent, $previousPercent): array
    {
        if ($previousPercent == 0) {
            if ($currentPercent == 0) {
                // No change
                $diff = 0;
            } else {
                // From 0 to something → infinite increase
                $diff = 100; // or some fixed representation of "new growth"
            }
        } elseif ($currentPercent == 0) {
            // From something to 0 → 100% drop
            $diff = -100;
        } else {
            // Normal case
            $diff = (($currentPercent - $previousPercent));
        }
        $roundedDiff = $this->customPercentRound($diff);

        $icon = $diff > 0 ? 'ti-arrow-up' : ($diff < 0 ? 'ti-arrow-down' : 'ti-equal');
        $direction = $diff > 0 ? 'up' : ($diff < 0 ? 'down' : 'neutral');
        $color = $diff > 0 ? 'bg-success' : ($diff < 0 ? 'bg-danger' : 'bg-primary');

        return [
            'percent' => abs($roundedDiff) . '%',
            'icon' => $icon,
            'direction' => $direction,
            'current' => $currentPercent,
            'previous' => $previousPercent,
            'color' => $color,
        ];
    }

    private function customPercentRound($value): int
    {
        $absValue = abs($value);
        $floor = floor($absValue);
        $decimal = $absValue - $floor;

        if ($decimal <= 0.5) {
            $rounded = $floor;  // e.g. 1.4 → 1
        } else {
            $rounded = $floor + 1;  // e.g. 1.6 → 2
        }

        return ($value < 0) ? -$rounded : $rounded;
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
}
