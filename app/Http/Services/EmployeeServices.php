<?php

namespace App\Http\Services;

use App\Models\Attendance;
use App\Models\Bank;
use App\Models\Checklists;
use App\Models\Department;
use App\Models\Documents;
use App\Models\Employee;
use App\Models\EmployeeMeta;
use App\Models\Leave;
use App\Models\LeaveBalance;
use App\Models\LeaveCondition;
use App\Models\Region;
use App\Models\Shift;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EmployeeServices
{

    public function getEmployees(): Collection
    {
        return Employee::all();
    }

    public function getAllActiveEmployees(): Collection
    {
        return Employee::whereNotIn('status', [0])->orderBy('employment_id')->get();
    }
    public function getEmployeeById($employee_id){
        return Employee::with('fields')->where('id', $employee_id)->first();
    }
    public function getRegions(){
        return Region::orderBy('name')->get();
    }

    public function getShiftsByRegionId($region_id)
    {
        return Shift::whereHas('regions', function ($query) use ($region_id) {
            $query->where('regions.id', $region_id);
        })
            ->with('regions')
            ->where('status', 1)
            ->orderBy('name')
            ->get();
    }

    public function getBanksByRegionId($region_id)
    {
        return Bank::whereHas('regions', function ($query) use ($region_id) {
            $query->where('regions.id', $region_id);
        })
            ->with('regions')
            ->where('status', 1)
            ->orderBy('name')
            ->get();
    }


    public function getEmployeesByRegion($region_id): Collection
    {
        return Employee::with('fields')
            ->whereHas('fields', function ($query) use ($region_id) {
                $query->where('meta_key', 'region_id')
                    ->where('meta_value', $region_id);
            })
            ->get(); // `meta_fields` will be automatically available
    }

    public function getEmployeesByRegionQuery($region_id): \Illuminate\Database\Eloquent\Builder
    {
        return Employee::with('fields')
            ->whereHas('fields', function ($query) use ($region_id) {
                $query->where('meta_key', 'region_id')
                    ->where('meta_value', $region_id);
            });
    }

    /**
     * @param $department_id
     * @param $includesChildes /* Include children
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function getEmployeesByDepartmentQuery($department_id, $includesChildren = false): \Illuminate\Database\Eloquent\Builder
    {
        $allDepartmentIds = [$department_id];
        if($includesChildren) {
            $department = Department::with('children')->findOrFail($department_id);
            $allDepartmentIds = $department->getAllChildrenIds();
        }


        return Employee::with('fields')
            ->whereHas('fields', function ($query) use ($allDepartmentIds) {
                $query->where('meta_key', 'department_id')
                    ->whereIn('meta_value', $allDepartmentIds);
            });
    }

    public function getCurrentUserRegionId(){
        return Auth::check() ? auth()->user()->employee?->region_id : null;
    }

    public function getUserByEmployeeId($employee_id){
        return User::where('employee_id', $employee_id)->first();
    }

    public function getRegionByEmployeeId($employee_id){
        return EmployeeMeta::where('employee_id', $employee_id)->where('meta_key', 'region_id')->pluck('meta_value')->first();
    }

    public function canApplyForLeave($employee, $leaveType, $startDate, $endDate)
    {
        // Check if leave type exists

        if (!$leaveType) {
            return ['status' => false, 'message' => 'Invalid leave type.'];
        }

        $leaveTypeId = $leaveType->id;


        // Get leave conditions with required relationships
        $leaveCondition = LeaveCondition::with(['departments', 'positions', 'roles'])
            ->where('leave_type_id', $leaveTypeId)
            ->first();

        if (!$leaveCondition) {
            return ['status' => false, 'message' => 'Leave condition not found.'];
        }

        // Check gender restriction
        if (!empty($leaveCondition->gender) && ($employee->meta_fields['gender'] ?? null) !== $leaveCondition->gender) {
            return ['status' => false, 'message' => 'This leave type is restricted to ' . $leaveCondition->gender];
        }

        $joinDate = Carbon::parse($employee->meta_fields['joining_date']);
        $employeeProbationPeriod = $employee->meta_fields['probation_period'] ?? $leaveCondition->min_tenure;
        // Check tenure only if join_date is available
        if (!empty($employee->meta_fields['joining_date']) && $employeeProbationPeriod) {
            $tenureMonths = $joinDate->diffInMonths(now());
            if (!$leaveCondition->valid_during_probation && $tenureMonths < $employeeProbationPeriod) {
                return ['status' => false, 'message' => 'Need at least ' . $employeeProbationPeriod . ' months of service to apply.'];
            }
        }

        // Check eligibility (Department, Position, Role)
        $isEligible = (
                $leaveCondition->departments->isEmpty() ||
                collect([$employee->department_id])->intersect($leaveCondition->departments->pluck('id'))->isNotEmpty()
            ) &&
            (
                $leaveCondition->positions->isEmpty() ||
                collect([$employee->position_id])->intersect($leaveCondition->positions->pluck('id'))->isNotEmpty()
            ) &&
            (
                $leaveCondition->roles->isEmpty() ||
                collect([$employee->role_id])->intersect($leaveCondition->roles->pluck('id'))->isNotEmpty()
            );


        if (!$isEligible) {
            return ['status' => false, 'message' => 'Not eligible for this leave type.'];
        }

        $today = now();

        // Calculate requested leave days
        $requestedDays = Carbon::createFromFormat('Y-m-d', $startDate)
                ->diffInDays(Carbon::createFromFormat('Y-m-d', $endDate)) + 1;

        if ($leaveType->renewal_period === 'yearly' && !empty($leaveType->allocation)) {
            $completedMonths = max(0, $joinDate->diffInMonths($today)); // Months till today
            $monthlyAccrual = $leaveType->allocation / 12;
            $earnedLeave = $completedMonths * $monthlyAccrual;
            // Calculate total approved leave days taken
            $leavesTaken = Leave::where('employee_id', $employee->id)
                ->where('leave_type_id', $leaveTypeId)
                ->where('status', 'approved')
                ->get()
                ->sum(function ($leave) {
                    return Carbon::parse($leave->start_date)->diffInDays(Carbon::parse($leave->end_date)) + 1;
                });

            // Handle rounding logic for the earned leave
            $earnedLeave = $this->returnAfterDecimalDays($earnedLeave);

            if($leaveType->short_name === 'AL' || strpos(strtolower($leaveType->name), 'annual') !== false)
                $remainingBalance = max(0, min($earnedLeave - $leavesTaken, 60));
            else
                $remainingBalance = max(0, $earnedLeave - $leavesTaken);
        } else {
            // Handle 0 or null allocation
            if (empty($leaveType->allocation)) {
                $remainingBalance = $requestedDays;
            } else {
                $remainingBalance = $leaveType->allocation;
            }
        }



        $leaveBalance = LeaveBalance::firstOrCreate(
            ['employee_id' => $employee->id, 'leave_type_id' => $leaveTypeId],
            ['balance' => $remainingBalance]
        );



        // Check leave is for whole tenure and already taken
        if($leaveBalance->leaveType->renewal_period === 'tenure' && $leaveBalance->tenure_granted){
            return ['status' => false, 'message' => 'Already avail this type leave.'];
        }



        // Check leave balance
        if ($remainingBalance < $requestedDays) {
            return ['status' => false, 'message' => 'Insufficient leave balance. Available balance is ' . $leaveBalance->balance . ' days.'];
        }

        // **Check for overlapping leave requests**
        $overlappingLeave = Leave::where('employee_id', $employee->id)
           // ->where('leave_type_id', $leaveTypeId)
            ->where('status', 'approved') // Only check approved leave requests
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween('start_date', [$startDate, $endDate])
                    ->orWhereBetween('end_date', [$startDate, $endDate])
                    ->orWhere(function ($q) use ($startDate, $endDate) {
                        $q->where('start_date', '<=', $startDate)
                            ->where('end_date', '>=', $endDate);
                    });
            })
            ->exists();

        if ($overlappingLeave) {
            return ['status' => false, 'message' => 'Already have an approved leave during this period.'];
        }

        return ['status' => true];
    }

    public function annualLeaveBalance($employee, $leaveType, $checkFromBalanceTable = true, $startDate = null, $endDate = null)
    {
        $leaveTypeId = $leaveType->id;
        if($checkFromBalanceTable) {
            $leaveBalance = LeaveBalance::where('employee_id', $employee->id)->where('leave_type_id', $leaveTypeId)->first();

            if ($leaveBalance) {
                return ['status' => true, 'balance' => $leaveBalance->balance, 'taken' => $leaveBalance->used];
            }
        }

        $joinDate = Carbon::parse($employee->meta_fields['joining_date']);

        if ($leaveType->renewal_period === 'yearly') {
            if (empty($joinDate)) {
                return ['status' => false, 'message' => 'Join date not available.'];
            }

            $startDate = Carbon::parse($startDate) ?? now();
            $completedMonths = max(0, $joinDate->diffInMonths($startDate));

            //Log::info('Completed Months:' . $completedMonths);

            $monthlyAccrual = $leaveType->allocation / 12;
            //Log::info('Monthly Accrual:' . $monthlyAccrual);
            $earnedLeave = $completedMonths * $monthlyAccrual;

            //Log::info('Total Earned Leaves:' . $earnedLeave);

            // Calculate total approved leave days taken
            $leaves = Leave::where('employee_id', $employee->id)
                ->where('leave_type_id', $leaveTypeId)
                ->where('status', 'approved');

            if(!$checkFromBalanceTable){
                $leaves->where('start_date', '<=', $startDate);
            }

            $leaves =  $leaves->get();

            $leavesTakenDays = $leaves->sum(function ($leave) {
                return Carbon::parse($leave->start_date)->diffInDays(Carbon::parse($leave->end_date)) + 1;
            });

            //Log::info('Total Leaves taken:' . $leavesTakenDays);

            // Handle rounding logic for the earned leave
            $earnedLeave = $this->returnAfterDecimalDays($earnedLeave);

            //Log::info('Total earned adjustments:' . $earnedLeave);
            $remainingBalance = max(0, $earnedLeave - $leavesTakenDays);

            //Log::info('Total remaining balance:' . $remainingBalance);

            return ['status' => true, 'balance' => min($remainingBalance, 60), 'taken' => max(0, $leavesTakenDays)];
        }

        return ['status' => true, 'balance' => min($leaveType->allocation, 60), 'taken' => 0];


    }

    public function sickLeaveBalance($employee, $leaveType, $checkFromBalanceTable = true, $startDate = null, $endDate = null)
    {
        $leaveTypeId = $leaveType->id;

        $leaveBalance = LeaveBalance::where('employee_id', $employee->id)->where('leave_type_id', $leaveTypeId)->first();
        // Get leave conditions with required relationships
        $sickLeaveCondition = LeaveCondition::where('leave_type_id', $leaveTypeId)->first();
        $fullPayLimit = $sickLeaveCondition->max_days_full_pay;
        $halfPayLimit = $sickLeaveCondition->max_days_half_pay;
        $noPayLimit = $sickLeaveCondition->max_days_no_pay;


        if($checkFromBalanceTable && $leaveBalance){
            $remaining = $leaveBalance->used;

            // Full pay days
            $fullPayDays = min($remaining, $fullPayLimit);
            $remaining -= $fullPayDays;

            // Half pay days
            $halfPayDays = min($remaining, $halfPayLimit);
            $remaining -= $halfPayDays;

            // No pay days
            $noPayDays = min($remaining, $noPayLimit);

            return [
                'status' => true,
                'balance' => $leaveBalance->balance,
                'taken' => $leaveBalance->used,
                'used_full_pay_days' => $fullPayDays,
                'used_half_pay_days' => $halfPayDays,
                'used_no_pay_days' => $noPayDays,
                'remaining_full_pay_days' => max(0, $fullPayLimit - $fullPayDays),
                'remaining_half_pay_days' => max(0, $halfPayLimit - $halfPayDays),
                'remaining_no_pay_days' => max(0, $noPayLimit - $noPayDays),
            ];
        }

        $joinDate = Carbon::parse($employee->meta_fields['joining_date']);
        $today = Carbon::now();
        $startDate = Carbon::parse($startDate) ?? $today;
        $endDate = Carbon::parse($endDate) ?? $today;


        if ($leaveType->renewal_period === 'yearly') {
            if (empty($joinDate)) {
                return ['status' => false, 'message' => 'Join date not available.'];
            }

            // Determine the start of the current leave year based on joining date
            $yearsCompleted = $joinDate->diffInYears($startDate);
            $leaveYearStart = $joinDate->copy()->addYears($yearsCompleted);
            $leaveYearEnd = $leaveYearStart->copy()->addYear()->subDay(); // End of that leave year

            // Don't go beyond end of leave year
            $effectiveEnd = min($endDate, $leaveYearEnd);

            // Calculate number of months worked in the current leave year
            $monthsWorked = max(0, $leaveYearStart->diffInMonths($effectiveEnd) + 1); // +1 to include current month
            $monthlyAccrual = $leaveType->allocation / 12;
            $baseEarnedLeave = $monthsWorked * $monthlyAccrual;

            // Leaves taken during current leave year
            $leavesTakenDays = Leave::where('employee_id', $employee->id)
                ->where('leave_type_id', $leaveTypeId)
                ->where('status', 'approved')
                ->whereDate('start_date', '>=', $leaveYearStart->toDateString())
                ->whereDate('start_date', '<=', $effectiveEnd->toDateString())
                ->get()
                ->sum(function ($leave) {
                    return Carbon::parse($leave->start_date)->diffInDays(Carbon::parse($leave->end_date)) + 1;
                });

            // Apply custom rounding logic
            $baseEarnedLeave = $this->returnAfterDecimalDays($baseEarnedLeave);

            $remainingBalance = max(0, $baseEarnedLeave - $leavesTakenDays);

            $remaining = $leavesTakenDays;

            // Full pay days
            $fullPayDays = min($remaining, $fullPayLimit);
            $remaining -= $fullPayDays;

            // Half pay days
            $halfPayDays = min($remaining, $halfPayLimit);
            $remaining -= $halfPayDays;

            // No pay days
            $noPayDays = min($remaining, $noPayLimit);

            return [
                'status' => true,
                'balance' => min($remainingBalance, 60),
                'taken' => max(0, $leavesTakenDays),
                'used_full_pay_days' => $fullPayDays,
                'used_half_pay_days' => $halfPayDays,
                'used_no_pay_days' => $noPayDays,
                'remaining_full_pay_days' => max(0, $fullPayLimit - $fullPayDays),
                'remaining_half_pay_days' => max(0, $halfPayLimit - $halfPayDays),
                'remaining_no_pay_days' => max(0, $noPayLimit - $noPayDays),
            ];
        }

        return ['status' => true, 'balance' => min($leaveType->allocation, 60), 'taken' => 0];


    }


    public function approveLeave($leave)
    {
        $leaveBalance = LeaveBalance::where('employee_id', $leave->employee_id)
            ->where('leave_type_id', $leave->leave_type_id)
            ->first();

        $startDate = $leave->start_date;
        $endDate = $leave->end_date;

        $daysTaken = Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate)) + 1;

        $joinDate = Carbon::parse($leave->employee->meta_fields['joining_date']);

        $remainingBalance = $leaveBalance->balance;

        if ($leave->leaveType->renewal_period === 'yearly' && $leave->leaveType->carryover_allowed) {
            $today = now();
            $completedMonths = max(0, $joinDate->diffInMonths($today));
            $monthlyAccrual =$leave->leaveType->allocation / 12;
            $earnedLeave = $completedMonths * $monthlyAccrual;
            // Calculate total approved leave days taken
            $leavesTaken = Leave::where('employee_id', $leave->employee->id)
                ->where('leave_type_id', $leave->leave_type_id)
                ->where('status', 'approved')
                ->get()
                ->sum(function ($leave2) {
                    return Carbon::parse($leave2->start_date)->diffInDays(Carbon::parse($leave2->end_date)) + 1;
                });

            $earnedLeave = $this->returnAfterDecimalDays($earnedLeave);
            $remainingBalance = max(0, $earnedLeave - $leavesTaken);
        }

        if(empty($leave->leaveType->allocation)){
            $remainingBalance = max(0, $daysTaken);
        }

        // Check leave balance
        if ($remainingBalance < $daysTaken) {
            return ['status' => false, 'message' => 'Insufficient leave balance. Your available balance is ' . $leaveBalance->balance . ' days.'];
        }

        $leaveBalance->used += $daysTaken;
        $leaveBalance->balance -= empty($leave->leaveType->allocation) ? 0 : $daysTaken;
        $leaveBalance->last_updated = now();
        if($leaveBalance->leaveType->renewal_period === 'tenure'){
            $leaveBalance->tenure_granted = true; // Mark as granted so it doesn't reset again
        }
        $leaveBalance->save();

        // Update leave status
        $leave->status = 'approved';
        $leave->approved_date = now();
        $leave->save();

        // Update attendance status to leave short name if not "On Leave" (2), "WFH" (3)
        // Check if Leave type accept work from home
        $start = Carbon::parse($leave->start_date);
        $end = Carbon::parse($leave->end_date);

        // Determine status: Short name,  3 = WFH, 2 = On Leave
        $status = $leave->leaveType->short_name
            ?? ($leave->leaveType->wfh ? 3 : 2);

        while ($start->lte($end)) {
            Attendance::updateOrCreate(
                [
                    'employee_id' => $leave->employee->id,
                    'date' => $start->toDateString(),
                ],
                [
                    'status' => $status
                ]
            );

            $start->addDay();
        }


        return [];

    }


    /**
     * @param $employee
     * @param $metaData
     * @param $request
     * @return void
     */
    public function saveEmployeeMeta($employee, $metaData, $request = null): void
    {
        foreach ($metaData as $key => $value) {
            if (in_array($key, ['_token', '_method', 'redirect_to_current', 'active_section'])) continue;

            $meta_value = null;

            // Handle 'other_docs' or 'educations' with files
            if (in_array($key, ['other_docs', 'educations']) && is_array($value)) {
                foreach ($value as $index => &$doc) {
                    if ($request && $request->hasFile("{$key}.{$index}.copy")) {
                        $file = $request->file("{$key}.{$index}.copy");
                        $doc['copy'] = $file->storeAs('uploads/employees', $file->getClientOriginalName());
                    } elseif (!empty($doc['old_copy'])) {
                        $doc['copy'] = $doc['old_copy'];
                        unset($doc['old_copy']);
                    }
                }
                $meta_value = json_encode($value);
            }

            // Handle single/multiple file uploads
            elseif ($request && $request->hasFile($key)) {
                $postFiles = $request->file($key);
                if (is_array($postFiles)) {
                    $files = array_map(fn($file) => $file->storeAs('uploads/employees', $file->getClientOriginalName()), $postFiles);
                    $meta_value = json_encode($files);
                } else {
                    $meta_value = $postFiles->storeAs('uploads/employees', $postFiles->getClientOriginalName());
                }
            }

            // Default or specific handling
            else {
                $meta_value = is_array($value) ? json_encode($value) : $value;
            }

            // Store meta
            EmployeeMeta::updateOrCreate(
                ['employee_id' => $employee->id, 'meta_key' => $key],
                ['meta_value' => $meta_value]
            );
        }

        // Handle custom bank entry
        $bankId = $request->input('bank_id');
        $customBank = $request->input('custom_bank_name');

        if (empty($bankId) && !empty($customBank)) {
            $bank = Bank::whereRaw('LOWER(name) = ?', [strtolower($customBank)])->first();

            if ($bank) {
                $bank->regions()->sync($request->input('region_id', []));
            } else {
                $bank = Bank::create(['name' => $customBank, 'status' => 1]);
            }

            EmployeeMeta::updateOrCreate(
                ['employee_id' => $employee->id, 'meta_key' => 'bank_id'],
                ['meta_value' => $bank->id]
            );
        }
    }


    public function changeStatus($employee_id, $status, Request $request)
    {

        $row = Employee::findOrFail($employee_id);

        $row->update(['status' => $status]);

        $user = User::where('employee_id', $employee_id)->first();
        if ($user) {
            $user->update(['status' => $status]);
        }

    }

    /**
     * @param $employee
     * @param $metaFields
     * @return void
     */
    public function createOrUpdateUser($employee, $metaFields){

        $userEmail = $metaFields['company_email'] ?? $metaFields['email'];

        if(empty($userEmail))
            return;

        $user = User::where('email', $userEmail)->first();
        if (!$user) {
            $user = User::create([
                'name' => $employee->full_name,
                'email' => $userEmail,
                'password' => bcrypt(fake()->password(6, 12)),
            ]);
        }

        if($user){
            // Log::info($user);
            $user->employee_id = $employee->id;
            $metaFields['roles'] = $metaFields['roles'] ?? [];

            if ($user->hasRole('Super user')) {
                $metaFields['roles'][] = 'Super user';
            }

            $user->syncRoles($metaFields['roles']);
            $user->save();


        }
    }

    protected function returnAfterDecimalDays($earnedLeave){
        $decimalPart = $earnedLeave - floor($earnedLeave);

        if ($decimalPart < 0.5) {
            $earnedLeave = floor($earnedLeave);  // Round down
        } elseif ($decimalPart >= 0.5 && $decimalPart < 0.9) {
            $earnedLeave = floor($earnedLeave) + 0.5;  // Round to .5
        } else {
            $earnedLeave = ceil($earnedLeave);  // Round up
        }

        return $earnedLeave;
    }

    public function getEmployeesByDocument($documentId): \Illuminate\Database\Eloquent\Builder
    {
        $regionIds = DB::table('document_regions')
            ->where('documents_id', $documentId)
            ->pluck('region_id')
            ->filter() // Remove nulls, just in case
            ->all();

        $query = Employee::with([
            'user',
            'signedDocuments' => function ($query) use ($documentId) {
                $query->where('document_id', $documentId);
            }
        ]);

        if (!empty($regionIds)) {
            // Filter employees by region only if document has assigned regions
            $query->whereHas('fields', function ($subQuery) use ($regionIds) {
                $subQuery->where('meta_key', 'region_id')
                    ->whereIn('meta_value', $regionIds);
            });
        }

        return $query;
    }


    public function getDocumentsForEmployee($type): Collection
    {
        // Get the region UUIDs associated with the employee
        $regionId = $this->getCurrentUserRegionId();
        // Get the user's ID
        $userId = auth()->user()->id;

        // Query documents with either:
        // - matching region in document_regions
        // - no regions (global)
        return Documents::with([
            'signedDocuments' => function ($query) use ($userId) {
                $query->where('user_id', $userId);
            }
        ])
            ->where('type', $type)
            ->where('status', 1)
            ->where(function ($query) use ($regionId) {
                $query->whereHas('regions', function ($subQuery) use ($regionId) {
                    $subQuery->where('region_id', $regionId);
                })
                    ->orWhereDoesntHave('regions'); // Global documents
            })
            ->orderBy('updated_at', 'desc')
            ->get();
    }
    public function createTodo($data): void
    {
        $checklist = $this->getDashboardChecklist($data['user'], $data['display']);

        if($checklist){
            $section = $checklist->sections->first();

            if (! $section) {
                $section = $checklist->sections()->create([
                    'name' => 'To-do list',
                    'user_id' => $data['user']->id,
                    'is_employee' => 1
                ]);
            }
            $section->todos()->create([
                'question' => $data['question'],
                'menu_order' => 0,
                'checked' => 0,
                'user_id' => $data['user']->id
            ]);
        }
    }
    public function getDashboardChecklist(User $user, $type){
        $checklist = Checklists::with(['sections.todos' => function($query) {
            $query->where('checked',0);
        }])
            ->where('user_id', $user->id)
            ->where('title', $user->name . '--' . $type . '--checklist')
            ->where('is_employee', 1)
            ->first();


        if(empty($checklist)){
            $checklist = $this->createChecklist($user, $type);
        }

        return $checklist;
    }

    private function createChecklist($user, $type){
        $checklist = Checklists::create([
            'title' => $user->name . '--' . $type . '--checklist',
            'user_id' => $user->id,
            'is_employee' => 1,
            'uuid' => Str::uuid(),
        ]);

        $section = $checklist->sections()
            ->where('user_id', $user->id)
            ->where('is_employee', 1)
            ->first();

        if (! $section) {
            $section = $checklist->sections()->create([
                'name' => 'To-do list',
                'user_id' => $user->id,
                'is_employee' => 1,
                'uuid' => Str::uuid(),
            ]);
        }

        if($type == 'onboarding'){
            // Titles for the todos
            $todoTitles = [
                'Update your profile',
                'Sign all onboarding documents',
                'Login to all your accounts and tools',
                'Read about the company and products',
            ];

            // Create todos for the section
            foreach ($todoTitles as $title) {
                $section->todos()->create([
                    'question' => $title,
                    'menu_order' => 0,  // Default value for the order (can be adjusted if needed)
                    'checked' => 0,  // Initially unchecked
                    'user_id' => $user->id
                ]);
            }
        }

        return $checklist;
    }

    public function calculateGratuity(Employee $employee): ?array
    {
        $joiningDate = $employee->getMeta('joining_date');
        $basicSalary = (float) $employee->getMeta('basic_salary');

        if (!$joiningDate || !$basicSalary) {
            return [
                'years_of_service' => 0,
                'total_days' => 0,
                'gratuity_days' => 0,
                'gratuity_amount' => 0,
                'monthly_accrual' => 0,
            ];
        }

        $joinDate = Carbon::parse($joiningDate);
        $today = now();
        $totalDays = $joinDate->diffInDays($today);
        $totalYears = $totalDays / 365;

        $firstFiveYears = min($totalYears, 5);
        $afterFiveYears = max($totalYears - 5, 0);

        $gratuityDays = ($firstFiveYears * 21) + ($afterFiveYears * 30);
        $dailySalary = $basicSalary / 30;

        $gratuityAmount = $gratuityDays * $dailySalary;
        $monthlyAccrual = $gratuityAmount / ($totalYears * 12);

        return [
            'years_of_service' => round($totalYears, 2),
            'total_days' => (int) $totalDays,
            'gratuity_days' => round($gratuityDays),
            'gratuity_amount' => round($gratuityAmount),
            'monthly_accrual' => round($monthlyAccrual),
        ];
    }

    public function buildOrgChartData(): array
    {
        $employees = Employee::with('fields')->orderBy('employment_id')->get();

        $nodes = [];
        $addedEmployeeIds = [];

        // Step 1: Executives (MD / GM / GAM)
        $executives = $employees->filter(function ($e) {
            return in_array(strtolower($e->position->name), ['managing director', 'global admin manager', 'global manager']);
        });

        foreach ($executives as $exec) {
            $nodes[] = [
                'id' => (string) $exec->id,
                'pid' => null,
                'name' => $exec->full_name,
                'title' => strtoupper($exec->position->name),
            ];

            $addedEmployeeIds[] = (string) $exec->id;

            // Step 2: Regional Managers who report to Executive
            $regionalManagers = $employees->filter(function ($e) use ($exec) {
                $designation = strtolower($e->position->name);
                $reportTo = $e->getMeta('report_to');

                return str_contains(strtolower($designation), 'manager') && $reportTo == $exec->id;
            });

            foreach ($regionalManagers as $regionMgr) {
                $nodes[] = [
                    'id' => (string) $regionMgr->id,
                    'pid' => (string) $exec->id,
                    'name' => $regionMgr->full_name,
                    'title' => $regionMgr->position->name ?? 'Regional Manager',
                ];

                $addedEmployeeIds[] = (string) $regionMgr->id;

                // Step 3: Departments within the same region as the regional manager
                $regionId = $regionMgr->region_id;

                $regionEmployees = $employees->filter(fn($e) => $e->region_id == $regionId);

                $departments = $regionEmployees->groupBy('department_id');

                foreach ($departments as $deptId => $deptEmployees) {
                    if (!$deptId) continue;

                    $deptNodeId = 'dept_' . $deptId;

                    // Add department node (virtual)
                    $department = Department::find($deptId);

                    $nodes[] = [
                        'id' => $deptNodeId,
                        'pid' => (string) $regionMgr->id,
                        'name' => $department->name ?? 'Unknown Department',
                        'title' => 'Department'
                    ];

                    // Find department manager
                    $deptManager = $deptEmployees->first(function ($e) {
                        return strtolower($e->position->name) === 'manager';
                    });

                    $managerId = null;
                    if ($deptManager) {
                        $managerId = (string) $deptManager->id;
                        $nodes[] = [
                            'id' => $managerId,
                            'pid' => $deptNodeId,
                            'name' => $deptManager->full_name,
                            'title' => $deptManager->position->name ?? 'Manager'
                        ];

                        $addedEmployeeIds[] = $managerId;
                    }

                    foreach ($deptEmployees as $emp) {
                        $empId = (string) $emp->id;

                        // ❌ Skip if already added
                        if (in_array($empId, $addedEmployeeIds)) continue;

                        $reportTo = $emp->getMeta('report_to');

                        if ($reportTo && $managerId && $reportTo == $managerId) {
                            $nodes[] = [
                                'id' => $empId,
                                'pid' => $managerId,
                                'name' => $emp->full_name,
                                'title' => $emp->position->name ?? 'Employee'
                            ];
                        } elseif (!$managerId) {
                            $nodes[] = [
                                'id' => $empId,
                                'pid' => $deptNodeId,
                                'name' => $emp->full_name,
                                'title' => $emp->position->name ?? 'Employee'
                            ];
                        }

                        // ✅ Mark as added
                        $addedEmployeeIds[] = $empId;
                    }
                }
            }
        }

        return $nodes;
    }

    public function buildGoogleChartOrgChartData(): array
    {
        $employees = Employee::with('fields')->orderBy('employment_id')->get();

        $rows = [];
        $addedEmployeeIds = [];

        // Step 1: Executives
        $executives = $employees->filter(function ($e) {
            return in_array(strtolower($e->position->name), ['managing director', 'global admin manager', 'global manager']);
        });

        foreach ($executives as $exec) {
            $execId = (string) $exec->id;
            $rows[] = [
                ['v' => $execId, 'f' => "{$exec->full_name}<br><small>" . strtoupper($exec->position->name) . "</small>"],
                null,
                'Top level executive'
            ];
            $addedEmployeeIds[] = $execId;

            // Step 2: Regional Managers reporting to Executive
            $regionalManagers = $employees->filter(function ($e) use ($exec) {
                $designation = strtolower($e->position->name);
                $reportTo = $e->getMeta('report_to');

                return str_contains($designation, 'manager') && $reportTo == $exec->id;
            });

            foreach ($regionalManagers as $regionMgr) {
                $mgrId = (string) $regionMgr->id;
                $rows[] = [
                    ['v' => $mgrId, 'f' => "{$regionMgr->full_name}<br><small>{$regionMgr->position->name}</small>"],
                    $execId,
                    'Regional Manager'
                ];
                $addedEmployeeIds[] = $mgrId;

                // Step 3: Departments in regional manager's region
                $regionId = $regionMgr->region_id;

                $regionEmployees = $employees->filter(fn($e) => $e->region_id == $regionId);
                $departments = $regionEmployees->groupBy('department_id');

                foreach ($departments as $deptId => $deptEmployees) {
                    if (!$deptId) continue;

                    $deptNodeId = "dept_$deptId";
                    $department = Department::find($deptId);

                    $rows[] = [
                        ['v' => $deptNodeId, 'f' => "{$department->name}<br><small>Department</small>"],
                        $mgrId,
                        ''
                    ];

                    // Department Manager
                    $deptManager = $deptEmployees->first(function ($e) {
                        return strtolower($e->position->name) === 'manager';
                    });

                    $managerId = null;

                    if ($deptManager) {
                        $managerId = (string) $deptManager->id;

                        if (!in_array($managerId, $addedEmployeeIds)) {
                            $rows[] = [
                                ['v' => $managerId, 'f' => "{$deptManager->full_name}<br><small>{$deptManager->position->name}</small>"],
                                $deptNodeId,
                                'Department Manager'
                            ];
                            $addedEmployeeIds[] = $managerId;
                        }
                    }

                    // Employees
                    foreach ($deptEmployees as $emp) {
                        $empId = (string) $emp->id;
                        if (in_array($empId, $addedEmployeeIds)) continue;

                        $reportTo = $emp->getMeta('report_to');

                        if ($managerId && $reportTo == $managerId) {
                            $rows[] = [
                                ['v' => $empId, 'f' => "{$emp->full_name}<br><small>{$emp->position->name}</small>"],
                                $managerId,
                                ''
                            ];
                        } elseif (!$managerId) {
                            $rows[] = [
                                ['v' => $empId, 'f' => "{$emp->full_name}<br><small>{$emp->position->name}</small>"],
                                $deptNodeId,
                                ''
                            ];
                        }

                        $addedEmployeeIds[] = $empId;
                    }
                }
            }
        }

        return $rows;
    }

    public function buildOrgTreantChartData()
    {
        $employees = Employee::with('fields')->orderBy('employment_id')->get();

        // This will store the tree data for Treant.js
        $orgData = [];

        // Step 1: Executives (MD / GM / GAM)
        $executives = $employees->filter(function ($e) {
            return in_array(strtolower($e->position->name), ['managing director', 'global admin manager', 'global manager']);
        });

        foreach ($executives as $exec) {
            $execNode = [
                'name' => $exec->full_name,
                'title' => strtoupper($exec->position->name),
                'children' => [],
            ];

            // Step 2: Regional Managers who report to Executives
            $regionalManagers = $employees->filter(function ($e) use ($exec) {
                $reportTo = $e->getMeta('report_to');
                return $reportTo == $exec->id && str_contains(strtolower($e->position->name), 'manager');
            });

            foreach ($regionalManagers as $regionMgr) {
                $regionMgrNode = [
                    'name' => $regionMgr->full_name,
                    'title' => $regionMgr->position->name,
                    'children' => [],
                ];

                // Step 3: Departments under the regional manager
                $regionId = $regionMgr->region_id;

                $regionEmployees = $employees->filter(fn($e) => $e->region_id == $regionId);
                $departments = $regionEmployees->groupBy('department_id');

                foreach ($departments as $deptId => $deptEmployees) {
                    if (!$deptId) continue;

                    $department = Department::find($deptId);
                    $deptNode = [
                        'name' => $department->name ?? 'Unknown Department',
                        'title' => 'Department',
                        'children' => [],
                    ];

                    // Department Manager
                    $deptManager = $deptEmployees->first(function ($e) {
                        return strtolower($e->position->name) === 'manager';
                    });

                    if ($deptManager) {
                        $deptNode['children'][] = [
                            'name' => $deptManager->full_name,
                            'title' => $deptManager->position->name,
                            'children' => [],
                        ];
                    }

                    // Employees under department
                    foreach ($deptEmployees as $emp) {
                        // If employee is already added as manager, skip them
                        if (isset($deptManager) && $emp->id == $deptManager->id) continue;

                        $deptNode['children'][] = [
                            'name' => $emp->full_name,
                            'title' => $emp->position->name,
                            'children' => [],
                        ];
                    }

                    $regionMgrNode['children'][] = $deptNode;
                }

                $execNode['children'][] = $regionMgrNode;
            }

            $orgData[] = $execNode;
        }

        return $orgData;
    }

}
