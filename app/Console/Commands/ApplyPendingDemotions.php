<?php
namespace App\Console\Commands;

use App\Http\Services\EmployeeServices;
use Illuminate\Console\Command;
use App\Models\Demotions;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ApplyPendingDemotions extends Command
{
    protected $signature = 'demotions:apply';
    protected $description = 'Apply approved demotions where the demotion_date is today or earlier';

    protected EmployeeServices $employeeServices;

    public function __construct(EmployeeServices $employeeServices)
    {
        parent::__construct();
        $this->employeeServices = $employeeServices;
    }

    public function handle()
    {
        $today = Carbon::today();

        $demotions = Demotions::where('status', 1)
            ->where('demotion_date', '<=', $today)
            ->whereNull('applied_at') // Optional: avoid double application
            ->get();

        foreach ($demotions as $demotion) {
            DB::beginTransaction();
            try {
                $employee = Employee::findOrFail($demotion->employee_id);

                $meta = [];

                if ($demotion->to_department_id  && $demotion->to_department_id !== $employee->department_id) {
                    $meta['department_id'] = $demotion->to_department_id;
                }

                if ($demotion->to_position_id  && $demotion->to_department_id !== $employee->department_id) {
                    $meta['position_id'] = $demotion->to_position_id;
                }

                if (!empty($demotion->salary_decrement) && !$demotion->applied_at) {
                    $gross = $employee->meta_fields['gross_salary'] - $demotion->salary_decrement;
                    $lastDemotedSalary = $employee->meta_fields['last_demoted_gross_salary'] ?? 0;
                    if($gross != $lastDemotedSalary) {
                        $meta['gross_salary'] = $gross;
                        $meta['basic_salary'] = round($gross * 0.6);
                        $meta['housing_allowance'] = round($gross * 0.3);
                        $meta['other_allowance'] = round($gross * 0.1);
                        $meta['last_demoted_gross_salary'] = $gross;
                    }
                }

                if(!empty($meta))
                    $this->employeeServices->saveEmployeeMeta($employee, $meta);

                // Mark demotion as applied
                $demotion->applied_at = now();
                $demotion->save();

                DB::commit();
                $this->info("Demotion applied for employee #{$employee->id}");
            } catch (\Throwable $e) {
                DB::rollBack();
                \Log::error("Failed to apply demotion for employee #{$demotion->employee_id}: " . $e->getMessage());
                $this->error("Failed to apply demotion for employee #{$demotion->employee_id}");
            }
        }

        return 0;
    }
}
