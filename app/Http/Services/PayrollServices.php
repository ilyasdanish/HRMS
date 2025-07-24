<?php

namespace App\Http\Services;

use App\Models\AdvanceSalary;
use App\Models\Employee;
use App\Models\Expenses;
use App\Models\PayrollMeta;
use App\Models\Leave;
use App\Models\LeaveTypes;
use App\Models\Payroll;
use App\Models\PayrollItems;
use App\Models\PayslipMeta;
use App\Models\Payslips;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PayrollServices
{
    protected EmployeeServices $employeeServices;
    protected Payroll $payroll;
    protected Payslips $payslips;
    protected PayslipMeta $payslipMeta;

    protected array $expenseStatuses = [
        '0' => ['warning', 'Pending'],
        '1' => ['success', 'Approved'],
        '2' => ['danger', 'Rejected'],
        '3' => ['secondary', 'Canceled'],
        '4' => ['primary', 'Paid']
    ];


    public function __construct(
        EmployeeServices $employeeServices,
        Payslips $payslips,
        PayslipMeta $payslipMeta
    ) {
        $this->employeeServices = $employeeServices;
        $this->payslips = $payslips;
        $this->payslipMeta = $payslipMeta;
    }

    public function calculateSalaries(Payroll $payroll): void
    {
        $this->payroll = $payroll;
        $payrollMeta = $this->generatePayslip();

        foreach ($payrollMeta as $key => $value) {
            if ($value !== null) {
                PayrollMeta::updateOrCreate([
                    'pay_id' => $this->payroll->id,
                    'meta_key' => $key
                ], [
                    'meta_value' => $value
                ]);
            }
        }
    }

    public function generatePayslip(): array
    {
        $currentRegion = $this->payroll->region_id ?? $this->employeeServices->getCurrentUserRegionId();
        $employees = $this->employeeServices->getEmployeesByRegionQuery($currentRegion)
            ->whereNotIn('status', [0])
            ->get();

        $totalGross = collect();
        $totalNet = collect();
        $totalAdd = collect();
        $totalDeduct = collect();
        $totalItemIds = collect();
        $totalAdvanceSalaryIds = collect();

        // Expenses
        $totalExpenseIds = collect();

        foreach ($employees as $employee) {
            $fields = $employee->meta_fields;
            $bank = $employee->bank;
            $salary = $this->calculateEmployeeSalary($fields);
            $totalGross->push($salary);

            $unpaid = $this->unPaidLeave($employee, $salary);
            $items = $this->payrollItems($employee);
            $advanceSalary = $this->advanceSalary($employee);

            // Expenses
            $expenses = $this->expenses($employee);



            $totalEmployeeDeductions = $items['deductions'] + $unpaid['totalUnpaidLeavesAmount'] + $advanceSalary['advance_salary'];

            $net = $salary + $items['additions'] + $expenses['expenses'] - $totalEmployeeDeductions;
            $totalNet->push($net);
            $totalAdd->push($items['additions']);
            $totalItemIds->push($items['item_ids']);
            $totalAdvanceSalaryIds->push($advanceSalary['advance_salary_ids']);

            // Expenses
            $totalExpenseIds->push($expenses['expense_ids']);
            $totalAdd->push($expenses['expenses']);

            $totalDeduct->push($totalEmployeeDeductions);

            $meta = array_filter([
                'employment_id' => $employee->employment_id ?? '',
                'employee_name' => $employee->full_name,
                'labour_card_no' => $fields['labour_card_no'] ?? '',
                'employee_bank' => $bank?->name ?? '',
                'iban_num' => $fields['iban_num'] ?? '',
                'account_number' => $fields['account_number'] ?? '',
                'gross_salary' => $salary,
                'basic_salary' => $fields['basic_salary'] ?? 0,
                'housing_allowance' => $fields['housing_allowance'] ?? 0,
                'transport_allowance' => $fields['transport_allowance'] ?? 0,
                'other_allowance' => $fields['other_allowance'] ?? 0,
                'leave_half_day_deductions' => $unpaid['half_pay'] ? '-' . $unpaid['half_pay'] : null,
                'leave_full_day_deductions' => $unpaid['no_pay'] ? '-' . $unpaid['no_pay'] : null,
                'total_items_additions' => $items['additions'] ? '+' . $items['additions'] : null,
                'total_items_deductions' => $items['deductions'] ? '-' . $items['deductions'] : null,
                'total_deductions' => $totalEmployeeDeductions ? '-' . $totalEmployeeDeductions : null,
                'item_ids' => $items['item_ids'] ?? null,
                'advance_salary_ids' => $advanceSalary['advance_salary_ids'] ?? null,
                'advance_salary' => $advanceSalary['advance_salary'] ?? null,
                'expense_ids' => $expenses['expense_ids'] ?? null,
                'expense' => $expenses['expenses'] ?? null,
                'net_salary' => $net
            ]);

            $payslip = $this->payslips->firstOrCreate([
                'employee_id' => $employee->id,
                'pay_id' => $this->payroll->id
            ], [
                'status' => $this->payroll->status
            ]);

            $this->savePayslipMeta($payslip->id, $meta);
        }

        return [
            'gross_salary' => $totalGross->sum(),
            'addition_salary' => $totalAdd->sum(),
            'deduction_salary' => $totalDeduct->sum(),
            'net_salary' => $totalNet->sum(),
            'item_ids' => json_encode($totalItemIds),
            'advance_salary_ids' => json_encode($totalAdvanceSalaryIds),
            'expense_ids' => json_encode($totalExpenseIds)
        ];
    }

    private function calculateEmployeeSalary(array $fields): float
    {
        return min(
            $fields['gross_salary'] ?? 0,
            ($fields['basic_salary'] ?? 0)
            + ($fields['housing_allowance'] ?? 0)
            + ($fields['transport_allowance'] ?? 0)
            + ($fields['other_allowance'] ?? 0)
        );
    }

    private function savePayslipMeta(int $payslipId, array $meta): void
    {
        foreach ($meta as $key => $value) {
            if ($value !== null) {
                $value = is_array($value) ? json_encode($value) : $value;
                $this->payslipMeta->updateOrCreate(
                    ['payslip_id' => $payslipId, 'meta_key' => $key],
                    ['meta_value' => $value]
                );
            }
        }
    }

    public function unPaidLeave(Employee $employee, $salary): array
    {
        $startOfTheMonth = Carbon::parse($this->payroll->name)->startOfMonth();
        $endOfTheMonth = Carbon::parse($this->payroll->name)->endOfMonth();

        // Only get approved unpaid leaves within the payroll month
        $unpaidLeaveTypeId = $this->getUnpaidLeaveTypeId();

        if (!$unpaidLeaveTypeId) {
            return [
                'half_pay' => 0,
                'no_pay' => 0,
                'totalUnpaidLeavesAmount' => 0
            ];
        }

        $items = Leave::where('employee_id', $employee->id)
            ->where('leave_type_id', $unpaidLeaveTypeId)
            ->where('status', 'approved')
            ->where(function ($q) use ($startOfTheMonth, $endOfTheMonth) {
                $q->whereBetween('start_date', [$startOfTheMonth, $endOfTheMonth])
                    ->orWhereBetween('end_date', [$startOfTheMonth, $endOfTheMonth]);
            })
            ->get();

        $totalHalfDays = $items->where('duration', 'half_day')->count();
        $totalFullDays = $items->where('duration', 'full_day')->count();

        $salaryPerDay = round($salary / 30, 2);

        $halfPay = round($salaryPerDay * ($totalHalfDays / 2), 2);
        $fullPay = round($salaryPerDay * $totalFullDays, 2);

        $totalUnpaidLeavesAmount = $halfPay + $fullPay;

        return [
            'half_pay' => $halfPay,
            'no_pay' => $fullPay,
            'totalUnpaidLeavesAmount' => $totalUnpaidLeavesAmount
        ];
    }

    public function getUnpaidLeaveTypeId(): mixed
    {
        return Cache::remember('unpaid_leave_type_id', now()->addDay(), function () {
            return LeaveTypes::where(function ($query) {
                $query->where('short_name', 'UL')
                    ->orWhereRaw('LOWER(name) = ?', ['unpaid leave'])
                    ->orWhere('name', 'LIKE', '%unpaid%');
            })->value('id');
        });
    }

    public function advanceSalary(Employee $employee): array
    {
        $advanceSalaries = AdvanceSalary::where('employee_id', $employee->id)
            ->where('month', $this->payroll->name)
            ->where('status', 'approved')
            ->get();

        $deductions = $advanceSalaries->pluck('amount')->sum();
        $itemIds = $advanceSalaries->pluck('id')->toArray();

        return [
            'advance_salary' => $deductions,
            'advance_salary_ids' => $itemIds
        ];
    }

    public function expenses(Employee $employee): array
    {
        $startOfMonth = Carbon::parse($this->payroll->name)->startOfMonth(); // e.g. 2025-06-01
        $endOfMonth = Carbon::parse($this->payroll->name)->endOfMonth();     // e.g. 2025-06-30

        $expenses = Expenses::where('employee_id', $employee->id)
            ->whereBetween('date', [$startOfMonth, $endOfMonth])
            ->where('status', 1)
            ->get();

        $totalAmount = $expenses->pluck('amount')->sum();
        $itemIds = $expenses->pluck('id')->toArray();

        return [
            'expenses' => $totalAmount,
            'expense_ids' => $itemIds
        ];
    }


    public function payrollItems(Employee $employee): array
    {
        $items = PayrollItems::where('employee_id', $employee->id)
            ->where('month', $this->payroll->name)
            ->where('status', 'Pending')
            ->get();

        $deductions = $items->where('type', 'Deduction')->pluck('amount')->sum();
        $additions = $items->where('type', '!=', 'Deduction')->pluck('amount')->sum();
        $itemIds = $items->pluck('id')->toArray();

        return [
            'deductions' => $deductions,
            'additions' => $additions,
            'item_ids' => $itemIds
        ];
    }

    /**
     * @param PayrollItems $item
     * @return void
     */
    public function changePayrollItemStatusById(PayrollItems $item): void
    {
        if ($item->type === 'Deduction') {
            $item->pay_id = $this->payroll->id;
            $item->status = 'Collected';
        } else {
            $item->status = 'Paid';
        }

        $item->save();
    }

    /**
     * @param AdvanceSalary $advanceSalary
     * @return void
     */
    public function changeAdvanceSalaryStatusById(AdvanceSalary $advanceSalary): void
    {
        $advanceSalary->pay_id = $this->payroll->id;
        $advanceSalary->status = 'collected';
        $advanceSalary->save();
    }

    /**
     * @param Expenses $expenses
     * @return void
     */
    public function changeExpenseStatusById(Expenses $expenses): void
    {
        $expenses->pay_id = $this->payroll->id;
        $expenses->status = 4;
        $expenses->save();
    }



    /**
     * @param PayrollItems $item
     * @return void
     */
    public function reversePayrollItemStatusById(PayrollItems $item): void
    {
        $item->pay_id = null;
        $item->status = 'Pending';
        $item->save();
    }

    /**
     * @param AdvanceSalary $advanceSalary
     * @return void
     */
    public function reverseAdvanceSalaryStatusById(AdvanceSalary $advanceSalary): void
    {
        $advanceSalary->pay_id = null;
        $advanceSalary->status = 'approved';
        $advanceSalary->save();
    }

    /**
     * @param Expenses $expenses
     * @return void
     */
    public function reverseExpenseStatusById(Expenses $expenses): void
    {
        $expenses->pay_id = null;
        $expenses->status = 1;
        $expenses->save();
    }


    /**
     * @return void
     */
    public function changePayslipStatus(): void
    {
        foreach ($this->payroll->payslips as $payslip) {
            $payslipMeta = $payslip->meta->pluck('meta_value', 'meta_key')->toArray();
            $payslipItems = json_decode($payslipMeta['item_ids'] ?? '[]');

            // Change status for payroll items
            foreach ($payslipItems as $itemId) {
                if (!empty($itemId)) {
                    $item = PayrollItems::find($itemId);
                    if ($item) {
                        $this->changePayrollItemStatusById($item);
                    }
                }
            }

            // Change status for advance salary
            $payslipAdvanceSalary = json_decode($payslipMeta['advance_salary_ids'] ?? '[]');
            foreach ($payslipAdvanceSalary as $itemId) {
                if (!empty($itemId)) {
                    $item = AdvanceSalary::find($itemId);
                    if ($item) {
                        $this->changeAdvanceSalaryStatusById($item);
                    }
                }
            }

            // Change status for expenses
            $payslipExpenses = json_decode($payslipMeta['expense_ids'] ?? '[]');
            foreach ($payslipExpenses as $itemId) {
                if (!empty($itemId)) {
                    $item = Expenses::find($itemId);
                    if ($item) {
                        $this->changeExpenseStatusById($item);
                    }
                }
            }

            $payslip->status = 1;
            $payslip->save();
        }
    }

    public function reversePayslipStatus(): void
    {
        foreach ($this->payroll->payslips as $payslip) {
            $payslipMeta = $payslip->meta->pluck('meta_value', 'meta_key')->toArray();
            $payslipItems = json_decode($payslipMeta['item_ids'] ?? '[]');

            // Change status for payroll items
            foreach ($payslipItems as $itemId) {
                if (!empty($itemId)) {
                    $item = PayrollItems::find($itemId);
                    if ($item) {
                        $this->reversePayrollItemStatusById($item);
                    }
                }
            }

            // Change status for advance salary
            $payslipAdvanceSalary = json_decode($payslipMeta['advance_salary_ids'] ?? '[]');
            foreach ($payslipAdvanceSalary as $itemId) {
                if (!empty($itemId)) {
                    $item = AdvanceSalary::find($itemId);
                    if ($item) {
                        $this->reverseAdvanceSalaryStatusById($item);
                    }
                }
            }

            // Change status for expenses
            $payslipExpenses = json_decode($payslipMeta['expense_ids'] ?? '[]');
            foreach ($payslipExpenses as $itemId) {
                if (!empty($itemId)) {
                    $item = Expenses::find($itemId);
                    if ($item) {
                        $this->reverseExpenseStatusById($item);
                    }
                }
            }

            $payslip->status = 1;
            $payslip->save();
        }
    }

    public function deletePayroll(Payroll $payroll){
        try {

            DB::transaction(function () use ($payroll) {
                $this->payroll = $payroll;
                $this->reversePayslipStatus();
            });

            return true;

        } catch (\Exception $exception) {
            Log::error("Payroll deletion failed for ID {$payroll->id}: " . $exception->getMessage());
            return false;
        }
    }


    /**
     * @param Payroll $payroll
     * @return bool
     */

    public function approve(Payroll $payroll): bool
    {
        try {

            DB::transaction(function () use ($payroll) {
                $user = auth()->user();
                $this->payroll = $payroll;

                $this->payroll->approver_id = $user->id;
                $this->payroll->approved_date = now();
                $this->payroll->status = 1;
                $this->payroll->save();

                $this->changePayslipStatus();
            });

            return true;

        } catch (\Exception $exception) {
            Log::error("Payroll approval failed for ID {$payroll->id}: " . $exception->getMessage());
            return false;
        }
    }


    public function getExpenseStatuses(): array
    {
        return $this->expenseStatuses;
    }
}
