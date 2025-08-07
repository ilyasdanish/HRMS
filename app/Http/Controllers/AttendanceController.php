<?php

namespace App\Http\Controllers;


use App\Http\Services\EmployeeServices;
use App\Http\Services\PublicFunctions;
use App\Models\Attendance;
use App\Models\AttendanceClockHistory;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Holiday;
use App\Models\Leave;
use App\Models\LeaveTypes;
use App\Models\Position;
use App\Models\Role;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Yajra\DataTables\Facades\DataTables;
use App\Http\Services\AttendanceStatisticsService;

class AttendanceController extends Controller
{
    const PERMISSION_NAME = 'attendance';
    const ROUTE_NAME = 'attendance';
    const VIEW_NAME = 'attendance';
    const ADD_PERMISSION = self::PERMISSION_NAME . '-create';
    const EDIT_PERMISSION = self::PERMISSION_NAME . '-edit';
    const VIEW_PERMISSION = self::PERMISSION_NAME . '-view';
    const LIST_PERMISSION = self::PERMISSION_NAME . '-list';
    const DELETE_PERMISSION = self::PERMISSION_NAME . '-delete';
    const ADD_OTHER_PERMISSION = self::PERMISSION_NAME . '-create-other';
    const EDIT_OTHER_PERMISSION = self::PERMISSION_NAME . '-edit-other';
    const VIEW_OTHER_PERMISSION = self::PERMISSION_NAME . '-view-other';
    const LIST_OTHER_PERMISSION = self::PERMISSION_NAME . '-list-other';
    const DELETE_OTHER_PERMISSION = self::PERMISSION_NAME . '-delete-other';

    /**
     * @var Attendance
     */
    protected Attendance $_dbModel;


    /**
     * @var
     */
    protected string $viewName;

    /**
     * @var
     */
    protected string $routeName;

    /**
     * @var PublicFunctions
     */
    protected PublicFunctions $publicFunctions;
    /**
     * @var EmployeeServices
     */
    protected EmployeeServices $employeeServices;

    /**
     * @var AttendanceStatisticsService
     */
    protected AttendanceStatisticsService $services;



    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    function __construct(Attendance $attendance, EmployeeServices $employeeServices,  PublicFunctions $publicFunctions, AttendanceStatisticsService $service)
    {
        $this->middleware('auth');
        $this->middleware('permission:' .
            self::LIST_PERMISSION . '|' .
            self::LIST_OTHER_PERMISSION . '|' .
            self::ADD_PERMISSION . '|' .
            self::ADD_OTHER_PERMISSION . '|' .
            self::EDIT_PERMISSION . '|' .
            self::EDIT_OTHER_PERMISSION . '|' .
            self::DELETE_PERMISSION . '|' .
            self::DELETE_OTHER_PERMISSION,
            ['only' => ['index', 'show']]
        );
        $this->middleware('permission:' . self::ADD_PERMISSION. '|' . self::ADD_OTHER_PERMISSION, ['only' => ['create', 'store', 'saveAjaxData']]);
        $this->middleware('permission:' . self::EDIT_PERMISSION. '|' . self::EDIT_OTHER_PERMISSION, ['only' => ['edit', 'update', 'saveAjaxData']]);
        $this->middleware('permission:' . self::DELETE_PERMISSION  . '|' . self::DELETE_OTHER_PERMISSION, ['only' => ['destroy']]);

        $this->_dbModel = $attendance;
        $this->employeeServices = $employeeServices;
        $this->publicFunctions = $publicFunctions;
        $this->viewName = self::VIEW_NAME;
        $this->routeName = self::ROUTE_NAME;
        $this->services = $service;
    }


    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request): View
    {
        $user  = auth()->user();
        $currentEmployee  = $user->employee;
        $dashboardType = $request->cookie('dashboardType');
        $permissionOtherList = self::LIST_OTHER_PERMISSION;
        $permissionCreate = self::ADD_PERMISSION;
        $permissionOtherCreate = self::ADD_OTHER_PERMISSION;
        $permissionEdit = self::EDIT_PERMISSION;
        $permissionOtherEdit = self::EDIT_OTHER_PERMISSION;
        $permissionDelete = self::DELETE_PERMISSION;
        $permissionOtherDelete = self::DELETE_OTHER_PERMISSION;



        $routeCreate = route("{$this->routeName}.create");
        $routeGetData = route("{$this->routeName}.data");
        $routeSave = route("{$this->routeName}.save.data");
        $routeGetDailyStatistics = route("{$this->routeName}.daily.statistics", ["employee_id"]);

        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);

        $isSelf = !(($isAdmin === true || $user->can($permissionOtherList) === true));
        $isSelfCreate = !(($isAdmin === true || $user->can($permissionOtherCreate) === true) );

        if($isAdmin){
            $employees = Employee::whereNotIn('status', [0])->orderBy('employment_id')->get();
        }else{
            $currentRegion = $this->employeeServices->getCurrentUserRegionId();
            $employeesQuery = $this->employeeServices->getEmployeesByRegionQuery($currentRegion)
                ->whereNotIn('status', [0]);

            if($currentEmployee && $isSelf && $user->cannot($permissionOtherCreate)){
                $employeesQuery->where('id', $currentEmployee->id);
            }
            if($currentEmployee && $user->cannot($permissionCreate) && $user->can($permissionOtherCreate)){
                $employeesQuery->whereNotIn('id', [$currentEmployee->id]);
            }
            $employees = $employeesQuery->orderBy('employment_id')->get();
        }

        $stats =  [];
        if($dashboardType === 'manager') {
            $pageTitle = 'Performance';
            $pageDescription = 'Track check-in/out times, late arrivals, and total hours. View, edit, or delete attendance records as needed for accuracy.';
            $pageView = 'pages.performance.manager.index';

        }else{
            $pageDescription = 'Track your daily attendance records and clock in/out times. Stay on top of your work hours with easy-to-view attendance history.';
            $stats = $currentEmployee ? $this->services->getStatistics($currentEmployee) : [];
        }

        $statuses = $this->publicFunctions->getAttendanceStatuses();
        $leaveTypes = LeaveTypes::all();
        foreach ($leaveTypes as $leaveType) {
            if($leaveType->short_name === 'WFH')
                unset($statuses[3]);
            $statuses[$leaveType->short_name] = $leaveType->name;
        }
        $markStatus = route("{$this->routeName}.mark");
        $pageTitle = "Attendance";


        return view("pages.{$this->viewName}.index",
            compact(
                'permissionCreate',
                'permissionOtherCreate',
                'permissionEdit',
                'permissionOtherEdit',
                'permissionDelete',
                'permissionOtherDelete',
                'routeCreate',
                'routeSave',
                'routeGetData',
                'pageTitle',
                'pageDescription',
                'employees',
                'statuses',
                'markStatus',
                'isSelf',
                'isSelfCreate',
                'isAdmin',
                'currentEmployee',
                'routeGetDailyStatistics',
                'stats',
                'dashboardType'
            )
        );
    }

    public function getDailyStatistics($employee_id, Request $request){
        $currentEmployee = Employee::find($employee_id);
        $stats = $this->services->getStatistics($currentEmployee);
        if ($request->ajax()) {
            $htmlStatistics = view('pages.attendance.partials.employee-statistics',
                compact(
                    'currentEmployee',
                    'stats'
                )
            )->render();
            return response()->json(['html' => $htmlStatistics]);
        }
        return $stats;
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

            $user  = auth()->user();
            $currentEmployee  = $user->employee;

            $permissionOtherList = self::LIST_OTHER_PERMISSION;
            $permissionEdit = self::EDIT_PERMISSION;
            $permissionOtherEdit = self::EDIT_OTHER_PERMISSION;
            $permissionDelete = self::DELETE_PERMISSION;
            $permissionOtherDelete = self::DELETE_OTHER_PERMISSION;

            $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);
            $isSelf = !(($isAdmin === true || $user->can($permissionOtherList) === true));
            $isSelfEdit = !(($isAdmin === true || $user->can($permissionOtherEdit) === true) );
            $canEdit =  $user->can($permissionEdit);
            $canEditOther =  $user->can($permissionOtherEdit);
            $canDelete =  $user->can($permissionDelete);
            $canDeleteOther =  $user->can($permissionOtherDelete);
            $leaveTypes = LeaveTypes::all();
            $statuses = [];
            $statusesClasses = [];
            foreach ($leaveTypes as $leaveType) {
                $statuses[$leaveType->short_name] = $leaveType->name;
                $statusesClasses[$leaveType->short_name] = 'warning';
            }
            if($isAdmin) {
                $rows = $this->_dbModel::orderBy('date', 'DESC')->get();
            }elseif($user->can($permissionOtherList)){
                $currentRegion = $this->employeeServices->getCurrentUserRegionId();
                $currentRegionEmployees = $this->employeeServices->getEmployeesByRegionQuery($currentRegion)
                    ->where('status', 1)
                    ->pluck('id')
                    ->toArray();
                $rows = $this->_dbModel::whereIn('employee_id', $currentRegionEmployees)->orderBy('date', 'DESC')->get();
            }else{
                $rows = $this->_dbModel::where('employee_id', $currentEmployee->id)->orderBy('date', 'DESC')->get();
            }
            return DataTables::of($rows)
                ->addColumn('employee_id', function ($row) use ($isSelf) {
                    return $isSelf ? '' : $row->employee->employment_id;
                })
                ->addColumn('employee', function ($row) use ($isSelf){
                    if($isSelf) return '';
                    if( !empty($row->employee->meta_fields['profile_image'] ) ):
                        $image = URL::signedRoute('secure.image.preview.direct', ['path' => encrypt($row->employee->meta_fields['profile_image'])]);
                        $img =  '<a href="#" class="avatar avatar-md">
                                    <img src="' . $image . '" class="img-fluid rounded-circle" alt="' . $row->employee->full_name . '">
                                </a>';
                    else:
                        $img = '<div class="d-flex align-items-center justify-content-center avatar avatar-md rounded-circle border border-dashed me-2 flex-shrink-0 text-dark frames">
                                    <i class="fa fa-image text-gray-3 fs-16"></i>
                                </div>';
                    endif;
                    return '<div class="d-flex align-items-center">' . $img . '
                            <div class="ms-2">
                                <p class="text-dark mb-0"><a href="#">' . $row->employee->full_name . '</a></p>
                                <span class="fs-12">' . $row->employee->department?->name . '</span>
                            </div></div>';
                })
                ->addColumn('date', function ($row) {
                    return date('d M Y', strtotime($row->date));
                })
                ->addColumn('clock_in', function ($row) {
                    return $row->clock_in ? date('h:i A', strtotime($row->clock_in)) : '-';
                })
                ->addColumn('clock_out', function ($row) {
                    return $row->clock_out ? date('h:i A', strtotime($row->clock_out)) : '-';
                })
                ->addColumn('productive_time', function ($row) {
                    // Clock-out
                    $totalProductiveHours = $row->productive_time;
                    $shift = $row->employee->shift;
                    if ($shift) {
                        $shiftStart = Carbon::parse($shift->start_time)->setDateFrom($row->date);
                        $shiftEnd = Carbon::parse($shift->end_time)->setDateFrom($row->date);

                        // If it's a night shift (e.g. 22:00 to 06:00)
                        if ($shiftEnd->lessThan($shiftStart)) {
                            $shiftEnd->addDay();
                        }
                    } else {
                        // Default values if shift not set
                        $shiftStart = Carbon::parse('09:00:00')->setDateFrom($row->date);
                        $shiftEnd = Carbon::parse('17:00:00')->setDateFrom($row->date);
                    }

                    $shiftHours = $shiftStart->diffInHours($shiftEnd, true);

                    if($row->status == 0 || empty($totalProductiveHours)) return '-';

                    if($totalProductiveHours < 1){
                        $text = str_replace('0.', '', $totalProductiveHours) . ' Min';
                    }elseif ($totalProductiveHours > 1){
                        $text = $totalProductiveHours . ' hrs';
                    }else{
                        $text = $totalProductiveHours . ' hr';
                    }

                    $class = 'bg-success';
                    if($row->over_time > 0){
                        $class = 'bg-info';
                    }else if(!empty($row->clock_out) && $totalProductiveHours < $shiftHours - 1 ){
                        $class = 'bg-danger';
                    }

                    return '<span class="badge '. $class .' d-inline-flex align-items-center"><i class="ti ti-clock-hour-11 me-1"></i>'.$text.'</span>';
                })
                ->addColumn('late_time', function ($row) {
                    // Clock-out
                    $lateHours = $row->late_time;

                    if($row->status == 0 || empty($lateHours) || $lateHours == 0) return '-';

                    if($lateHours < 1){
                        $text = str_replace('0.', '', $lateHours) . ' Min';
                    }elseif ($lateHours > 1){
                        $text = $lateHours . ' hrs';
                    }else{
                        $text = $lateHours . ' hr';
                    }


                    return $text;
                })
                ->addColumn('break_time', function ($row) {
                    // Clock-out
                    $breakHours = $row->break_time;

                    if($row->status == 0 || empty($breakHours) || $breakHours == 0) return '-';

                    if($breakHours < 1){
                        $text = str_replace('0.', '', $breakHours) . ' Min';
                    }elseif ($breakHours > 1){
                        $text = $breakHours . ' hrs';
                    }else{
                        $text = $breakHours . ' hr';
                    }
                    return $text;
                })
                ->addColumn('created_by', function ($row) use ($isSelf) {
                    if($isSelf) return '';
                    return $row->createdBy?->name ?? 'System';
                })
                ->addColumn('status', function ($row)  use( $statuses, $statusesClasses){
                    $defaultStatuses = $this->publicFunctions->getAttendanceStatuses();
                    $defaultClasses = $this->publicFunctions->getAttendanceStatusesClasses();

                    $statuses = array_merge($statuses, $defaultStatuses);
                    $classes = array_merge($statusesClasses, $defaultClasses);

                    return '<span class="badge bg-'.$classes[$row->status].' p-2 d-inline-flex align-items-center"><i class="fa-regular fa-circle-dot me-2"></i>'.$statuses[$row->status].'</span>';
                })
                ->addColumn('action', function ($row) use(
                    $user, $currentEmployee, $permissionOtherList, $permissionEdit,
                    $permissionOtherEdit, $permissionDelete, $permissionOtherDelete,
                    $canEdit, $canDelete, $canEditOther, $canDeleteOther, $isAdmin, $isSelfEdit
                ){
                    $actions = '';
                    // No actions for disabled employees
                    if(!$row->employee->status) return $actions;

                    if (
                        $isAdmin ||
                        ($canEdit && $canEditOther) || // Has both permissions → can edit all
                        ($canEdit && $row->employee_id == $currentEmployee->id) || // Can only edit their own
                        ($canEditOther && !$canEdit && $row->employee_id != $currentEmployee->id) // Only has 'other' → can't edit their own
                    ) {
                        $actions .= '<a href="' . route("{$this->routeName}.edit", $row->id) . '"
                            class="btn btn-primary-soft btn-sm me-1"
                            data-bs-toggle="modal" data-bs-target="#addEditFormModal"
                            data-bs-row-id="' . $row->id . '"
                            data-bs-employee="' . e($row->employee_id) . '"
                            data-bs-date="' . e($row->date) . '"
                            data-bs-status="' . e($row->status) . '"
                            data-bs-clock-in="' . ($row->clock_in ? date('H:i', strtotime($row->clock_in)) : '') . '"
                            data-bs-clock-out="' .  ($row->clock_out ? date('H:i', strtotime($row->clock_out)) : '') . '"
                        >
                            <i class="fa fa-edit"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Edit ' . e($row->name) . '">

                            </i>
                        </a>';
                    }

                    if (
                        $isAdmin ||
                        ($canDelete && $canDeleteOther) || // Has both permissions → can edit all
                        ($canDelete && $row->employee_id == $currentEmployee->id) || // Can only edit their own
                        ($canDeleteOther && !$canDelete && $row->employee_id != $currentEmployee->id) // Only has 'other' → can't edit their own
                    ){
                        $actions .= '<button data-route="' . route("{$this->routeName}.destroy", $row->id) . '"
                            data-csrf="' . csrf_token() . '"
                            class="btn btn-danger-soft btn-sm me-1 delete-confirm"
                            data-bs-toggle="tooltip"
                            data-bs-placement="top"
                            title="Delete"
                        >
                            <i class="fa fa-trash"></i>
                        </button>';
                    }

                    return $actions;
                })
                ->rawColumns(['status', 'action', 'employee', 'productive_time']) // Allow raw HTML in action column
                ->make(true);
        }
    }

    /**
     * Save or update region data for DataTable via AJAX.
     *
     * @param Request $request
     * @return mixed
     */
    public function saveAjaxData(Request $request): mixed
    {
        if ($request->ajax()) {
            // Improved validation: added specific rule for unique 'name' and handling of 'row_id'
            $validatedData = $request->validate([
                'employee_id' => 'required|exists:employees,id',
                'date' => [
                    'required',
                    'date',
                    Rule::unique('attendances')->where(function ($query) use ($request) {
                        return $query->where('employee_id', $request->employee_id);
                    })->ignore($request->row_id),
                ],
                'status' => 'required|integer', // Ensure status is an integer
                'clock_in' => [
                    'nullable', // Required unless status is 0
                    'nullable',
                    'date_format:H:i'
                ],
                'clock_out' => [
                    'nullable', // Required unless status is 0
                    'nullable',
                    'date_format:H:i',
                    'after:clock_in'
                ],
                'row_id' => 'nullable|exists:attendances,id',
            ], [
                'employee_id.required' => 'The employee field is required.',
                'employee_id.exists' => 'The employee does not exist.',
                'status.required' => 'The status field is required.',
                'status.integer' => 'The status must be an integer.',
                'date.required' => 'The date field is required.',
                'date.date' => 'The date must be in a valid format.',
                'date.unique' => 'Attendance for this employee on this date already exists.',
                'clock_in.required_unless' => 'The clock-in time is required unless the status is 0.',
                'clock_in.date_format' => 'The clock-in time must be in H:i format (e.g., 14:30).',
                'clock_out.required_unless' => 'The clock-out time is required unless the status is 0.',
                'clock_out.date_format' => 'The clock-out time must be in H:i format (e.g., 16:30).',
                'clock_out.after' => 'The clock-out time must be after the clock-in time.',
                'row_id.exists' => 'The selected attendance does not exist.',
            ]);

            // Extract row_id from validated data (nullable)
            $rowId = $validatedData['row_id'] ?? null;

            // Remove 'row_id' from the data array (we don't want to store this in the database)
            $data = Arr::except($validatedData, ['row_id']);

//            if ((int) $data['status'] !== 0) {
//                $employee = Employee::find($data['employee_id']);
//                $shift = $employee->shift;
//
//                if (!$shift) {
//                    // Return a success response
//                    return response()->json([
//                        'success' => false,
//                        'message' => "The selected employee does not have an assigned shift.",
//                    ]);
//                }
//
//                $clockIn = Carbon::createFromFormat('H:i:s', $data['clock_in'] . ':00');
//                $clockOut = Carbon::createFromFormat('H:i:s', $data['clock_out'] . ':00');
//
//                $shiftStart = Carbon::createFromFormat('H:i:s', $shift->start_time);
//                $shiftEnd = Carbon::createFromFormat('H:i:s', $shift->end_time);
//
//                if ($clockIn->lt($shiftStart) || $clockIn->gt($shiftEnd)) {
//                    return response()->json([
//                        'success' => false,
//                        'message' => 'Clock-in must be within shift hours (' . date('h:i A', strtotime($shift->start_time)) . ' - ' . date('h:i A', strtotime($shift->end_time)) . ').',
//                    ]);
//                }
//
//                if ($clockOut->lt($shiftStart) || $clockOut->gt($shiftEnd)) {
//                    return response()->json([
//                        'success' => false,
//                        'message' => 'Clock-out must be within shift hours (' . date('h:i A', strtotime($shift->start_time)) . ' - ' . date('h:i A', strtotime($shift->end_time)) . ').',
//                    ]);
//                }
//
//                $data['total_hours'] = $clockIn->diffInHours($clockOut);
//            } else {
//                $data['total_hours'] = 0;
//            }

            // Clock-out
            if(!empty($data['clock_in']) && !empty($data['clock_out'])) {
                $totalHours = Carbon::parse($data['clock_in'])->diffInHours($data['clock_out']);
                $data['total_hours'] = $totalHours;
            }
            $currentUser = auth()->user();

            $data['created_by'] = $currentUser->id;


            $lateMinutes = 0;
            $breakMinutes = 0;

            // Check for late minutes
            $employee = Employee::find($data['employee_id']);
            $shift = $employee->shift;
            $shiftStart = Carbon::createFromFormat('H:i:s', $shift->start_time);
            $shiftEnd = Carbon::createFromFormat('H:i:s', $shift->end_time);
            $clockIn = !empty($data['clock_in']) ? Carbon::createFromFormat('H:i:s', $data['clock_in'] . ':00') : null;
            $clockOut = !empty($data['clock_out']) ? Carbon::createFromFormat('H:i:s', $data['clock_out'] . ':00') : null;
            if ($clockIn && $clockIn->gt($shiftStart)) {
                $lateMinutes = $clockIn->diffInMinutes($shiftStart, true);
            }



            $data['late_time'] = $this->services->formatHoursAndMinutes($lateMinutes);

            DB::beginTransaction(); // Start the transaction

            try {
                if ($rowId) {
                    // Find and update existing row if 'row_id' is provided
                    $row = $this->_dbModel::findOrFail($rowId);
                    $row->update($data); // Update the record with the provided data

                    // Load associated clock history
                    $clockHistory = AttendanceClockHistory::where('attendance_id', $row->id)
                        ->orderBy('clock')
                        ->get();

                    $count = $clockHistory->count();

                    if ($count > 0) {
                        // Always update first record as clock-in
                        $first = $clockHistory->first();
                        $first->clock = $row->clock_in;
                        $first->extra_info = json_encode(['source' => $currentUser->name]);
                        $first->save();

                        // Handle clock_out
                        if (!empty($row->clock_out)) {
                            $last = $clockHistory->last();

                            // Determine if last entry is a clock-out (odd index)
                            if (($count - 1) % 2 === 1) {
                                // Last is clock-out → update it
                                $last->clock = $row->clock_out;
                                $last->extra_info = json_encode(['source' => $currentUser->name]);
                                $last->save();
                            } else {
                                // Last is clock-in → create a new clock-out
                                AttendanceClockHistory::create([
                                    'attendance_id' => $row->id,
                                    'clock' => $row->clock_out,
                                    'extra_info' => json_encode(['source' => $currentUser->name]),
                                ]);
                            }
                        }
                    }else {
                        // No history, create both clock_in and clock_out
                        if(!empty($row->clock_in)) {
                            AttendanceClockHistory::create([
                                'attendance_id' => $row->id,
                                'clock' => $row->clock_in,
                                'extra_info' => json_encode(['source' => $currentUser->name]),
                            ]);
                        }
                        if(!empty($row->clock_out)) {
                            AttendanceClockHistory::create([
                                'attendance_id' => $row->id,
                                'clock' => $row->clock_out,
                                'extra_info' => json_encode(['source' => $currentUser->name]),
                            ]);
                        }
                    }

                } else {
                    // Create a new row if 'row_id' is not provided
                    $attendance = $this->_dbModel::create($data); // Create new record

                    // Insert clock history (2 entries)
                    if(!empty($attendance->clock_in)) {
                        AttendanceClockHistory::create([
                            'attendance_id' => $attendance->id,
                            'clock' => $attendance->clock_in,
                            'extra_info' => json_encode(['source' => $currentUser->name]),
                        ]);
                    }
                    if(!empty($attendance->clock_out)) {
                        AttendanceClockHistory::create([
                            'attendance_id' => $attendance->id,
                            'clock' => $attendance->clock_out,
                            'extra_info' => json_encode(['source' => $currentUser->name]),
                        ]);
                    }
                }

                DB::commit(); // Commit the transaction if everything is successful

                // Return a success response
                return response()->json([
                    'success' => true,
                    'message' => $rowId ? "Record updated successfully" : "Record created successfully",
                ]);
            } catch (\Exception $exception) {
                DB::rollBack(); // Rollback the transaction if there is any error

                // Log the exception with request data and other relevant details for debugging
                \Log::error('Error saving record: ' . $exception->getMessage(), [
                    'request_data' => $request->all(),
                    'exception' => $exception,
                ]);

                // Return an error response with a message and a 500 status code
                return response()->json([
                    'error' => true,
                    'message' => 'There was an issue saving the record. Please try again.',
                ], 500);
            }
        }

        // Fallback for non-AJAX requests
        return redirect()->route("{$this->routeName}.list")
            ->with('success', 'Record updated successfully');


    }

    public function markAttendance(Request $request): mixed
    {
        if ($request->ajax()) {
            // Validation rules
            $validatedData = $request->validate([
                'employee_id' => 'required|exists:employees,id',
                'date' => 'required|date',
                'status' => 'required|integer',
                'clock_in' => 'nullable|date_format:H:i',  // Ensure correct time format
                'clock_out' => 'nullable|date_format:H:i|after_or_equal:clock_in',
            ], [
                'employee_id.required' => 'The employee field is required.',
                'employee_id.exists' => 'The employee does not exist.',
                'status.required' => 'The status field is required.',
                'status.integer' => 'The status must be an integer.',
                'date.required' => 'The date field is required.',
                'date.date' => 'The date must be in a valid format.',
                'clock_out.after_or_equal' => 'Clock-out time must be after clock-in time.',
            ]);

            // Get Employee Shift for clock
            $employee = Employee::findOrFail($validatedData['employee_id']);
            $shift = $employee->shift;
            if($shift){
                $validatedData['clock_in'] = $shift->start_time;
                $validatedData['clock_out'] = $shift->end_time;
            }

            // Calculate total hours if clock-in and clock-out are provided
            $totalHours = isset($validatedData['clock_in'], $validatedData['clock_out'])
                ? Carbon::parse($validatedData['clock_in'])->diffInHours(Carbon::parse($validatedData['clock_out']))
                : 0;

            $validatedData['total_hours'] = $totalHours;

            $currentUser = auth()->user();

            DB::beginTransaction();

            try {
                // **Create or Update Attendance Record**
                $attendance = $this->_dbModel::updateOrCreate(
                    [
                        'employee_id' => $validatedData['employee_id'],
                        'date' => $validatedData['date'],
                    ],
                    [
                        'status' => $validatedData['status'],
                        'clock_in' => $validatedData['status'] && $validatedData['clock_in'] ? $validatedData['clock_in'] : null,
                        'clock_out' => $validatedData['status'] && $validatedData['clock_out'] ? $validatedData['clock_out'] : null,
                        'total_hours' => $validatedData['status'] &&  $validatedData['total_hours'] ? $validatedData['total_hours'] : null,
                        'created_by' => $currentUser->id,
                    ]
                );

                // Insert clock history (2 entries)
                if($validatedData['status'] && !empty($attendance->clock_in)) {
                    AttendanceClockHistory::create([
                        'attendance_id' => $attendance->id,
                        'clock' => $attendance->clock_in,
                        'extra_info' => json_encode(['source' => $currentUser->name]),
                    ]);
                }
                if($validatedData['status'] && !empty($attendance->clock_out)) {
                    AttendanceClockHistory::create([
                        'attendance_id' => $attendance->id,
                        'clock' => $attendance->clock_out,
                        'extra_info' => json_encode(['source' => $currentUser->name]),
                    ]);
                }

                // Delete if not present
                if(empty($validatedData['status'])){
                    AttendanceClockHistory::where('attendance_id', $attendance->id)->delete();
                }

                DB::commit(); // Commit if successful

                return response()->json([
                    'success' => true,
                    'message' => "Attendance record saved successfully",
                    'data' => $attendance,
                ]);
            } catch (\Exception $exception) {
                DB::rollBack(); // Rollback on error

                \Log::error('Error saving attendance: ' . $exception->getMessage(), [
                    'request_data' => $request->all(),
                    'exception' => $exception,
                ]);

                return response()->json([
                    'error' => true,
                    'message' => 'Failed to save attendance record. Please try again.',
                ], 500);
            }
        }

        return redirect()->route("{$this->routeName}.list")
            ->with('success', 'Attendance record updated successfully');
    }


    public function markClockInOut(Request $request): mixed
    {

            DB::beginTransaction();
            try {
                $currentUser = auth()->user();
                if(!$currentUser) {
                    return redirect()->route("login")
                        ->with('error', 'Please login first');
                }
                $employee = $currentUser->employee;
                $date = Carbon::now();
                $clock = $date->copy()->toTimeString();
                $attendance = Attendance::where('employee_id', $employee->id)
                    ->whereDate('date', $date)
                    ->first();

                // **Create or Update Attendance Record**
                if(!$attendance) {
                    $attendance = $this->_dbModel::create(
                        [
                            'employee_id' => $employee->id,
                            'date' => $date->copy()->toDateString(),
                            'status' => 1,
                            'clock_in' => $clock,
                            'clock_out' => null,
                            'total_hours' => null,
                            'created_by' => $currentUser->id,
                        ]
                    );
                }
                // Insert clock history
                AttendanceClockHistory::create([
                    'attendance_id' => $attendance->id,
                    'clock' => $clock,
                    'extra_info' => json_encode(['source' => $currentUser->name]),
                ]);

                DB::commit(); // Commit if successful
                if ($request->ajax()) {
                    return response()->json([
                        'success' => true,
                        'message' => "Attendance record saved successfully",
                        'data' => $attendance,
                    ]);
                }else {
                    return redirect()->route("{$this->routeName}.list")
                        ->with('success', 'Attendance record saved successfully');
                }

            } catch (\Exception $exception) {
                DB::rollBack(); // Rollback on error

                \Log::error('Error saving attendance: ' . $exception->getMessage(), [
                    'request_data' => $request->all(),
                    'exception' => $exception,
                ]);
                if ($request->ajax()) {
                    return response()->json([
                        'error' => true,
                        'message' => 'Failed to save attendance record. Please try again.',
                    ], 500);
                }else {
                    return redirect()->route("{$this->routeName}.list")
                        ->with('error', 'Failed to save attendance record. Please try again.');
                }
            }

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
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create(): View
    {
        $pageTitle = "Mark Attendance";
        $routeStore = route("{$this->routeName}.store");
        $isUpdate = false;
        $routeBackToList = route("{$this->routeName}.list");
        return view("pages.{$this->viewName}.create", compact('pageTitle', 'routeStore', 'routeBackToList', 'isUpdate'));
    }

    public function monthlyCreate(Request $request): View
    {
        $pageTitle = "Generate Monthly Attendance";
        $routeStore = route("{$this->routeName}.generate.monthly");
        $routeBackToList = route("{$this->routeName}.list");
        $isUpdate = false;
        $shifts = $this->employeeServices->getShiftsByRegionId($this->employeeServices->getCurrentUserRegionId());
        // Departments
        $departments = Department::orderBy('name')->get();
        $groupedDepartments = $this->formatValuesForSelect($departments);
        $positions = Position::where('status', 1)->get();
        $roles = Role::all();
        //$employees = Employee::with('fields')->where('status', 1)->orderBy('employment_id')->get();
        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);
        if($isAdmin){
            $employees = Employee::whereNotIn('status', [0])->orderBy('employment_id')->get();
        }else{
            $currentRegion = $this->employeeServices->getCurrentUserRegionId();
            $employees = $this->employeeServices->getEmployeesByRegion($currentRegion);
            $employees->where('status', 1);
        }
        $markStatus = route("{$this->routeName}.mark");
        return view("pages.{$this->viewName}.create-monthly",
            compact(
                'pageTitle',
                'routeStore',
                'groupedDepartments',
                'positions',
                'roles',
                'employees',
                'shifts',
                'markStatus',
                'routeBackToList',
                'isUpdate'));

    }

    public function generateMonthly(Request $request)
    {
        $dateRange = $request->input('date');
        $fields = $request->except('_token', 'date');

        // Validate and parse the date range
        if (empty($dateRange) || !strpos($dateRange, '-')) {
            return response()->json(['error' => 'Invalid date range provided.'], 400);
        }

        $parseDates = explode('-', $dateRange);
        $startDate = trim($parseDates[0]);
        $endDate = trim($parseDates[1]);

        // Check if both start and end dates are valid
        try {
            $startDate = Carbon::createFromFormat('m/d/Y', $startDate);
            $endDate = Carbon::createFromFormat('m/d/Y', $endDate);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid date format. Please use mm/dd/yyyy.'], 400);
        }

        // Ensure the end date is not in the future
        $endDate = min($endDate, Carbon::now());


        // Generate all days between start and end dates
        $days = [];
        while ($startDate <= $endDate) {
            $days[] = $startDate->format('Y-m-d');  // Store in Y-m-d format
            $startDate->addDay();
        }
        // Validate if $days array is populated
        if (empty($days)) {
            return response()->json(['error' => 'No valid days in the date range.'], 400);
        }

        $startDate = $days[0];
        $endDate = end($days);

        // Statuses ['Absent', 'Present', 'On Leave', 'WFH'];

        $statuses = $this->publicFunctions->getAttendanceStatuses();
        $statusesClasses = $this->publicFunctions->getAttendanceStatusesClasses();

        $leaveTypes = LeaveTypes::all();
        foreach ($leaveTypes as $leaveType) {
            $statuses[$leaveType->short_name] = $leaveType->short_name;
            $statusesClasses[$leaveType->short_name] = 'light';
        }

        // Get the region if not existes then get ID for the current user
        $regionId = $fields['region_id'] ?? $this->employeeServices->getCurrentUserRegionId();

        // Query the employees with necessary conditions, checking employee_meta table for filters
        $employeesQuery = Employee::with('fields', 'leaves', 'attendances')  // assuming `fields` is the relationship with `employee_meta`
        ->whereHas('fields', function ($query) use ($regionId) {
            $query->where('meta_key', 'region_id')
                ->where('meta_value', $regionId);
        });

        // Apply filters if available in employee_meta
        if (!empty($fields['employee_id'])) {
            $employeesQuery->whereIn('id', $fields['employee_id']);
        }
        if (!empty($fields['position_id'])) {
            $employeesQuery->whereHas('fields', function ($query) use ($fields) {
                $query->where('meta_key', 'position_id')
                    ->whereIn('meta_value', $fields['position_id']);
            });
        }
        if (!empty($fields['department_id'])) {
            $employeesQuery->whereHas('fields', function ($query) use ($fields) {
                $query->where('meta_key', 'department_id')
                    ->whereIn('meta_value', $fields['department_id']);
            });
        }

        // Get the filtered employees
        $employees = $employeesQuery->get();

        // Get public holidays and weekly holidays
        $holidays = Holiday::all();


        // Add existing attendance and applied leave into each employee record
        foreach ($employees as $employee) {
            $employee->attendancesArr = collect(); // Use collection to store attendance statuses
            foreach ($days as $day) {
                if (Carbon::parse($day)->isFuture()) {
                    continue;  // Skip future dates
                }

                // Check if attendance exists for the current day
                $attendance = $employee->attendances->Where('date', $day)->first();
                if ($attendance) {
                    $status = array_key_exists($attendance->status, $statuses)
                        ? $attendance->status
                        : 2;

                    $employee->attendancesArr->put($day, $status);
                } else {
                    // Check if the employee has an approved leave for the current day
                    $leave = $employee->leaves
                        ->where('status', 'approved') // Ensure leave is approved
                        ->first(function ($leave) use ($day) {
                            return $leave->start_date <= $day && $leave->end_date >= $day;
                        });

                    if ($leave) {
                        $status = $leave->leaveType->short_name
                            ?? ($leave->leaveType->wfh ? 3 : 2);
                        $employee->attendancesArr->put($day, $status);
                    } else {
                        $holiday = $holidays->first(function ($holiday) use ($day) {
                            return $holiday->start_date <= $day && $holiday->end_date >= $day;
                        });

                        $isWeekend = Carbon::parse($day)->isWeekend();

                        // Parse employee working days from meta_fields
                        $workingDays = isset($employee->meta_fields['working_days'])
                            ? json_decode($employee->meta_fields['working_days'], true)
                            : [1, 2, 3, 4, 5]; // Default Mon–Fri

                        // Skip if the current day is not a working day
                        $dayOfWeek = Carbon::parse($day)->dayOfWeek; // 0 (Sunday) to 6 (Saturday)
                        $isNotWorkingDay = false;
                        if (!in_array($dayOfWeek, $workingDays)) {
                            $isNotWorkingDay = true;
                        }

                        if($isNotWorkingDay){
                            $employee->attendancesArr->put($day, 6); // Not a working day
                        }else if ($isWeekend) {
                            $employee->attendancesArr->put($day, 5); // Weekend
                        } else if ($holiday) {
                            $employee->attendancesArr->put($day, 4); // Holiday
                        } else {
                            $employee->attendancesArr->put($day, null); // No data
                        }
                    }
                }
            }
        }

//        Log::info(print_r($employees, true));

        $canEdit =  auth()->user()->can(self::EDIT_PERMISSION);

        // Prepare data for the view
        $data = [
            "employees" => $employees,
            "dates" => $days,
            "canEdit" => $canEdit,
            "statuses" => $statuses,
            "statusesClasses" => $statusesClasses
        ];

        return response()->json([
            'success' => true,
            'html' => view("pages.{$this->viewName}.generate", $data)->render(),
        ], 200);
    }




    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return Response
     */
    public function store(Request $request)
    {
        $employee = Employee::findOrFail($request->employee_id);
        $date = Carbon::today()->toDateString();

        $attendance = $this->_dbModel::where('employee_id', $employee->id)->where('date', $date)->first();
        $userId = Auth::check() ? Auth::id() : null;
        if (!$attendance) {
            // Clock-in
            $this->_dbModel::create([
                'employee_id' => $employee->id,
                'date' => $date,
                'clock_in' => now(),
                'created_by' => $userId,
            ]);
            return response()->json(['message' => 'Clock-in recorded'], 200);
        } else {
            // Clock-out
            $clockOutTime = now();
            $totalHours = Carbon::parse($attendance->clock_in)->diffInHours($clockOutTime);

            $attendance->update([
                'clock_out' => $clockOutTime,
                'created_by' => $userId,
                'total_hours' => $totalHours
            ]);
            return response()->json(['message' => 'Clock-out recorded'], 200);
        }

    }


    public function show(Attendance $attendance): View
    {
        return view("pages.{$this->viewName}.show",compact('attendance'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param $id
     * @return View
     */
    public function edit($id): View
    {
        $pageTitle = "Edit Attendance";
        $row = $this->_dbModel::find(trim($id));
        $isUpdate = true;
        $routeStore = route("{$this->routeName}.update", $row->id);
        $routeBackToList = route("{$this->routeName}.list");
        return view("pages.{$this->viewName}.create",compact('pageTitle', 'row', 'routeStore', 'routeBackToList', 'isUpdate'));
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

        $row = $this->_dbModel::findOrFail($id);

        $row->update($request->all());

        return redirect()->route("{$this->routeName}.list")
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
        return redirect()->route("{$this->routeName}.list")
            ->with('success','Record deleted successfully');
    }
}
