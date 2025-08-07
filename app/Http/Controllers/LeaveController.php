<?php

namespace App\Http\Controllers;

use App\Http\Services\PublicFunctions;
use App\Models\Employee;
use App\Models\Leave;
use App\Models\LeaveApproval;
use App\Models\LeaveAttachments;
use App\Models\LeaveBalance;
use App\Models\LeaveTypes;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Yajra\DataTables\Facades\DataTables;
use App\Http\Services\EmployeeServices;

class LeaveController extends Controller
{
    const PERMISSION_NAME = 'leave';
    const ROUTE_NAME = 'leave';
    const VIEW_NAME = 'leave';
    const ADD_PERMISSION = self::PERMISSION_NAME . '-create';
    const EDIT_PERMISSION = self::PERMISSION_NAME . '-edit';
    const VIEW_PERMISSION = self::PERMISSION_NAME . '-view';
    const LIST_PERMISSION = self::PERMISSION_NAME . '-list';
    const DELETE_PERMISSION = self::PERMISSION_NAME . '-delete';
    const APPROVE_PERMISSION = self::PERMISSION_NAME . '-approve';
    const REJECT_PERMISSION = self::PERMISSION_NAME . '-reject';
    const ADD_OTHER_PERMISSION = self::PERMISSION_NAME . '-create-other';
    const EDIT_OTHER_PERMISSION = self::PERMISSION_NAME . '-edit-other';
    const VIEW_OTHER_PERMISSION = self::PERMISSION_NAME . '-view-other';
    const LIST_OTHER_PERMISSION = self::PERMISSION_NAME . '-list-other';
    const DELETE_OTHER_PERMISSION = self::PERMISSION_NAME . '-delete-other';
    const CANCEL_PERMISSION = self::PERMISSION_NAME . '-cancel';
    const NOTIFICATION_AFTER_APPROVAL_PERMISSION = self::PERMISSION_NAME . '-notification-after-approval';
    const NOTIFICATION_FIRST_APPROVAL_PERMISSION = self::PERMISSION_NAME . '-notification-first-approval';
    const NOTIFICATION_AFTER_FIRST_APPROVAL_PERMISSION = self::PERMISSION_NAME . '-notification-after-first-approval';

    /**
     * @var Leave
     */
    protected Leave $_dbModel;


    /**
     * @var
     */
    protected string $viewName;

    /**
     * @var
     */
    protected string $routeName;

    protected EmployeeServices $employeeServices;

    protected PublicFunctions $publicFunctions;


    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    function __construct(Leave $leave, EmployeeServices $employeeServices, PublicFunctions $publicFunctions)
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
        $this->_dbModel = $leave;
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
    public function index(Request $request): View
    {
        $user  = auth()->user();
        $currentEmployee  = $user->employee;
        $permissionOtherList = self::LIST_OTHER_PERMISSION;
        $permissionCreate = self::ADD_PERMISSION;
        $permissionOtherCreate = self::ADD_OTHER_PERMISSION;
        $permissionEdit = self::EDIT_PERMISSION;
        $permissionOtherEdit = self::EDIT_OTHER_PERMISSION;
        $permissionDelete = self::DELETE_PERMISSION;
        $permissionOtherDelete = self::DELETE_OTHER_PERMISSION;
        $permissionApprove = self::APPROVE_PERMISSION;
        $permissionReject = self::REJECT_PERMISSION;
        $permissionCancel = self::CANCEL_PERMISSION;

        $routeCreate = route("{$this->routeName}.create");
        $routeDeleteAttachment = route("{$this->routeName}.attachment.destroy", ["attachment_id"]);
        $routeGetData = route("{$this->routeName}.data");
        $routeCheckBalance = route("{$this->routeName}.check.balance");
        $routeSave = route("{$this->routeName}.save.data");
        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);

        $isSelf = !(($isAdmin === true || $user->can($permissionOtherList) === true));
        $currentRegion = $this->employeeServices->getCurrentUserRegionId();

        if($isAdmin){
            $employees = Employee::whereNotIn('status', [0])->orderBy('employment_id')->get();
        }else{
            $employeesQuery = $this->employeeServices->getEmployeesByRegionQuery($currentRegion)
                ->whereNotIn('status', [0]);
            if($isSelf){
               $employeesQuery->where('id', $currentEmployee->id);
            }
            $employees = $employeesQuery->orderBy('employment_id')->get();
        }

        $newForm = $request['actionForm'] ?? '';


        //$types = LeaveTypes::where('status', 1)->orderBy('name')->get();

        $types = LeaveTypes::with(['conditions.regions']) // eager load nested relations
            ->where('status', 1)
            ->orderBy('name')
            ->get();

        $pageTitle = "Leave";
        $dashboardType = $request->cookie('dashboardType');
        $pageDescription = "Manage your time off efficiently. Check leave balances, view department absence calendars, and stay informed about public holidays across all office locations.";
        if($dashboardType === 'manager') {
            $pageDescription = "View, approve, cancel, or edit leave requests. Submit leave on behalf of others and manage regional holidays with ease.";
        }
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
                'employees',
                'types',
                'pageTitle',
                'pageDescription',
                'routeDeleteAttachment',
                'routeCheckBalance',
                'isSelf',
                'isAdmin',
                'newForm',
                'currentEmployee',
                'currentRegion'
            )
        );
    }




    /**
     * Fetch users data for DataTable.
     *
     * @param Request $request
     * @return mixed
     */
    public function getAjaxData(Request $request)
    {
        try {
            //if ($request->ajax()) {

            $user  = auth()->user();
            $currentEmployeeId  = $user->employee_id;

            $permissionOtherList = self::LIST_OTHER_PERMISSION;
            $permissionEdit = self::EDIT_PERMISSION;
            $permissionOtherEdit = self::EDIT_OTHER_PERMISSION;
            $permissionDelete = self::DELETE_PERMISSION;
            $permissionOtherDelete = self::DELETE_OTHER_PERMISSION;
            $permissionApprove = self::APPROVE_PERMISSION;
            $permissionReject = self::REJECT_PERMISSION;
            $permissionCancel = self::CANCEL_PERMISSION;

            // Check if the user has the required permission
            $userHasPermission = $user->can($permissionApprove) || $user->can($permissionReject);
            $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);
            $canEdit =  $user->can($permissionEdit);
            $canEditOther =  $user->can($permissionOtherEdit);
            $canDelete =  $user->can($permissionDelete);
            $canDeleteOther =  $user->can($permissionOtherDelete);
            $canCancel =  $user->can($permissionCancel);
            if($isAdmin) {
                $rows = $this->_dbModel::with(['employee', 'leaveType', 'attachments', 'approvals'])->orderBy('submit_date', 'DESC')->get();
            }elseif($user->can($permissionOtherList)){
                $currentRegion = $this->employeeServices->getCurrentUserRegionId();
                $currentRegionEmployees = $this->employeeServices->getEmployeesByRegionQuery($currentRegion)
                    ->whereNotIn('status', [0])
                    ->pluck('id')
                    ->toArray();
                $rows = $this->_dbModel::with(['employee', 'leaveType', 'attachments', 'approvals'])->whereIn('employee_id', $currentRegionEmployees)->orderBy('submit_date', 'DESC')->get();
            }else{
                $rows = $this->_dbModel::with(['employee', 'leaveType', 'attachments', 'approvals'])->where('employee_id', $user->employee_id)->orderBy('submit_date', 'DESC')->get();
            }
            return DataTables::of($rows)
                ->addIndexColumn() // Automatically adds a serial number column
                ->addColumn('employee_id', function ($row) {
                    if( !empty($row->employee->meta_fields['profile_image']) ):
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
                ->addColumn('type', function ($row) {
                    $tip = '';
                    if(!empty($row->reason))
                    $tip = '<a href="#" class="ms-2" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-title="' . $row->reason . '">
                                                    <i class="fa fa-info-circle text-info"></i>
                                                </a>';
                    return '<div class="d-flex align-items-center">
                                                <p class="fs-14 fw-medium d-flex align-items-center mb-0">' . $row->leaveType->name .'</p>
                                                '.$tip.'
                                            </div>';
                })
                ->addColumn('from', function ($row) {
                    return date('d M Y', strtotime($row->start_date));
                })
                ->addColumn('to', function ($row) {
                    return date('d M Y', strtotime($row->end_date));
                })
                ->addColumn('days', function ($row) {
                    // Calculate requested leave days
                    $requestedDays = Carbon::createFromFormat('Y-m-d', $row->start_date)
                            ->diffInDays(Carbon::createFromFormat('Y-m-d', $row->end_date)) + 1;
                    return $requestedDays > 1 ? $requestedDays . ' Days' : $requestedDays . ' Day';
                })
                ->addColumn('status', function ($row) {
                    // check if request date is already past
                    $endDate = Carbon::createFromFormat('Y-m-d H:i:s', $row->end_date . ' 23:59:59');
                    $today = now();

                    if($row->status == 'approved') {
                        return '<span class="badge bg-success">'.ucfirst($row->status).'</span>';
                    }else if($row->status == 'rejected') {
                        return '<span class="badge bg-danger">'.ucfirst($row->status).'</span>';
                    }else if($row->status == 'pending' && $today > $endDate) {
                        return '<span class="badge bg-danger">Expired</span>';
                    }else if($row->status == 'canceled') {
                        return '<span class="badge bg-warning">Canceled</span>';
                    }else{
                        $statuses = [];
                        $byText = __('By');
                        foreach ($row->approvals as $approval){
                            $statusClass = 'bg-warning';
                            if($approval->status == 'approved') {
                                $statusClass = 'bg-success';
                            }
                            if($approval->status == 'rejected') {
                                $statusClass = 'bg-danger';
                            }
                            $statuses[] = '<span class="badge '.$statusClass.'">'.ucfirst($approval->status) . ' by ' . $approval->user?->employee?->position?->name .'</span>';
                        }

                        return implode(' ', $statuses);
                    }
                })

                ->addColumn('balance', function ($row) {
                    $startDate = $row->start_date;
                    $today  = now();
                    if($row->status == 'pending' || $startDate > $today) {
                        $startDate = $today;
                    }

                    if(strpos(strtolower($row->leaveType->name), 'annual') !== false || $row->leaveType->short_name === 'AL')
                        $checkEligibility = $this->employeeServices->annualLeaveBalance($row->employee, $row->leaveType, false,  $startDate);
                    else if($row->leaveType->name === 'WFH'  || $row->leaveType->short_name === 'WFH' || strtolower(str_replace(' ', '', $row->leaveType->name)) === 'workfromhome')
                        $checkEligibility = ['status' => true, 'balance' => 0, 'taken' => 0];
                    else if(empty($row->leaveType->allocation)){
                        $checkEligibility = ['status' => true, 'balance' => 'Unlimited', 'taken' => 0];
                    }else
                        $checkEligibility = $this->employeeServices->sickLeaveBalance($row->employee, $row->leaveType, false, $startDate, $row->end_date);

                    if(!empty($checkEligibility) && $checkEligibility['status']) {
                            $balance = $checkEligibility['balance'];
                            $balanceText = __('days');
                            if(isset($checkEligibility['remaining_full_pay_days']) && $checkEligibility['remaining_full_pay_days']) {
                                $balance = $checkEligibility['remaining_full_pay_days'];
                                $balanceText = __('days');
                            }else  if(isset($checkEligibility['remaining_half_pay_days']) && $checkEligibility['remaining_half_pay_days']) {
                                $balance = $checkEligibility['remaining_half_pay_days'];
                                $balanceText = __('Half pay days');
                            }else  if(isset($checkEligibility['remaining_no_pay_days']) && $checkEligibility['remaining_no_pay_days']) {
                                $balance = $checkEligibility['remaining_no_pay_days'];
                                $balanceText = __('No pay days');
                            }


                            return $balance . ' ' . $balanceText;
                    }
                })

                ->addColumn('submit_date', function ($row) {
                    return date('d M Y', strtotime($row->submit_date));
                })
                ->addColumn('attachments', function ($row) {
                    $actions = '';
                    if($row->attachments) {
                        foreach ($row->attachments as $attachment) {
                            if ( $attachment ) {
                                $actions .= '<a href="' . URL::signedRoute('secure.image.preview.direct', ['path' => encrypt($attachment->path)]) . '"
                                    target="_blank"
                                    class="btn btn-success-soft btn-sm me-1"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="top"
                                    title="View attachment">
                                        <i class="fa fa-eye"></i>
                                </a>';
                            }
                        }

                        return $actions;
                    }
                })

                ->addColumn('action', function ($row) use(
                    $user, $currentEmployeeId, $permissionOtherList, $permissionEdit,
                    $permissionOtherEdit, $permissionDelete, $permissionOtherDelete, $permissionApprove, $permissionReject, $userHasPermission,
                    $canEdit, $canDelete, $canEditOther, $canDeleteOther, $permissionCancel, $canCancel, $isAdmin
                ) {
                    $actions = '';

                    // No actions for disabled employees
                    if(!$row->employee->status) return $actions;

                    // Convert to Carbon dates
                    $startDate = Carbon::parse($row->start_date);
                    $endDate = Carbon::parse($row->end_date);

                    // Calculate days difference
                    $daysDifference = $startDate->diffInDays($endDate) + 1;

                    $files = [];
                    if(!empty($row->attachments)){
                        foreach ($row->attachments as $file){
                            $files[] = [
                                'id' => $file->id,
                                'filename' => $file->filename,
                                'path' => URL::signedRoute('secure.image.preview.direct', ['path' => encrypt($file->path)]),
                                'filetype' => pathinfo($file->filename, PATHINFO_EXTENSION)
                            ];
                        }
                    }

                    $approvals = $row->approvals->where('approver_id', $user->id);

                    // Check if the user is in the approval list and has a pending approval
                    $userCanApprove = $approvals->isNotEmpty() && $approvals->where('status', 'pending')->isNotEmpty();
                    $canApprove = $user->can($permissionApprove) ?: 0;
                    $canReject = $user->can($permissionReject) ?: 0;


                    if ($userHasPermission && $userCanApprove && $row->status === 'pending') {
                        $actions .= '<button data-route="' . route("{$this->routeName}.change.status", $row->id) . '"
                            data-csrf="' . csrf_token() . '"
                            class="btn btn-success-soft btn-sm me-1 mb-1 leave-approval-confirm"
                            data-user-name="' . $user->name .'"
                            data-approval-id="' . $approvals->first()->id .'"
                            data-bs-toggle="tooltip"
                            data-bs-approved-permission="'. $canApprove .'"
                            data-bs-reject-permission="'. $canReject .'"
                            data-bs-placement="top"
                            title="Approve/Reject">
                                <i class="fa fa-check"></i>
                        </button>';
                    }



                    if ( ($isAdmin || ($canCancel && $row->employee_id == $currentEmployeeId )) && $row->status === 'pending' ) {
                        $actions .= '<button data-route="' . route("{$this->routeName}.cancel", $row->id) . '"
                                data-csrf="' . csrf_token() . '"
                                class="btn btn-warning-soft btn-sm me-1 mb-1 cancel-application"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Cancel">
                            <i class="fa fa-times-circle"></i>
                        </button>';
                    }

                    if ( ($isAdmin || $canEditOther || ($canEdit && $row->employee_id == $currentEmployeeId)) && $row->status === 'pending') {
                        $actions .= '<a href="' . route("{$this->routeName}.edit", $row->id) . '"
                            class="btn btn-primary-soft btn-sm me-1 mb-1"
                            data-bs-toggle="modal" data-bs-target="#addEditFormModal"
                            data-bs-row-id="' . $row->id . '"
                            data-bs-from="' . e($row->start_date) . '"
                            data-bs-to="' . e($row->end_date) . '"
                            data-bs-reason="' . e($row->reason) . '"
                            data-bs-duration="' . e($row->duration) . '"
                            data-bs-days="' . $daysDifference . '"
                            data-bs-type="' . e($row->leave_type_id) . '"
                            data-bs-attachments="' . e(json_encode($files)) . '"
                            data-bs-employee="' . e($row->employee_id) . '">
                                <i class="fa fa-edit"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="top"
                                    title="Edit">

                                </i>
                        </a>';
                    }

                    if ( ($canDeleteOther || ( $canDelete && $row->employee_id == $currentEmployeeId ) ) && $row->status === 'pending') {
                        $actions .= '<button data-route="' . route("{$this->routeName}.destroy", $row->id) . '"
                                data-csrf="' . csrf_token() . '"
                                class="btn btn-danger-soft btn-sm me-1 mb-1 delete-confirm"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Delete">
                            <i class="fa fa-trash"></i>
                        </button>';
                    }

                    return $actions;
                })
                ->rawColumns(['action', 'employee_id', 'type', 'status', 'attachments']) // Allow raw HTML in action column
                ->make(true);
           // }
        } catch (\Throwable $e) {
            \Log::error('getActivities error: ' . $e->getMessage(), [
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            return response()->json([
                'error' => 'An error occurred while loading activities.'
            ], 500);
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
            $validatedData = $request->validate([
                'employee_id' => 'required|exists:employees,id',
                'leave_type_id' => 'required|exists:leave_types,id',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
                'duration' => 'required|in:full_day,first_half,second_half',
                'reason' => 'nullable|string|max:500',
                'row_id' => 'nullable|exists:leaves,id', // Validate if exists in the database

                // Attachments validation
                'attachments' => 'nullable|array', // Ensure attachments is an array
                'attachments.*' => 'file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048', // Each file must be a valid type and max 2MB
            ]);

            // Extract row_id (this is handled by validation already)
            $rowId = $validatedData['row_id'] ?? null;

            $data = Arr::except($validatedData, ['row_id']); // Remove
            $data['submit_date'] = Carbon::today();

            $employee_id = $data['employee_id'];
            // Check eligibility
            $employee = Employee::find($employee_id);


            $leaveType = LeaveTypes::with('conditions')->find($data['leave_type_id']);

            $checkEligibility = $this->employeeServices->canApplyForLeave($employee, $leaveType, $data['start_date'], $data['end_date']);

            if($checkEligibility && !$checkEligibility['status']){
                // Return error response with a message
                return response()->json([
                    'error' => true,
                    'message' => $checkEligibility['message'],
                ], 200);
            }

            try {
                if ($rowId) {
                    // Find and update existing row, handle the case if row does not exist
                    $row = $this->_dbModel::findOrFail($rowId);
                    $row->update($data);
                } else {
                    $row = $this->_dbModel::create($data);

                    // Create todos if medical certificate required
                    if($leaveType->conditions->first()?->medical_certificate_required) {
                        $this->employeeServices->createTodo([
                            'question' => "Upload your medical certificate",
                            'user' => $employee->user,
                            'display' => 'dashboard',
                        ]);
                    }

                    $regionEmployees = $this->employeeServices->getEmployeesByRegion($employee->region_id);
                    $notifiers = [];

                    if (!empty($employee->meta_fields['report_to'])) {
                        $reportedEmployeeAsManager = $this->employeeServices->getEmployeeById($employee->meta_fields['report_to']);
                        $reportedUser = $reportedEmployeeAsManager->user;
                        if ($reportedUser->can(self::NOTIFICATION_FIRST_APPROVAL_PERMISSION)) {
                            $notifiers[] = $reportedUser;
                        }
                        LeaveApproval::updateOrCreate(
                            [
                                'leave_id' => $row->id,
                                'approver_id' => $reportedUser->id,
                            ],
                            [
                                'status' => 'pending'
                            ]
                        );
                        //}
                    }

                    foreach ($regionEmployees as $approver){
                        if(!$approver->status) continue;
                        $user = $approver->user;
                        if($user && $user->can(self::APPROVE_PERMISSION))  {
                            LeaveApproval::updateOrCreate(
                                [
                                    'leave_id' => $row->id,
                                    'approver_id' => $user->id,
                                ],
                                [
                                    'status' => 'pending'
                                ]
                            );

                        }
                    }

                    // Send Notification
                    /**
                     * send notification to Hr and Managers
                     */

                    if (!empty($notifiers)) {

                        $this->sendNotificationToManagers($row, $notifiers);
                    }


                }

                if ($request->hasFile('attachments')) {
//                    $reportSubmissionTime = Carbon::now()->diffInDays($sickLeaveRequest->submitted_at);
//                    if ($reportSubmissionTime > $sickLeaveCondition->report_within_days) {
//                        return response()->json(['error' => 'Medical report submission is late'], 400);
//                    }
                    foreach ($request->file('attachments') as $file) {
                        $filename = time() . '_' . $file->getClientOriginalName(); // Unique filename
                        $path = $file->storeAs('uploads/employees/leave/attachments', $filename);

                        $files= [
                            'leave_id' => $row->id,
                            'filename' => $file->getClientOriginalName(),
                            'path' => $path,
                            'filetype' => $file->getClientMimeType(),
                        ];
                        LeaveAttachments::create($files);
                    }
                }

                // Return a success response with a custom message
                return response()->json([
                    'success' => true,
                    'message' => $rowId ? "Record updated successfully" : 'Record created successfully',
                ]);

            } catch (\Exception $exception) {
                // Log the exception to the log file
                \Log::error('Error saving record: ' . $exception->getMessage(), [
                    'request_data' => $request->all(),
                    'exception' => $exception,
                ]);

                // Return error response with a message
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

    public function approvedOrReject(Request $request, $id)
    {
        $user  = auth()->user();
        $data = $request->except('_token');
        Log::info('Id: ' . $id);
        $leave = $this->_dbModel::findOrFail($id);
        Log::info('Leave Id: ' . $leave->id);
        Log::info('Leave Id: ' . $leave->employee_id);
        Log::info('Leave Id: ' . $leave->employee->id);
        $approval = LeaveApproval::findOrFail($data['approval_id']);

        $startDate = $leave->start_date;
        $endDate = $leave->end_date;



        // Check if the leave request and approval are valid
        if ($leave->status !== 'pending' || $approval->status !== 'pending' || $approval->approver_id !== $user->id) {
            return response()->json([
                'error' => 'The given request is already approved/rejected',
            ], 423);
        }

        // Check user permissions
        $canApprove = $user->can(self::APPROVE_PERMISSION);
        $canReject = $user->can(self::REJECT_PERMISSION);

        if (($data['status'] === 'approved' && !$canApprove) || ($data['status'] === 'rejected' && !$canReject)) {
            return response()->json([
                'error' => __("You don't have sufficient permission to do this action!"),
            ], 200);
        }

        // Update approval status
        $approval->update([
            'status' => $data['status'],
            'comments' => $data['reason'] ?? null,
        ]);

        // Get all approval records for the leave request
        $approvals = LeaveApproval::where('leave_id', $leave->id)->get();

        $countApproved = $approvals->where('status', 'approved')->count();
        $countRejected = $approvals->where('status', 'rejected')->count();

        // **Exclude approvals from Super user when counting pending approvals**
        $countPending = $approvals->where('status', 'pending')->count();

        if ($countPending === 0) {
            // If any of the approver can reject the application make the main request rejected
            if ($countRejected > 0) {
                $leave->update(['status' => 'rejected']);
            } elseif ($countApproved > 0) {
                $checkEligibility = $this->employeeServices->approveLeave($leave);

                if (!empty($checkEligibility) && !$checkEligibility['status']) {
                    return response()->json([
                        'error' => $checkEligibility['message'],
                    ], 200);
                }
            }
        }

        if($countPending && !$countRejected){
            $pendingManager = $approvals->where('status', 'pending')->first();
            $managerNotifiers = [];
            if ($pendingManager) {
                $approverUser = $pendingManager->user;
                if ($approverUser->can(self::NOTIFICATION_AFTER_FIRST_APPROVAL_PERMISSION)) {
                    $managerNotifiers[] = $approverUser;
                }
            }

            $this->sendNotificationToManagers($leave, $managerNotifiers, $data['status'], 'after-first');
        }

        $notifiers[] = $leave->employee?->user;

        // Send Notification
        /**
         * send notification to Employee
         */

        if (!empty($notifiers)) {

            foreach ($notifiers as $receiver) {
                // Stop if no permission
                if (!empty($receiver) && $receiver->can(self::NOTIFICATION_AFTER_APPROVAL_PERMISSION)) {
                    $approver = auth()->user()->employee->position->name;
                    $notificationData = [];
                    $notificationData[] = "<h2 class=\"card-title\">Dear {$receiver->name},</h2>";
                    $notificationData[] = "<h4 class=\"card-text card-subtitle mb-2 text-muted\">Leave requested for {$leave->leaveType->name} has been <span style='color: #0d6efd;'>{$data['status']}</span> by {$approver}.</h4>";
                    if (!empty($data['reason'])) {
                        $notificationData[] = "<p class=\"card-text\"><strong>Reason:</strong> " . $approval->comments . "</p>";
                    }

                    $url = route("{$this->routeName}.view", $leave->id);
                    $notificationData[] = '<p>&nbsp;</p><p class="card-text"><a class="btn btn-primary" href="' . $url . '">Click here to view the request details.</a></p>';
                    $this->publicFunctions->createNotification([
                        'title' => "Leave requested for {$leave->leaveType->name} has been {$data['status']} by {$approver}",
                        'type' => 'alert',
                        'content' => implode('', $notificationData),
                        'timestamp' => now(),
                        'user' => $receiver->name,
                        'user_email' => $receiver->email,
                        'actions' => []
                    ]);

                    $notificationData = ['content' => implode('', $notificationData)];
                    $this->publicFunctions->sendNotification($receiver->email, "Leave requested for {$leave->leaveType->name} has been {$data['status']} by {$approver}", $notificationData);
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Request updated successfully",
        ]);
    }

    protected function sendNotificationToManagers($leave, $notifiers, $status = '', $after_first = null){
        if(empty($notifiers)) return;
        $currentUser = auth()->user();
        foreach ($notifiers as $receiver) {
            if(!$receiver) continue;
            // Calculate requested leave days
            $requestedDays = Carbon::createFromFormat('Y-m-d', $leave->start_date)
                    ->diffInDays(Carbon::createFromFormat('Y-m-d', $leave->end_date)) + 1;

            $notificationData = [];
            $notificationData[] = "<h2 class=\"card-title\">Dear {$receiver->name},</h2>";
            $firstMessage = "A new <span style='color: #0d6efd;'>{$leave->leaveType->name}</span> request has been added.";
            if($after_first){
                $firstMessage = "Leave requested for {$leave->leaveType->name} has been {$status} by {$currentUser->name}";
            }
            $notificationData[] = "<h4 class=\"card-text card-subtitle mb-2 text-muted\">{$firstMessage}</h4>";
            $notificationData[] = "<p class=\"card-text\"><strong>Added by:</strong> {$leave->employee->full_name}</p>";
            $notificationData[] = "<p class=\"card-text\"><strong>Added on:</strong> " . date('D, d M Y') . "</p>";
            $notificationData[] = "<p class=\"card-text\"><strong>Requested From:</strong> " . date('D, d M Y', strtotime($leave->start_date)) . "</p>";
            $notificationData[] = "<p class=\"card-text\"><strong>Requested To:</strong> " . date('D, d M Y', strtotime($leave->end_date)) . "</p>";
            $notificationData[] = "<p class=\"card-text\"><strong>Requested Days:</strong> " . $requestedDays . "</p>";
            $notificationData[] = "<p class=\"card-text\"><strong>Reason:</strong> " . $leave->reason . "</p>";

            $url = route("{$this->routeName}.view", $leave->id);
            $notificationData[] = '<p>&nbsp;</p><p class="card-text"><a class="btn btn-primary" href="' . $url . '">Click here to view the request details.</a></p>';
            $this->publicFunctions->createNotification([
                'title' => "A new {$leave->leaveType->name} request has been included within your system.",
                'type' => 'alert',
                'content' => implode('', $notificationData),
                'timestamp' => now(),
                'user' => $receiver->name,
                'user_email' => $receiver->email,
                'actions' => []
            ]);

            $this->employeeServices->createTodo([
                'question' => "New leave request from <span class='text-primary'>{$leave->employee->full_name}</span>",
                'user' => $receiver,
                'display' => 'dashboard',
            ]);

            $notificationData = ['content' => implode('', $notificationData)];

            $this->publicFunctions->sendNotification($receiver->email, "A new {$leave->leaveType->name} request has been added for approval.", $notificationData);
        }
    }

    public function cancel(Request $request, $id)
    {
        $data = $request->except('_token');
        $leave = $this->_dbModel::findOrFail($id);
        $approvals = LeaveApproval::where('leave_id', $leave->id)->get();
        $data['status'] = 'canceled';
        $notifiers = [];


        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);

        // Check user permissions
        $canCancel = $isAdmin || auth()->user()->can('leave-cancel');

        if (!$canCancel) {
            return response()->json([
                'error' => __("You don't have sufficient permission to do this action!"),
            ], 200);
        }

        $comments = "The requester has canceled their application request.";

        foreach ($approvals as $approval) {
            $notifiers[] = $approval->user;
            // Update approval status
            $approval->update([
                'status' => $data['status'],
                'comments' => $comments,
            ]);
        }

        $leave->update(
            [
                'status' => $data['status'],
                'comments' => $comments,
            ]
        );

        // Send Notification
        /**
         * send notification to Hr and Managers
         */

        if (!empty($notifiers)) {
            foreach ($notifiers as $receiver) {
                $user = auth()->user()->name;
                $notificationData = [];
                $notificationData[] = "<h2 class=\"card-title\">Dear {$receiver->name},</h2>";
                $notificationData[] = "<h4 class=\"card-text card-subtitle mb-2 text-muted\">Leave requested for {$leave->leaveType->name} has been <span style='color: #0d6efd;'>{$data['status']}</span> by {$user}.</h4>";

                $this->publicFunctions->createNotification([
                    'title' => "Leave requested for {$leave->leaveType->name} has been {$data['status']} by {$user}",
                    'type' => 'alert',
                    'content' => implode('', $notificationData),
                    'timestamp' => now(),
                    'user' => $receiver->name,
                    'user_email' => $receiver->email,
                    'actions' => []
                ]);

                $notificationData = ['content' => implode('', $notificationData)];
                $this->publicFunctions->sendNotification($receiver->email, "Leave requested for {$leave->leaveType->name} has been {$data['status']} by {$user}", $notificationData);
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Request canceled successfully",
        ]);
    }



    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create(Request $request): View
    {
        $request['actionForm'] = 'new';
        return $this->index($request);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return Response
     */
    public function store(Request $request): RedirectResponse
    {
        request()->validate([
            'name' => 'required|string|max:255',
        ]);

        $this->_dbModel::create($request->all());

        return redirect()->route("{$this->routeName}.list")
            ->with('success','Record created successfully.');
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
    public function edit($id): View
    {

        $row = $this->_dbModel::find(trim($id));
        $isUpdate = true;
        $routeStore = route("{$this->routeName}.update", $row->id);
        $routeBackToList = route("{$this->routeName}.list");
        $routeGetSelect2Route = route("{$this->routeName}.select2.data");
        $departments = $this->_dbModel::orderBy('name')->get();
        $groupedDepartments = $this->formatDepartmentsForSelect($departments, null, 0, $row->parent_id);
        return view("pages.{$this->viewName}.create",compact('row', 'routeStore', 'routeBackToList', 'isUpdate', 'routeGetSelect2Route', 'groupedDepartments'));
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
        request()->validate([
            'name' => 'required|string|max:255',
        ]);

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

    /**
     * @param $id
     * @param Request $request
     * @return JsonResponse|RedirectResponse
     */


    public function attachmentDestroy($attachment_id, Request $request)
    {
        $row = LeaveAttachments::find($attachment_id);

        if ($row) {
            // Delete file from storage
            $relativePath = str_replace('public/', '', $row->path); // Remove the 'public/' prefix from path
            if (Storage::disk('public')->exists($relativePath)) {
                Storage::disk('public')->delete($relativePath);
            }

            // Delete the record from the database
            $row->delete();

            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'File deleted successfully']);
            }

            return redirect()->route("{$this->routeName}.list")
                ->with('success', 'File deleted successfully');
        }

        return response()->json(['error' => true, 'message' => 'File not found'], 404);
    }

    public function checkBalance(Request $request){
        $validatedData = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'leave_type_id' => 'required|exists:leave_types,id',
        ]);


        $employee_id = $validatedData['employee_id'];
        // Check eligibility
        $employee = Employee::find($employee_id);
        $leaveType = LeaveTypes::find($validatedData['leave_type_id']);

        if($leaveType ) {
            if($leaveType->short_name === 'AL' || strpos(strtolower($leaveType->name), 'annual') !== false)
                $checkEligibility = $this->employeeServices->annualLeaveBalance($employee, $leaveType);
            else if($leaveType->short_name === 'WFH' || $leaveType->name === 'WFH' || strtolower(str_replace(' ', '', $leaveType->name)) === 'workfromhome')
                $checkEligibility = ['status' => true, 'balance' => 1, 'taken' => 0];
            else if($leaveType->short_name === 'UL'  || strpos(strtolower($leaveType->name), 'unpaid') !== false)
                $checkEligibility = ['status' => true, 'balance' => 'Unlimited', 'taken' => 0];
            else
                $checkEligibility = $this->employeeServices->sickLeaveBalance($employee, $leaveType);

            if ($checkEligibility && !$checkEligibility['status']) {
                // Return error response with a message
                return response()->json([
                    'error' => true,
                    'message' => $checkEligibility['message'],
                ], 200);
            }

            return response()->json($checkEligibility, 200);
        }


    }


}
