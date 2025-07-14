<?php

namespace App\Http\Controllers;

use App\Http\Services\EmployeeServices;
use App\Http\Services\PublicFunctions;
use App\Models\Department;
use App\Models\Employee;
use App\Models\LeaveTypes;
use App\Models\Position;
use App\Models\Region;
use App\Models\Role;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Yajra\DataTables\Facades\DataTables;

class LeaveTypesController extends Controller
{
    const PERMISSION_NAME = 'leave-type';
    const ROUTE_NAME = 'leave.type';
    const VIEW_NAME = 'leave.type';
    const ADD_PERMISSION = self::PERMISSION_NAME . '-create';
    const EDIT_PERMISSION = self::PERMISSION_NAME . '-edit';
    const VIEW_PERMISSION = self::PERMISSION_NAME . '-view';
    const LIST_PERMISSION = self::PERMISSION_NAME . '-list';
    const DELETE_PERMISSION = self::PERMISSION_NAME . '-delete';

    /**
     * @var LeaveTypes
     */
    protected LeaveTypes $_dbModel;


    /**
     * @var
     */
    protected string $viewName;

    /**
     * @var
     */
    protected string $routeName;

    protected PublicFunctions $publicFunctions;

    protected EmployeeServices $employeeServices;
    protected array $regionNameCache = [];

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    function __construct(LeaveTypes $leaveTypes, EmployeeServices $employeeServices, PublicFunctions $publicFunctions)
    {
        $this->middleware('auth');
        $this->middleware('permission:' . self::LIST_PERMISSION . '|' . self::ADD_PERMISSION . '|' . self::EDIT_PERMISSION . '|' . self::DELETE_PERMISSION, ['only' => ['index', 'show']]);
        $this->middleware('permission:' . self::ADD_PERMISSION, ['only' => ['create', 'store']]);
        $this->middleware('permission:' . self::EDIT_PERMISSION, ['only' => ['edit', 'update']]);
        $this->middleware('permission:' . self::DELETE_PERMISSION, ['only' => ['destroy']]);
        $this->_dbModel = $leaveTypes;
        $this->viewName = self::VIEW_NAME;
        $this->routeName = self::ROUTE_NAME;

        $this->employeeServices = $employeeServices;
        $this->publicFunctions = $publicFunctions;
    }


    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(): View
    {
        $permissionCreate = self::ADD_PERMISSION;
        $permissionEdit = self::EDIT_PERMISSION;
        $permissionDelete = self::DELETE_PERMISSION;
        $routeCreate = route("{$this->routeName}.create");
        $routeGetData = route("{$this->routeName}.data");
        $routeSave = route("{$this->routeName}.save.data");
        $routeChangeStatus = route("{$this->routeName}.change.status");
        $routeName = $this->routeName;

        // Departments
        $departments = Department::orderBy('name')->get();
        $groupedDepartments = $this->formatValuesForSelect($departments);
        // Religions
        $religions = $this->publicFunctions->getReligions();

        $positions = Position::where('status', 1)->get();
        $roles = Role::all();
        $employees = Employee::with('fields')->where('status', 1)->orderBy('employment_id')->get();
        // Map meta fields and enrich them with related data
//        $employees->each(function ($row) {
//            $metaFields = $row->fields->pluck('meta_value', 'meta_key')->toArray();
//            $row->setAttribute('meta_fields', $metaFields);
//        });

        $regions = Region::all();

        $pageTitle = "Leaves Type Management";
        return view("pages.{$this->viewName}.index",
            compact(
                'permissionCreate',
                'permissionEdit',
                'permissionDelete',
                'routeCreate',
                'routeSave',
                'routeGetData',
                'pageTitle',
                'groupedDepartments',
                'routeChangeStatus',
                'positions',
                'roles',
                'employees',
                'routeName',
                'religions',
                'regions'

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
                'selected' => is_array($selected) && in_array($child->id, $selected) || $selected == $child->id,
                'name' => str_repeat('-- ', $level) . $child->name, // Add indentation based on the level
                'children' => $this->formatValuesForSelect($values, $child->id, $level + 1, $selected)
            ];
        }

        return $formatted;
    }



    /**
     * Fetch users data for DataTable.
     *
     * @param Request $request
     * @return mixed
     */
    public function getAjaxData(Request $request)
    {
        if ($request->ajax()) {


            $rows = $this->_dbModel::with(['conditions', 'conditions.regions'])->get();
            return DataTables::of($rows)
                ->addIndexColumn() // Automatically adds a serial number column
                ->addColumn('name', function ($row){
                    return ucfirst($row->name)  . ($row->short_name ? ' ('.$row->short_name.')' : '');
                })
                ->addColumn('allocation', function ($row){
                    return $row->allocation ? $row->allocation . ' days' : 'Unlimited';
                })
                ->addColumn('renewal_period', function ($row){
                    return ucfirst($row->renewal_period);
                })
                ->addColumn('status', function ($row) {
                    return $row->status == 1 ? "<span class='badge bg-success p-2'>Active</span>" : "<span class='badge bg-danger p-2'>In-Active</span>";
                })
                ->addColumn('paid', function ($row) {
                    return $row->paid == 1 ? "<span class='badge bg-success p-2'>Yes</span>" : "<span class='badge bg-danger p-2'>No</span>";
                })
                ->addColumn('encashable', function ($row) {
                    return $row->encashable == 1 ? "<span class='badge bg-success p-2'>Yes</span>" : "<span class='badge bg-danger p-2'>No</span>";
                })
                ->addColumn('carryover_allowed', function ($row) {
                    return $row->carryover_allowed == 1 ? "<span class='badge bg-success p-2'>Yes</span>" : "<span class='badge bg-danger p-2'>No</span>";
                })
                ->addColumn('region', function ($row) {
                    $cacheKey = $row->id;

                    if (!isset($this->regionNameCache[$cacheKey])) {
                        $regionNames = [];

                        foreach ($row->conditions as $condition) {
                            $names = $condition->regions->pluck('name')->toArray();
                            $regionNames = array_merge($regionNames, $names);
                        }

                        $this->regionNameCache[$cacheKey] = implode(', ', array_map('e', array_unique($regionNames)));
                    }

                    return $this->regionNameCache[$cacheKey];
                })

                ->addColumn('action', function ($row) {
                    $actions = '';
                    if (auth()->user()->can(self::EDIT_PERMISSION)) {
                        $actions .= '<a href="' . route("{$this->routeName}.edit", $row->id) . '"
                        class="btn btn-primary-soft btn-sm me-1">
                            <i class="fa fa-edit"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Edit ' . e($row->name) . '">

                            </i>
                        </a>';
                    }
                    if (auth()->user()->can(self::DELETE_PERMISSION)) {
                        $actions .= '<button data-route="' . route("{$this->routeName}.destroy", $row->id) . '"
                        data-csrf="' . csrf_token() . '"
                        class="btn btn-danger-soft btn-sm me-1 delete-confirm"
                        data-bs-toggle="tooltip"
                        data-bs-placement="top"
                        title="Delete ' . e($row->name) . '">
                            <i class="fa fa-trash"></i>
                        </button>';
                    }

                    return $actions;
                })
                ->rawColumns(['status', 'action', 'encashable', 'paid', 'carryover_allowed']) // Allow raw HTML in action column
                ->make(true);
        }
    }




    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create(): View
    {
        $permissionCreate = self::ADD_PERMISSION;
        $permissionEdit = self::EDIT_PERMISSION;
        $permissionDelete = self::DELETE_PERMISSION;
        $routeCreate = route("{$this->routeName}.create");
        $routeGetData = route("{$this->routeName}.data");
        $routeStore = route("{$this->routeName}.store");
        $routeSave = route("{$this->routeName}.save.data");
        $routeChangeStatus = route("{$this->routeName}.change.status");

        $isUpdate = false;
        $routeBackToList = route("{$this->routeName}.list");

        $routeName = $this->routeName;

        // Departments
        $departments = Department::orderBy('name')->get();
        $groupedDepartments = $this->formatValuesForSelect($departments);
        // Religions
        $religions = $this->publicFunctions->getReligions();

        $positions = Position::all();
        $roles = Role::all();
        $employees = Employee::where('status', 1)->orderBy('employment_id')->get();
        $regions = Region::all();

        $pageTitle = "Create New Type";
        return view("pages.{$this->viewName}.create",
            compact(
                'permissionCreate',
                'permissionEdit',
                'permissionDelete',
                'routeCreate',
                'routeSave',
                'routeGetData',
                'pageTitle',
                'groupedDepartments',
                'routeChangeStatus',
                'positions',
                'roles',
                'employees',
                'routeName',
                'religions',
                'regions',
                'routeStore',
                'routeBackToList',
                'isUpdate'

            )
        );

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return Response
     */
    public function store(Request $request): RedirectResponse
    {


        $data = $request->validate([
            'name' => 'required|string|max:255',
            'short_name' => 'required|string|max:3',
            'description' => 'nullable|string',
            'religion' => 'nullable|string',
            'allocation' => 'nullable|integer',
            'renewal_period' => 'required|in:daily,weekly,monthly,yearly,tenure',
            'carryover_allowed' => 'required|boolean',
            'max_carryover' => 'nullable|integer',
            'max_days_full_pay' => 'nullable|integer',
            'max_days_half_pay' => 'nullable|integer',
            'max_days_no_pay' => 'nullable|integer',
            'report_within_days' => 'nullable|integer',
            'validity_period_days' => 'nullable|integer',
            'paid' => 'nullable|boolean',
            'wfh' => 'nullable|boolean',
            'encashable' => 'nullable|boolean',
            'status' => 'nullable|boolean',
            'approval_required' => 'nullable|boolean',
            'valid_during_probation' => 'nullable|boolean',
            'misconduct_disqualifies' => 'nullable|boolean',
            'safety_violation_disqualifies' => 'nullable|boolean',
            'allow_multiple_instances' => 'nullable|boolean',
            'medical_certificate_required' => 'nullable|boolean',
            'gender' => 'nullable|in:male,female,other',
            'min_tenure' => 'nullable|integer',
            'departments' => 'nullable|array',
            'positions' => 'nullable|array',
            'roles' => 'nullable|array',
            'employees' => 'nullable|array',
            'regions' => 'nullable|array',
        ]);

        $leaveType = $this->_dbModel::create($data);

        $condition = $leaveType->conditions()->create($request->only(
            [
                'gender',
                'min_tenure',
                'approval_required',
                'max_days_full_pay',
                'max_days_half_pay',
                'max_days_no_pay',
                'valid_during_probation',
                'misconduct_disqualifies',
                'safety_violation_disqualifies',
                'report_within_days',
                'validity_period_days',
                'allow_multiple_instances',
                'medical_certificate_required',
                'religion'
            ]
        ));

        $condition->departments()->sync($request->input('department_id', []));
        $condition->positions()->sync($request->input('position_id', []));
        $condition->roles()->sync($request->input('role_id', []));
        $condition->employees()->sync($request->input('employee_id', []));
        $condition->regions()->sync($request->input('region_id', []));


        return redirect()->back()
            ->with('success','Record created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param LeaveTypes $leaveTypes
     * @return View
     */
    public function show(LeaveTypes $leaveTypes): View
    {
        return view("pages.{$this->viewName}.show",compact('leaveTypes'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param $id
     * @return View
     */
    public function edit($id): View
    {
        $row = $this->_dbModel::with('conditions', 'conditions.departments', 'conditions.positions', 'conditions.roles', 'conditions.employees')->findOrFail(trim($id));
        $routeStore = route("{$this->routeName}.update", $row->id);
        $permissionCreate = self::ADD_PERMISSION;
        $permissionEdit = self::EDIT_PERMISSION;
        $permissionDelete = self::DELETE_PERMISSION;
        $routeCreate = route("{$this->routeName}.create");
        $routeGetData = route("{$this->routeName}.data");
        $routeSave = route("{$this->routeName}.save.data");
        $routeChangeStatus = route("{$this->routeName}.change.status");

        $isUpdate = true;
        $routeBackToList = route("{$this->routeName}.list");

        $routeName = $this->routeName;

        $conditions = $row->conditions->first();

        $departmentIds = $conditions->departments->pluck('id')->toArray();

        $positionIds = $conditions->positions->pluck('id')->toArray();

        $roleIds = $conditions->roles->pluck('id')->toArray();

        $regionIds = $conditions->regions->pluck('id')->toArray();

        $employeeIds = $conditions->employees->pluck('id')->toArray();

        // Departments
        $groupedDepartments = [];//Department::orderBy('name')->get();
        //$groupedDepartments = $this->formatValuesForSelect($groupedDepartments, null, 0, $departmentIds);
        // Religions
        $religions = $this->publicFunctions->getReligions();

        $positions = [];//Position::where('status', 1)->get();
        //$positions = $this->formatValuesForSelect($positions, null, 0, $positionIds);

        $roles = [];//Role::all();
        //$roles = $this->formatValuesForSelect($roles, null, 0, $roleIds);

        $employees = [];//Employee::where('status', 1)->orderBy('employment_id')->get();

        $regions = Region::all();
        $regions = $this->formatValuesForSelect($regions, null, 0, $regionIds);
        $pageTitle = "Edit Type";
        return view("pages.{$this->viewName}.create",
            compact(
                'permissionCreate',
                'permissionEdit',
                'permissionDelete',
                'routeCreate',
                'routeSave',
                'routeGetData',
                'pageTitle',
                'groupedDepartments',
                'routeChangeStatus',
                'positions',
                'roles',
                'employees',
                'regions',
                'routeName',
                'religions',
                'routeStore',
                'routeBackToList',
                'isUpdate',
                'row',
                'positionIds',
                'roleIds',
                'regionIds',
                'regions',
                'employeeIds',
                'conditions'

            )
        );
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

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'short_name' => 'required|string|max:3',
            'description' => 'nullable|string',
            'religion' => 'nullable|string',
            'allocation' => 'nullable|integer',
            'renewal_period' => 'required|in:daily,weekly,monthly,yearly,tenure',
            'carryover_allowed' => 'required|boolean',
            'max_carryover' => 'nullable|integer',
            'max_days_full_pay' => 'nullable|integer',
            'max_days_half_pay' => 'nullable|integer',
            'max_days_no_pay' => 'nullable|integer',
            'report_within_days' => 'nullable|integer',
            'validity_period_days' => 'nullable|integer',
            'paid' => 'nullable|boolean',
            'wfh' => 'nullable|boolean',
            'encashable' => 'nullable|boolean',
            'status' => 'nullable|boolean',
            'approval_required' => 'nullable|boolean',
            'valid_during_probation' => 'nullable|boolean',
            'misconduct_disqualifies' => 'nullable|boolean',
            'safety_violation_disqualifies' => 'nullable|boolean',
            'allow_multiple_instances' => 'nullable|boolean',
            'medical_certificate_required' => 'nullable|boolean',
            'gender' => 'nullable|in:male,female,other',
            'min_tenure' => 'nullable|integer',
            'departments' => 'nullable|array',
            'positions' => 'nullable|array',
            'roles' => 'nullable|array',
            'employees' => 'nullable|array',
            'regions' => 'nullable|array',
            'row_id' => 'nullable|exists:leave_types,id', // Validate that 'row_id' exists if provided
        ]);

        $leaveType = $this->_dbModel::findOrFail($id);

        $leaveType->update($data);

        $condition = $leaveType->conditions()->first();
        if ($condition) {
            $condition->update($request->only(
                [
                    'gender',
                    'min_tenure',
                    'approval_required',
                    'max_days_full_pay',
                    'max_days_half_pay',
                    'max_days_no_pay',
                    'valid_during_probation',
                    'misconduct_disqualifies',
                    'safety_violation_disqualifies',
                    'report_within_days',
                    'validity_period_days',
                    'allow_multiple_instances',
                    'medical_certificate_required',
                    'religion'
                ]
            ));

            $condition->departments()->sync($request->input('department_id', []));
            $condition->positions()->sync($request->input('position_id', []));
            $condition->roles()->sync($request->input('role_id', []));
            $condition->employees()->sync($request->input('employee_id', []));
            $condition->regions()->sync($request->input('region_id', []));
        }
        return redirect()->back()
            ->with('success','Record updated successfully');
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

        if ($row && $request->ajax()) {
            $row->delete();
            return response()->json(['success' => 'Record deleted successfully']);
        }


        if($row) $row->delete();
        return redirect()->route("settings.payroll")
            ->with('success','Record deleted successfully');
    }
}
