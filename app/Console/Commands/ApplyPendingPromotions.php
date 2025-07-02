<?php
namespace App\Console\Commands;

use App\Http\Services\EmployeeServices;
use Illuminate\Console\Command;
use App\Models\Promotions;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ApplyPendingPromotions extends Command
{
    protected $signature = 'promotions:apply';
    protected $description = 'Apply approved promotions where the promotion_date is today or earlier';

    protected EmployeeServices $employeeServices;

    public function __construct(EmployeeServices $employeeServices)
    {
        parent::__construct();
        $this->employeeServices = $employeeServices;
    }

    public function handle()
    {
        $today = Carbon::today();

        $promotions = Promotions::where('status', 1)
            ->where('promotion_date', '<=', $today)
            ->whereNull('applied_at') // Optional: avoid double application
            ->get();

        foreach ($promotions as $promotion) {
            DB::beginTransaction();
            try {
                $employee = Employee::findOrFail($promotion->employee_id);

                $meta = [];

                if (!empty($promotion->to_department_id) && $promotion->to_department_id !== $employee->department_id) {
                    $meta['department_id'] = $promotion->to_department_id;
                }

                if (!empty($promotion->to_position_id) && $promotion->to_position_id !== $employee->position_id) {
                    $meta['position_id'] = $promotion->to_position_id;
                }

                if (!empty($promotion->salary_increment) && empty($promotion->applied_at)) {
                    $gross = $employee->meta_fields['gross_salary'] + $promotion->salary_increment;
                    $lastPromotedSalary = $employee->meta_fields['last_promoted_gross_salary'] ?? 0;
                    if($gross != $lastPromotedSalary) {
                        $meta['gross_salary'] = $gross;
                        $meta['basic_salary'] = round($gross * 0.6);
                        $meta['housing_allowance'] = round($gross * 0.3);
                        $meta['other_allowance'] = round($gross * 0.1);
                        $meta['last_promoted_gross_salary'] = $gross;
                    }
                }

                if(!empty($meta))
                    $this->employeeServices->saveEmployeeMeta($employee, $meta);

                // Mark promotion as applied
                $promotion->applied_at = now();
                $promotion->save();

                DB::commit();
                $this->info("Promotion applied for employee #{$employee->id}");
            } catch (\Throwable $e) {
                DB::rollBack();
                \Log::error("Failed to apply promotion for employee #{$promotion->employee_id}: " . $e->getMessage());
                $this->error("Failed to apply promotion for employee #{$promotion->employee_id}");
            }
        }

        return 0;
    }
}
