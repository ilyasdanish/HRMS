<?php

namespace App\Http\Controllers;

use AllowDynamicProperties;
use App\Http\Services\ChecklistServices;
use App\Http\Services\EmployeeServices;
use App\Http\Services\PublicFunctions;
use App\Models\Checklists;
use App\Models\Employee;
use App\Models\EmployeeChangesApproval;
use App\Models\EmployeeFields;
use App\Models\EmployeeMeta;
use App\Models\Position;
use App\Models\Bank;
use App\Models\Department;
use App\Models\Region;
use App\Models\Shift;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;

class EmployeeController extends Controller
{
    const PERMISSION_NAME = 'employee';
    const ROUTE_NAME = 'employee';
    const VIEW_NAME = 'employees';
    const ADD_PERMISSION = self::PERMISSION_NAME . '-create';
    const EDIT_PERMISSION = self::PERMISSION_NAME . '-edit';
    const VIEW_PERMISSION = self::PERMISSION_NAME . '-view';
    const LIST_PERMISSION = self::PERMISSION_NAME . '-list';
    const DELETE_PERMISSION = self::PERMISSION_NAME . '-delete';

    /**
     * @var Employee
     */
    protected Employee $_dbModel;


    /**
     * @var
     */
    protected string $viewName;

    /**
     * @var
     */
    protected string $routeName;

    protected EmployeeServices $employeeServices;
    protected ChecklistServices $checklistServices;

    protected PublicFunctions $publicFunctions;




    function __construct(Employee $employee, EmployeeServices $employeeServices, PublicFunctions $publicFunctions, ChecklistServices $checklistServices)
    {
        $this->middleware('auth');
        $this->middleware('permission:' . self::LIST_PERMISSION . '|' . self::ADD_PERMISSION . '|' . self::EDIT_PERMISSION . '|' . self::DELETE_PERMISSION, ['only' => ['index', 'show']]);
        $this->middleware('permission:' . self::ADD_PERMISSION, ['only' => ['create', 'store']]);
        $this->middleware('permission:' . self::EDIT_PERMISSION, ['only' => ['edit', 'update']]);
        $this->middleware('permission:' . self::DELETE_PERMISSION, ['only' => ['destroy']]);
        $this->_dbModel = $employee;
        $this->viewName = self::VIEW_NAME;
        $this->routeName = self::ROUTE_NAME;
        $this->employeeServices = $employeeServices;
        $this->publicFunctions = $publicFunctions;
        $this->checklistServices = $checklistServices;


    }


    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request): View
    {
        $permissionCreate = self::ADD_PERMISSION;
        $permissionEdit = self::EDIT_PERMISSION;
        $permissionDelete = self::DELETE_PERMISSION;
        $routeCreate = route("{$this->routeName}.create");
        $routeGetData = route("{$this->routeName}.data");
        $routeChangeStatus = route("{$this->routeName}.change.status");
        $routeGetSelect2Route = route("{$this->routeName}.select2.data");
        $departments = $this->_dbModel::orderBy('employment_id')->get();
        $groupedDepartments = $this->formatValuesForSelect($departments);
        $groupedCountries = config('constants.countries');
        $routeName = $this->routeName;

        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);

        $user = auth()->user();

        $canEdit =  $user->can(self::EDIT_PERMISSION);
        if($isAdmin){
            $rows = $this->_dbModel::with('fields')->orderBy('employment_id')->get();
        }else{
            $currentRegion = $this->employeeServices->getCurrentUserRegionId();
            $rows = $this->employeeServices->getEmployeesByRegion($currentRegion);
        }


        $dutyTypes = $this->publicFunctions->getDutyTypes();

        // Map meta fields and enrich them with related data
        $rows->each(function ($row) use ($dutyTypes) {
            if(isset($row->meta_fields['duty_type_id'])) {
                $row->setAttribute('duty_type', $dutyTypes[$row->meta_fields['duty_type_id']] ?? $dutyTypes[1]);
            }else{
                $row->setAttribute('duty_type', $dutyTypes[1]);
            }
        });


        // Onboarding Process Checklists
        $canAddEditChecklists =  $user->can('onboarding-process-checklist-create') || $user->can('onboarding-process-checklist-edit');
        $checklists = $canAddEditChecklists ?
            Checklists::with(['sections.todos' => function($query) {
                $query->where('checked', '!=', 1);
            }])
            ->where('is_employee',  0)
                ->where('user_id', $user->id)
                ->get() : [];

        $pageTitle = "Employee Management";
        return view("pages.{$this->viewName}.index",
            compact(
                'permissionCreate',
                'permissionEdit',
                'permissionDelete',
                'routeCreate',
                'routeGetData',
                'groupedDepartments',
                'routeGetSelect2Route',
                'groupedCountries',
                'pageTitle',
                'routeChangeStatus',
                'rows',
                'routeName',
                'isAdmin',
                'canEdit',
                'checklists'
            )
        );
    }


    private function formatValuesForSelect($values, $parentId = null, $level = 0, $selected = null): array
    {
        $formatted = [];

        // Filter by parent_id
        $childValues = $values->where('parent_id', $parentId);

        foreach ($childValues as $child) {
            $formatted[] = [
                'id' => $child->id,
                'selected' => $selected == $child->id,
                'name' => str_repeat('-- ', $level) . $child->name, // Add indentation based on the level
                'children' => $this->formatValuesForSelect($values, $child->id, $level + 1, $selected)
            ];
        }

        return $formatted;
    }



    public function getDepartmentSelectBox($viewOnly = false): JsonResponse|string
    {
        $departments = Department::orderBy('name')->get();
        $groupedDepartments = $this->formatValuesForSelect($departments);

        $htmlDropdown = view('partials.selectbox', ['values' => $groupedDepartments, 'select_name' => 'department_id'])->render();
        if( $viewOnly )
            return $htmlDropdown;

        return response()->json(['html' => $htmlDropdown]);
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create(Request $request): View
    {

        $routeStore = route("{$this->routeName}.store");
        $isUpdate = false;
        $routeBackToList = route("{$this->routeName}.list");
        $routeGetSelect2Route = route("{$this->routeName}.select2.data");
        $routeGetShiftsRoute = route("{$this->routeName}.shift.data");

        // Departments
        $departments = Department::orderBy('name')->get();
        $groupedDepartments = $this->formatValuesForSelect($departments);

        // banks
        $banks = Bank::orderBy('name')->get();
        $groupedBanks = $this->formatValuesForSelect($banks);

        // countries
        $groupedCountries = config('constants.countries');

        // Shifts
        $shifts = [];

        $row = $this->_dbModel::find(0);

        // Regions
        $regions = $this->employeeServices->getRegions();

        // Positions
        $positions = Position::orderBy('name')->get();
        $groupedPositions = $this->formatValuesForSelect($positions);

        // Religions
        $religions = $this->publicFunctions->getReligions();

        // Currencies
        $currencies = $this->publicFunctions->getCurriences();

        // Duty Types
        $dutyTypes = $this->publicFunctions->getDutyTypes();

        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);

        $currentRegion = $this->employeeServices->getCurrentUserRegionId();

        if($isAdmin){
            $employees = Employee::whereNotIn('status', [0])->orderBy('employment_id')->get();
        }else{
            $employees = $this->employeeServices->getEmployeesByRegion($currentRegion);
            $employees->whereNotIn('status', [0]);
        }

        $roles = Arr::except(Role::pluck('name', 'name')->all(), ['Super Admin']);

        $shifts = $this->employeeServices->getShiftsByRegionId($currentRegion);

        $fieldsVisibility = [];

        $regions = Region::with('fields')->get();

        foreach ($regions as $region) {
            foreach ($region->fields as $field) {
                $fieldsVisibility[(string)$region->id][$field->name] = [
                    'visibility' => $field->pivot->is_visible,
                    'required' => $field->pivot->is_required,
                ];
            }
        }

        $fieldsJson =   $fieldsVisibility;

        // Step 1: Get max numeric part (right after "EMP-")
        $maxNumber = Employee::select(DB::raw("MAX(CAST(SUBSTRING(employment_id, 5) AS UNSIGNED)) as max_number"))
            ->value('max_number');

        // Step 2: Increment it
        $nextNumber = $maxNumber ? $maxNumber + 1 : 1;

        // Step 3: Pad it with leading zeros (e.g., EMP-001)
        $nextEmploymentId = 'EMP-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);


        $pageTitle = "Create New Employee";
        return view("pages.{$this->viewName}.create",
            compact(
                'pageTitle',
                'routeStore',
                'routeBackToList',
                'isUpdate',
                'routeGetSelect2Route',
                'routeGetShiftsRoute',
                'groupedDepartments',
                'groupedBanks',
                'groupedCountries',
                'groupedPositions',
                'regions',
                'shifts',
                'religions',
                'currencies',
                'dutyTypes',
                'employees',
                'fieldsJson',
                'roles',
                'currentRegion',
                'row',
                'nextEmploymentId'
            )
        );
    }

    public function profileInfo(Request $request, $id = null): array
    {
        if(!$id)
            $id = auth()->user()->employee_id;
        $row = $this->_dbModel::find(trim($id));
        $isUpdate = true;
        $routeStore = route("{$this->routeName}.update", $row->id);

        $permissionCreate = self::ADD_PERMISSION;
        $permissionEdit = self::EDIT_PERMISSION;
        $permissionDelete = self::DELETE_PERMISSION;

        $routeName = $this->routeName;

        $routeBackToList = route("{$this->routeName}.list");
        $routeGetSelect2Route = route("{$this->routeName}.select2.data");
        $routeGetShiftsRoute = route("{$this->routeName}.shift.data");

        // Retrieve meta fields associated with the employee
        $metaFields = EmployeeMeta::where('employee_id', $row->id)->pluck('meta_value', 'meta_key')->toArray();

        // Extract critical meta fields or set default values
        $positionId = $metaFields['position_id'] ?? null;
        $bankId = $metaFields['bank_id'] ?? null;
        $departmentId = $metaFields['department_id'] ?? null;
        $regionId = $metaFields['region_id'] ?? null;

        // Merge meta fields into the row
        $row = array_merge($row->toArray(), $metaFields);


        // Convert back to an object (stdClass or Eloquent model)
        $rowModel = $this->_dbModel::find(trim($id));
        $rowModel->setRawAttributes($row);
        $currentEmployee = $rowModel;



        // Prepare other data for the view
        $departments = Department::orderBy('name')->get();
        $groupedDepartments = $this->formatValuesForSelect($departments, null, 0, $departmentId);

        $banks = Bank::orderBy('name')->get();
        $groupedBanks = $this->formatValuesForSelect($banks, null, 0, $bankId);

        $positions = Position::orderBy('name')->get();
        $groupedPositions = $this->formatValuesForSelect($positions, null, 0, $positionId);

        $groupedCountries = config('constants.countries');
        $regions = $this->employeeServices->getRegions();

        $shifts = $this->employeeServices->getShiftsByRegionId($regionId);

        // Religions
        $religions = $this->publicFunctions->getReligions();

        // Currencies
        $currencies = $this->publicFunctions->getCurriences();

        // Duty Types
        $dutyTypes = $this->publicFunctions->getDutyTypes();

        $banks = Bank::whereHas('regions', function ($query) use ($regionId) {
            $query->where('regions.id', $regionId);
        })
            ->with('regions')
            ->where('status', 1)
            ->orderBy('name')
            ->get();

        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);
        if($isAdmin){
            $employees = Employee::whereNotIn('status', [0])->orderBy('employment_id')->get();
        }else{
            $currentRegion = $this->employeeServices->getCurrentUserRegionId();
            $employees = $this->employeeServices->getEmployeesByRegion($currentRegion);
            $employees->whereNotIn('status', [0]);
        }

        $pageTitle = "Edit Employee";

        return compact(
            'currentEmployee',
            'pageTitle',
            'routeStore',
            'routeBackToList',
            'isUpdate',
            'routeGetSelect2Route',
            'routeGetShiftsRoute',
            'groupedDepartments',
            'groupedBanks',
            'groupedCountries',
            'groupedPositions',
            'regions',
            'shifts',
            'banks',
            'religions',
            'currencies',
            'employees',
            'dutyTypes',
            'routeName',
            'permissionCreate',
            'permissionEdit',
            'permissionDelete'
        );
    }

    public function profile(Request $request, $id = null):view
    {
        $allFields = $this->profileInfo($request, $id);
        return view("pages.{$this->viewName}.profile", $allFields);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return Response
     */
    public function store(Request $request): RedirectResponse
    {
        // Define the keys for main employee fields
        $employeeFields = [
            'employment_id',
            'first_name',
            'middle_name',
            'last_name',
        ];

        // Validate the main employee fields
        $validatedEmployee = $request->validate([
            'employment_id' => 'required|string|max:255',
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
        ]);

        // Extract all request fields
        $allFields = $request->all();

        // Separate meta fields by excluding the main employee fields
        $metaFields = array_diff_key($allFields, array_flip($employeeFields));

        DB::beginTransaction();

        try {
            // Save employee details
            $employee = Employee::create($validatedEmployee);

            // Save meta fields dynamically
            $this->employeeServices->saveEmployeeMeta($employee, $metaFields, $request);

            // Create/Update User
            $this->employeeServices->createOrUpdateUser($employee, $metaFields);

            DB::commit();

            return redirect()->route("{$this->routeName}.list")
                ->with('success', 'Employee and metadata saved successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error(print_r($e, true));
            // Redirect back with errors and old input
            return redirect()->back()
                ->withInput() // Keep the old input
                ->withErrors(['error' => 'Failed to save employee details.']);
        }
    }





    /**
     * Display the specified resource.
     *
     * @param Department $department
     * @return View
     */
    public function show(Department $department): View
    {
        return view("pages.{$this->viewName}.show",compact('department'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param $id
     * @return View
     */
    public function edit($id, Request $request): View
    {
        $row = $this->_dbModel::find(trim($id));
        $isUpdate = true;
        $routeStore = route("{$this->routeName}.update", $row->id);

        $routeBackToList = route("{$this->routeName}.list");
        $routeGetSelect2Route = route("{$this->routeName}.select2.data");
        $routeGetShiftsRoute = route("{$this->routeName}.shift.data");

        // Retrieve meta fields associated with the employee
        $metaFields = EmployeeMeta::where('employee_id', $row->id)->pluck('meta_value', 'meta_key')->toArray();



        // Extract critical meta fields or set default values
        $positionId = $metaFields['position_id'] ?? null;
        $bankId = $metaFields['bank_id'] ?? null;
        $departmentId = $metaFields['department_id'] ?? null;
        $regionId = $metaFields['region_id'] ?? null;

        // Merge meta fields into the row
        $row = array_merge($row->toArray(), $metaFields);

//        if (!empty($row['profile_image'])) {
//            $row['profile_image'] = Storage::url($row['profile_image']); // Generates the public URL
//            // Use $fileUrl in your view or response
//        }
//
//        if (!empty($row['passport_copy'])) {
//            $row['passport_copy'] = Storage::url($row['passport_copy']); // Generates the public URL
//            // Use $fileUrl in your view or response
//        }
//
//        if (!empty($row['license_copy'])) {
//            $row['license_copy'] = Storage::url($row['license_copy']); // Generates the public URL
//            // Use $fileUrl in your view or response
//        }
//
//        if (!empty($row['national_id_copy'])) {
//            $row['national_id_copy'] = Storage::url($row['national_id_copy']); // Generates the public URL
//            // Use $fileUrl in your view or response
//        }
//
//        if (!empty($row['labour_card_copy'])) {
//            $row['labour_card_copy'] = Storage::url($row['labour_card_copy']); // Generates the public URL
//            // Use $fileUrl in your view or response
//        }


        // Convert back to an object (stdClass or Eloquent model)
        $rowModel = $this->_dbModel::find(trim($id));
        $rowModel->setRawAttributes($row);
        $row = $rowModel;

        // Log::info(print_r($row, true));

        // Prepare other data for the view
        $departments = Department::orderBy('name')->get();
        $groupedDepartments = $this->formatValuesForSelect($departments, null, 0, $departmentId);

        $banks = Bank::orderBy('name')->get();
        $groupedBanks = $this->formatValuesForSelect($banks, null, 0, $bankId);

        $positions = Position::orderBy('name')->get();
        $groupedPositions = $this->formatValuesForSelect($positions, null, 0, $positionId);

        $groupedCountries = config('constants.countries');
        $regions = $this->employeeServices->getRegions();

        $shifts = $this->employeeServices->getShiftsByRegionId($regionId);

        // Religions
        $religions = $this->publicFunctions->getReligions();

        // Currencies
        $currencies = $this->publicFunctions->getCurriences();

        // Duty Types
        $dutyTypes = $this->publicFunctions->getDutyTypes();

        // Employees
        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);
        if($isAdmin){
            $employees = Employee::whereNotIn('status', [0])->orderBy('employment_id')->get();
        }else{
            $currentRegion = $this->employeeServices->getCurrentUserRegionId();
            $employees = $this->employeeServices->getEmployeesByRegion($currentRegion);
            $employees->whereNotIn('status', [0]);
        }

        // Roles
        $roles = Arr::except(Role::pluck('name', 'name')->all(), ['Super user']);
        $userRole = $row->user?->roles?->pluck('name','name')->all();

        $currentRegion = $this->employeeServices->getCurrentUserRegionId();

        $fieldsVisibility = [];

        $regions = Region::with('fields')->get();

        foreach ($regions as $region) {
            foreach ($region->fields as $field) {
                $fieldsVisibility[(string)$region->id][$field->name] = [
                    'visibility' => $field->pivot->is_visible,
                    'required' => $field->pivot->is_required,
                ];
            }
        }

        $fieldsJson =   $fieldsVisibility;

        $pageTitle = "Edit Employee";

        return view("pages.{$this->viewName}.create", compact(
            'row',
            'pageTitle',
            'routeStore',
            'routeBackToList',
            'isUpdate',
            'routeGetSelect2Route',
            'routeGetShiftsRoute',
            'groupedDepartments',
            'groupedBanks',
            'groupedCountries',
            'groupedPositions',
            'regions',
            'shifts',
            'religions',
            'currencies',
            'employees',
            'dutyTypes',
            'userRole',
            'currentRegion',
            'fieldsJson',
            'roles'
        ));
    }


    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param $id
     * @return RedirectResponse
     */
    public function update(Request $request, $id): RedirectResponse
    {
        // Define the keys for main employee fields
        $employeeFields = [
            'employment_id',
            'first_name',
            'middle_name',
            'last_name',
        ];

        // Validate the main employee fields
        $validatedEmployee = $request->validate([
            'employment_id' => 'required|string|max:255',
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
        ]);

        // Extract all request fields
        $allFields = $request->all();

        // Separate meta fields by excluding the main employee fields
        $metaFields = array_diff_key($allFields, array_flip($employeeFields));

        DB::beginTransaction();

        try {
            // Get employee details
            $employee = $this->_dbModel::findOrFail($id);

            // Update employee details
            $employee->update($validatedEmployee);

            // Save meta fields dynamically
            $this->employeeServices->saveEmployeeMeta($employee, $metaFields, $request);

            // Create/Update User
            $this->employeeServices->createOrUpdateUser($employee, $metaFields);

            DB::commit();

            if($metaFields['redirect_to_current']){
                return redirect()->back()
                    ->withInput() // Keep the old input
                    ->with('success', 'Employee details updated successfully.');
            }

            return redirect()->route("{$this->routeName}.list")
                ->with('success', 'Employee details updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error(print_r($e, true));
            // Redirect back with errors and old input
            return redirect()->back()
                ->withInput() // Keep the old input
                ->withErrors(['error' => 'Failed to update employee details.']);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function uploadProfileImage($id, Request $request)
    {
        $request->validate([
            'profile_image' => 'required|image|mimes:jpeg,png,gif,webp|max:1024' // Max 1MB (1024 KB)
        ]);



        if ($request->hasFile('profile_image')) {
            $file = $request->file('profile_image');
            $name = $file->getClientOriginalName();
            $name = $file->storeAs('uploads/employees', $name);
            $meta = [
                'employee_id'   => $id,
                'meta_key'      => 'profile_image',
                'meta_value'    => $name,

            ];

            // Check eligibility
            $employee_meta = EmployeeMeta::where([
                ['employee_id', '=', $id],
                ['meta_key', '=', 'profile_image'],
            ])->first();

            if($employee_meta){
                $employee_meta->update($meta);
            }else{
                EmployeeMeta::create($meta);
            }
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false, 'message' => 'Upload failed.'], 400);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param $id
     * @return RedirectResponse
     */
    public function updateBank($id, Request $request): RedirectResponse
    {
        // Validate the main employee fields
        $validatedEmployee = $request->validate([
            'bank_id' => 'required|exists:banks,id',
            'account_number' => 'nullable|string|max:255',
            'iban_num' => 'nullable|string|max:255',
            'branch_address' => 'nullable|string|max:255',
            'swift_code' => 'nullable|string|max:255',
        ]);

        // Check eligibility
        $employee = $this->_dbModel::findOrFail($id);

        $currentUser = auth()->user();
        $currentUserEmployee = $currentUser->employee;

        $isNotSameUser = $currentUserEmployee->id !== $employee->id;
        $isNotSuperAdmin = !$this->publicFunctions->isSuperAdminAuthentic($request);
        $hasNoEditPermission = !$currentUser->can(self::EDIT_PERMISSION);
        $isDifferentRegion = $currentUserEmployee->region_id !== $employee->region_id;

        // If user is not the same, not a Super Admin, and either:
        // 1. Lacks edit permission
        // 2. Has edit permission but belongs to a different region
        if ($isNotSameUser && $isNotSuperAdmin && ($hasNoEditPermission || $isDifferentRegion)) {
            return redirect()->back()
                ->with('error', 'You are not authorized to perform this action.');
        }


        $title = 'Bank Information';

        $changeId = EmployeeChangesApproval::updateOrCreate(
            [
                'title' => $title,
                'employee_id' => $id,
                'status' => 'pending', // Ensure we check only pending requests
            ],
            [
                'user_id' => auth()->user()->id,
                'fields' => json_encode($validatedEmployee),
            ]
        );

        $regionEmployees = $this->employeeServices->getEmployeesByRegion($employee->region_id);
        $notifiers = [];
        foreach ($regionEmployees as $approver){
            $user = $approver->user;
            if($user && ($user->can('employee-changes-approve') || $user->can('employee-changes-notification')))  {
                $notifiers[] = $user;
            }
        }

        // Send Notification
        /**
         * send notification to Hr and Managers
         */

        if (!empty($notifiers)) {

            foreach ($notifiers as $receiver) {
                $notificationData = [];
                $notificationData[] = "<h2 class=\"card-title\">Dear {$receiver->name},</h2>";
                $notificationData[] = "<h4 class=\"card-text card-subtitle mb-2 text-muted\">A new <span style='color: #0d6efd;'>Bank account</span> change request has been added.</h4>";
                $notificationData[] = "<p class=\"card-text\"><strong>Added by:</strong> {$employee->full_name}</p>";
                $notificationData[] = "<p class=\"card-text\"><strong>Added on:</strong> " . date('D, d M Y') . "</p><p>&nbsp;</p>";
                foreach ($validatedEmployee as $fieldKey => $fieldValue) {
                    $key = strtoupper(str_replace('_', ' ', $fieldKey));
                    $notificationData[] = "<p class=\"card-text\"><strong>{$key}:</strong> " . $fieldValue . "</p>";
                }

                $url = route("{$this->routeName}.approval.view", $changeId);
                $notificationData[] = '<p>&nbsp;</p><p class="card-text"><a class="btn btn-primary" href="' . $url . '">Click here to view the request details.</a></p>';
                $this->publicFunctions->createNotification([
                    'title' => "A new bank account changes request has been included within your system.",
                    'type' => 'alert',
                    'content' => implode('', $notificationData),
                    'timestamp' => now(),
                    'user' => $receiver->name,
                    'user_email' => $receiver->email,
                    'actions' => []
                ]);

                $notificationData = ['content' => implode('', $notificationData)];

                $this->publicFunctions->sendNotification($receiver->email, "A new bank account changes request has been added for approval.", $notificationData);
            }
        }
        return redirect()->back()
            ->with('success', 'An request has been sent for changing bank information. Once update it will be replicate into your profile.');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param $id
     * @return RedirectResponse
     */
    public function updateOtherInfo($id, Request $request): RedirectResponse
    {

        $data = $request->except(['_token', '_method', 'employment_id', 'profile_image', 'country_code', 'basic_salary', 'transport_allowance', 'housing_allowance', 'other_allowance']);
        $title = 'Other Information';
        if(isset($data['title'])){
            $title = $data['title'];
            unset($data['title']);
        }

        // Check eligibility
        $employee = $this->_dbModel::findOrFail($id);

        $currentUser = auth()->user();
        $currentUserEmployee = $currentUser->employee;

        $isNotSameUser = $currentUserEmployee->id !== $employee->id;
        $isNotSuperAdmin = !$this->publicFunctions->isSuperAdminAuthentic($request);
        $hasNoEditPermission = !$currentUser->can(self::EDIT_PERMISSION);
        $isDifferentRegion = $currentUserEmployee->region_id !== $employee->region_id;

        // If user is not the same, not a Super Admin, and either:
        // 1. Lacks edit permission
        // 2. Has edit permission but belongs to a different region
        if ($isNotSameUser && $isNotSuperAdmin && ($hasNoEditPermission || $isDifferentRegion)) {
            return redirect()->back()
                ->with('error', 'You are not authorized to perform this action.');
        }

        $changeFields = [];

        foreach ($data as $field => $value) {
            // Ensure field is either new OR its value has changed
            if ((!array_key_exists($field, $employee->meta_fields) && !empty($value)) ||
                (($employee->meta_fields[$field] ?? null) !== $value)) {
                $changeFields[$field] = $value;
            }
        }

        // If no changes detected, return an error
        if (empty($changeFields)) {
            return redirect()->back()->with('error', 'No changes found!');
        }

        $changeId = EmployeeChangesApproval::updateOrCreate(
            [
                'title' => $title,
                'employee_id' => $id,
                'status' => 'pending', // Ensure we check only pending requests
            ],
            [
                'user_id' => auth()->user()->id,
                'fields' => json_encode($changeFields),
            ]
        );

        $regionEmployees = $this->employeeServices->getEmployeesByRegion($employee->region_id);
        $notifiers = [];
        foreach ($regionEmployees as $approver){
            $user = $approver->user;
            if($user && ($user->can('employee-changes-approve') || $user->can('employee-changes-notification')))  {
                $notifiers[] = $user;
            }
        }

        // Send Notification
        /**
         * send notification to Hr and Managers
         */

        if (!empty($notifiers)) {

            foreach ($notifiers as $receiver) {
                $title = strtolower($title);
                $notificationData = [];
                $notificationData[] = "<h2 class=\"card-title\">Dear {$receiver->name},</h2>";
                $notificationData[] = "<h4 class=\"card-text card-subtitle mb-2 text-muted\">An employee <span style='color: #0d6efd;'>{$employee->full_name}</span> has changed thier {$title}.</h4>";
                $notificationData[] = "<p class=\"card-text\"><strong>Added by:</strong> {$employee->full_name}</p>";
                $notificationData[] = "<p class=\"card-text\"><strong>Added on:</strong> " . date('D, d M Y') . "</p><p>&nbsp;</p>";
                foreach ($changeFields as $fieldKey => $fieldValue) {
                    $key = strtoupper(str_replace('_', ' ', $fieldKey));
                    $notificationData[] = "<p class=\"card-text\"><strong>{$key}:</strong> " . $fieldValue . "</p>";
                }

                $url = route("{$this->routeName}.approval.view", $changeId);
                $notificationData[] = '<p>&nbsp;</p><p class="card-text"><a class="btn btn-primary" href="' . $url . '">Click here to view the request details.</a></p>';
                $this->publicFunctions->createNotification([
                    'title' => "An employee profile changes request has been included within your system.",
                    'type' => 'alert',
                    'content' => implode('', $notificationData),
                    'timestamp' => now(),
                    'user' => $receiver->name,
                    'user_email' => $receiver->email,
                    'actions' => []
                ]);

                $notificationData = ['content' => implode('', $notificationData)];

                $this->publicFunctions->sendNotification($receiver->email, "An employee profile changes request has been added for approval.", $notificationData);
            }
        }
        return redirect()->back()
            ->with('success', 'An request has been sent for changing profile information. Once update it will be replicate into your profile.');
    }
    public function viewChanges($id, Request $request){

        $row = EmployeeChangesApproval::find(trim($id));

        $canEdit =  auth()->user()->can(self::EDIT_PERMISSION);
        $routeName = $this->routeName;


        $routeStore = route("{$this->routeName}.changes.approve", $row->id);
        $canApproved =  auth()->user()->can('employee-changes-approve');
        if($canApproved) {
            $routeBackToList = route("{$this->routeName}.changes.approval.list");
        }else{
            $routeBackToList = route("dashboard.home");
        }
        $employeeUrl = '#';
        if($canEdit){
            $employeeUrl =  route("{$this->routeName}.edit", $row->employee->id);
        }

        $pageTitle = 'Requested Changes for <span class="text-danger">' . $row->employee->full_name . '</span> (' . $row->employee->employment_id . ')';

//        $regions = Region::all()->keyBy('id'); // Key by 'id' for quick access
//        $shifts = Shift::all()->keyBy('id');
//        $positions = Position::all()->keyBy('id');
//        $departments = Department::all()->keyBy('id');
        $banks = Bank::orderBy('name')->get()->pluck('name', 'id')->toArray();

        return view("pages.{$this->viewName}.changes-view", compact(
            'row',
            'pageTitle',
            'routeStore',
            'routeBackToList',
            'canApproved',
            'banks',
            'routeName',
            'employeeUrl',
            'canEdit',

        ));
    }

    public function changesList(Request $request){
        $userHasPermission = auth()->user()->can('employee-changes-approve');
        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);
        if(!$userHasPermission && !$isAdmin){
            $rows = collect();
        }else{
            if(!$isAdmin) {
                $currentRegion = $this->employeeServices->getCurrentUserRegionId();
                $currentRegionEmployees = $this->employeeServices->getEmployeesByRegion($currentRegion)->pluck('id')->toArray();
                $rows = EmployeeChangesApproval::whereIn('employee_id', $currentRegionEmployees)->orderBy('created_at', 'DESC')->get();
            }else{
                $rows = EmployeeChangesApproval::orderBy('created_at', 'DESC')->get();
            }
        }
        $canEdit =  auth()->user()->can(self::EDIT_PERMISSION);
        $banks = Bank::orderBy('name')->get()->pluck('name', 'id')->toArray();
        $pageTitle = 'Employee Changes List';
        $routeName = $this->routeName;
        return DataTables::of($rows)
            ->addIndexColumn() // Automatically adds a serial number column
            ->addColumn('employee', function ($row) {
                return $row->employee?->full_name ?? 'N/A';
            })
            ->addColumn('user', function ($row) {
                return $row->user->employee->full_name ?? "N/A";
            })
            ->addColumn('approver', function ($row) {
                return $row->approver->employee->full_name ?? 'N/A'; // Escape for HTML
            })
            ->addColumn('created_on', function ($row) {
                return date('jS M, Y', strtotime($row->created_at));
            })
            ->addColumn('status', function ($row) {
                $status = '<span class="badge bg-warning">Pending</span>';
                if($row->status == 'approved') {
                    $status = '<span class="badge bg-success">'.ucfirst($row->status).'</span>';
                }else if($row->status == 'rejected' || $row->status == 'canceled') {
                    $status = '<span class="badge bg-danger">'.ucfirst($row->status).'</span>';
                }

                return $status;
            })
            ->addColumn('action', function ($row) use($userHasPermission) {
                $actions = '';
                if ($userHasPermission) {
                    $actions .= '<a href="' . route("{$this->routeName}.approval.view", $row->id) . '"
                        class="btn btn-primary-soft btn-sm me-1"
                        >
                            <i class="fa fa-eye"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="View Requested Changes">

                            </i>
                        </a>';
                }
                return $actions;
            })
            ->rawColumns(['status', 'action']) // Allow raw HTML in action column
            ->make(true);
    }

    public function approveChanges ($id, Request $request): RedirectResponse
    {

        $data = $request->except(['_token', '_method', 'basic_salary', 'transport_allowance', 'housing_allowance', 'other_allowance']);

        if(empty($data)){
            return redirect()->back()
                ->with('error', 'Please checked any checkbox for approval the changes.');
        }

        // Define the keys for main employee fields
        $employeeFields = [
            'employment_id',
            'first_name',
            'middle_name',
            'last_name',
        ];

        $row = EmployeeChangesApproval::findOrFail($id);

        // Extract all request fields
        $allFields = $request->all();

        // Separate meta fields by excluding the main employee fields
        $metaFields = array_diff_key($allFields, array_flip($employeeFields));

        // Save meta fields dynamically
        $this->employeeServices->saveEmployeeMeta($row->employee, $metaFields, $request);

        $approver = auth()->user();

        $row->approver_id = $approver->id;
        $row->status = 'approved';
        $row->update();

        $notifiers[] = $row->employee->user;

        // Send Notification
        /**
         * send notification to Hr and Managers
         */

        if (!empty($notifiers)) {

            foreach ($notifiers as $receiver) {
                $notificationData = [];
                $notificationData[] = "<h2 class=\"card-title\">Dear {$receiver->name},</h2>";
                $notificationData[] = "<h4 class=\"card-text card-subtitle mb-2 text-muted\">Your Changes requested has been <span style='color: #0d6efd;'>{$row->status}</span> by {$approver->name}.</h4>";
                $this->publicFunctions->createNotification([
                    'title' => "Changes request has been included within your system.",
                    'type' => 'alert',
                    'content' => implode('', $notificationData),
                    'timestamp' => now(),
                    'user' => $receiver->name,
                    'user_email' => $receiver->email,
                    'actions' => []
                ]);

                $notificationData = ['content' => implode('', $notificationData)];
                $this->publicFunctions->sendNotification($receiver->email, "Changes request has been {$row->status}.", $notificationData);
            }
        }

        if($approver->can('employee-changes-approve')) {
            $routeBackToList = "{$this->routeName}.changes.approval.list";
        }else{
            $routeBackToList = "dashboard.home";
        }

        return redirect()->back()
            ->with('success','Record updated successfully');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function changeStatus(Request $request): JsonResponse
    {
        $id = $request->input('employee_id');
        $status = $request->input('status');

        $this->employeeServices->changeStatus($id, $status, $request);

        // Return a success response with a custom message
        return response()->json([
            'success' => true,
            'message' => 'Status change successfully',
        ]);


    }



    /**
     * Remove the specified resource from storage.
     *
     * @param string $uuid
     * @param Request $request
     * @return JsonResponse|RedirectResponse
     */
    public function destroy($id, Request $request)
    {
        $row = $this->_dbModel::find($id);
        if($row){
            $user = User::where('employee_id', $id)->first();
            if ($user) {
                $user->update(['status' => 0]);
            }
        }

        if ($row && $request->ajax()) {
            $row->delete();
            return response()->json(['success' => 'Record deleted successfully']);
        }


        if($row) $row->delete();
        return redirect()->route("{$this->routeName}.list")
            ->with('success','Record deleted successfully');
    }

    /**
     * @param Request $request
     * @return JsonResponse|RedirectResponse
     */
    public function ajaxShiftData(Request $request){
        $region_id = $request->input('region_id', 0);
        if ($request->ajax()) {
            $data = $this->employeeServices->getShiftsByRegionId($region_id);
            $dataArr = ['success' => true];
            if(count($data) > 0){
                $dataArr['data'] = $data;
            }
            return response()->json($dataArr);
        }
        return $this->employeeServices->getShiftsByRegionId($region_id);
    }

    public function saveChecklistData(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'section_name' => 'required|string|max:255',
            'todos' => 'required|array|min:1',
            'todos.*.question' => 'required|string|max:255',
            'todos.*.menu_order' => 'required|integer',
        ]);

        $user = auth()->user();

        DB::transaction(function () use ($validated, $user) {
            // Case-insensitive checklist lookup
            $checklist = Checklists::whereRaw('LOWER(title) = ?', [strtolower($validated['title'])])
                ->where('user_id', $user->id)
                ->first();

            if (! $checklist) {
                $checklist = Checklists::create([
                    'title' => $validated['title'],
                    'user_id' => $user->id,
                    'uuid' => Str::uuid(),
                ]);
            }

            // Case-insensitive section lookup scoped to this checklist
            $section = $checklist->sections()
                ->whereRaw('LOWER(name) = ?', [strtolower($validated['section_name'])])
                ->where('user_id', $user->id)
                ->first();

            if (! $section) {
                $section = $checklist->sections()->create([
                    'name' => $validated['section_name'],
                    'user_id' => $user->id,
                    'uuid' => Str::uuid(),
                ]);
            }

            // Get all existing todos for comparison (case-insensitive)
            $existingTodos = $section->todos()->where('user_id', $user->id)
                ->get()
                ->keyBy(fn ($todo) => strtolower($todo->question));

            $currentSubmittedQuestions = [];

            foreach ($validated['todos'] as $todo) {
                $questionKey = strtolower($todo['question']);
                $menuOrder = $todo['menu_order'];
                $currentSubmittedQuestions[] = $questionKey;

                if ($existingTodos->has($questionKey)) {
                    // Update menu_order if changed
                    $existingTodos[$questionKey]->update([
                        'menu_order' => $menuOrder,
                    ]);
                } else {
                    // Create new
                    $section->todos()->create([
                        'question' => $todo['question'],
                        'menu_order' => $menuOrder,
                        'user_id' => $user->id,
                    ]);
                }
            }

            // Optional: Delete todos not in the current submission (strict sync)
             $section->todos()->where('user_id', $user->id)
                 ->whereNotIn(DB::raw('LOWER(question)'), $currentSubmittedQuestions)
                 ->delete();
        });

        return redirect()->route("{$this->routeName}.list")
            ->with('success', 'Checklist saved successfully');
    }

    public function saveChecklistAjaxData(Request $request)
    {

        $validated = $request->validate([
            'checklist_id' => 'required|exists:checklists,id',
            'section_id' => 'required|exists:checklist_sections,id',
            'name' => 'required|string|max:255',
            'todos' => 'required|array|min:1',
            'todos.*.question' => 'required|string|max:255',
            'todos.*.menu_order' => 'required|integer',
            'todos.*.checked' => 'nullable|integer',
        ]);

        $user = auth()->user();

        DB::transaction(function () use ($validated, $user) {
            // Case-insensitive checklist lookup
            $checklist = Checklists::where('id', $validated['checklist_id'])
                ->where('user_id', $user->id)
                ->first();

            if (! $checklist) {
                return response()->json([
                    'error' => true,
                    'message' => 'The selected checklist ID does not exist.',
                ], 500);
            }

            // Case-insensitive section lookup scoped to this checklist
            if(!empty($validated['section_id'])){
                $section = $checklist->sections()
                    ->where('id', $validated['section_id'])
                    ->first();

                if(strtolower($section->name) != strtolower($validated['name'])){
                   $section->name = $validated['name'];
                   $section->save();
                }
            }else {
                $section = $checklist->sections()
                    ->whereRaw('LOWER(name) = ?', [strtolower($validated['name'])])
                    ->first();
            }

            if (! $section) {
                $section = $checklist->sections()->create([
                    'name' => $validated['name'],
                    'user_id' => $user->id,
                    'uuid' => Str::uuid(),
                ]);
            }

            // Get all existing todos for comparison (case-insensitive)
            $existingTodos = $section->todos()
                ->get()
                ->keyBy(fn ($todo) => strtolower($todo->question));

            $currentSubmittedQuestions = [];

            foreach ($validated['todos'] as $todo) {
                $questionKey = strtolower($todo['question']);
                $menuOrder = $todo['menu_order'];
                $checked = $todo['checked'] ?? 0;
                $currentSubmittedQuestions[] = $questionKey;

                if ($existingTodos->has($questionKey)) {
                    // Update menu_order if changed
                    $existingTodos[$questionKey]->update([
                        'menu_order' => $menuOrder,
                        'checked' => $checked,
                    ]);
                } else {
                    // Create new
                    $section->todos()->create([
                        'question' => $todo['question'],
                        'menu_order' => $menuOrder,
                        'checked' => $checked,
                        'user_id' => $user->id,
                    ]);
                }
            }

            // Optional: Delete todos not in the current submission (strict sync)
            $section->todos()
                ->whereNotIn(DB::raw('LOWER(question)'), $currentSubmittedQuestions)
                ->delete();
        });

        return response()->json([
            'success' => true,
            'message' => "Checklist updated successfully",
        ]);
    }


    public  function updateChecklist($uuid, Request $request){
        $validated = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $user = auth()->user();

        DB::transaction(function () use ($validated, $user, $uuid) {
            // Case-insensitive checklist lookup
            $checklist = Checklists::where('uuid', $uuid)
                ->where('user_id', $user->id)
                ->first();

            if (! $checklist) {
                return response()->json([
                    'error' => true,
                    'message' => 'The selected checklist ID does not exist.',
                ], 500);
            }

            $checklist->title = $validated['title'];
            $checklist->save();


        });

        return response()->json([
            'success' => true,
            'message' => "Checklist updated successfully",
        ]);
    }

}
