<?php

namespace App\Console\Commands;

use App\Models\Employee;
use App\Models\LeaveBalance;
use App\Models\LeaveTypes;
use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class ResetLeaveBalances extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'leave:reset-leave-balances';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reset leave balances annually, monthly, or based on tenure from join_date with carryover handling';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $employees = Employee::with(['shift', 'leaves', 'LeaveBalance'])->get();
        $today = now();
        //$today = Carbon::parse('2025-04-03');


        foreach ($employees as $employee) {
           // Log::info("------------ " .  $employee->full_name . " ------------------");
            $meta_fields = $employee->meta_fields;
            $joinDate = Carbon::parse($meta_fields['joining_date']);
            $leaveBalances = $employee->LeaveBalance;

            foreach ($leaveBalances as $leaveBalance) {
                $leaveType = LeaveTypes::find($leaveBalance->leave_type_id);

                if (!$leaveType) continue;

                $usedBalance = $leaveBalance->used ?? 0;
                $unusedBalance = max(0, $leaveBalance->balance - $leaveBalance->used); // Calculate unused leave
                // **Yearly Renewal (from Join Date)**
                if ($leaveType->renewal_period === 'yearly') {
                    if(!$leaveType->carryover_allowed){
                        $yearsSinceJoin = $joinDate->diffInYears($today);
                        $renewalDate = $joinDate->copy()->addYears($yearsSinceJoin);
                        if ($today->isSameDay($renewalDate)) {
                            $leaveBalance->balance = $leaveType->allocation ?? 0;
                            $leaveBalance->used = 0;
                        }
                    }else {
                        $monthsWorked = $joinDate->diffInMonths($today); // Get total months worked
                        $monthsEarned = max(0, $monthsWorked); // Ensure at least 0

                        if(!empty($leaveType->allocation)) {
                            $monthlyAccrual = $leaveType->allocation / 12;
                            $earnedLeave = $monthsEarned * $monthlyAccrual;

                            // Handle rounding logic for the earned leave
                            $decimalPart = $earnedLeave - floor($earnedLeave);

                            if ($decimalPart < 0.5) {
                                $earnedLeave = floor($earnedLeave);  // Round down
                            } elseif ($decimalPart >= 0.5 && $decimalPart < 0.9) {
                                $earnedLeave = floor($earnedLeave) + 0.5;  // Round to .5
                            } else {
                                $earnedLeave = ceil($earnedLeave);  // Round up
                            }
                        }else{
                            $earnedLeave = $usedBalance = 0;
                        }
                        // Update leave balance Total Days  - Already Used
                        $leaveBalance->balance = min($earnedLeave - $usedBalance, 60);
                    }
                }

                // **Monthly Renewal (from Join Date)**
                elseif ($leaveType->renewal_period === 'monthly') {
                    $monthsSinceJoin = $joinDate->diffInMonths($today);
                    $renewalDate = $joinDate->copy()->addMonths($monthsSinceJoin);

                    if ($today->isSameDay($renewalDate)) {
                        $carryover = $leaveType->carryover_allowed ? min($unusedBalance, $leaveType->max_carryover ?? 0) : 0;

                        $leaveBalance->balance = ($leaveType->allocation ?? 0) + $carryover; // Allocation in days
                    }
                }

                // **Tenure-Based Leave (Only Once in Career)**
                elseif ($leaveType->renewal_period === 'tenure') {
                    $tenureMonths = $joinDate->diffInMonths($today); // Total months since join date
                    $requiredMonths = $leaveType->allocation * 12; // Convert allocation (years) to months

                    if ($tenureMonths >= $requiredMonths && !$leaveBalance->tenure_granted) {
                        $leaveBalance->balance = $leaveType->allocation ?? 0; // Grant once
                        $leaveBalance->tenure_granted = true; // Mark as granted so it doesn't reset again
                    }
                }

                // Save updated leave balance
                $leaveBalance->last_updated = now();
                $leaveBalance->save();
            }
        }

        $this->info('Leave balances updated.');
    }
}
