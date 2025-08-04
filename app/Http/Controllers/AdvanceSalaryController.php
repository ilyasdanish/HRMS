<?php

namespace App\Http\Controllers;

use App\Http\Services\PublicFunctions;
use App\Models\Attachments;
use App\Models\Department;
use App\Models\Employee;
use App\Models\AdvanceSalary;
use App\Models\AdvanceSalaryApproval;
use App\Models\AdvanceSalaryAttachments;
use App\Models\AdvanceSalaryBalance;
use App\Models\AdvanceSalaryTypes;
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

class AdvanceSalaryController extends Controller
{
    const PERMISSION_NAME = 'payroll-salary-advance';
    const ROUTE_NAME = 'payroll.salary.advance';
    const VIEW_NAME = 'payroll.advance';
    const ADD_PERMISSION = self::PERMISSION_NAME . '-create';
    const EDIT_PERMISSION = self::PERMISSION_NAME . '-edit';
    const VIEW_PERMISSION = self::PERMISSION_NAME . '-view';
    const LIST_PERMISSION = self::PERMISSION_NAME . '-list';
    const DELETE_PERMISSION = self::PERMISSION_NAME . '-delete';
    const APPROVE_PERMISSION = self::PERMISSION_NAME . '-approval';
    const REJECT_PERMISSION = self::PERMISSION_NAME . '-reject';
    const ADD_OTHER_PERMISSION = self::PERMISSION_NAME . '-create-other';
    const EDIT_OTHER_PERMISSION = self::PERMISSION_NAME . '-edit-other';
    const VIEW_OTHER_PERMISSION = self::PERMISSION_NAME . '-view-other';
    const LIST_OTHER_PERMISSION = self::PERMISSION_NAME . '-list-other';
    const DELETE_OTHER_PERMISSION = self::PERMISSION_NAME . '-delete-other';
    const CANCEL_PERMISSION = self::PERMISSION_NAME . '-cancel';

    /**
     * @var AdvanceSalary
     */
    protected AdvanceSalary $_dbModel;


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
    function __construct(AdvanceSalary $advanceSalary, EmployeeServices $employeeServices, PublicFunctions $publicFunctions)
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
        $this->_dbModel = $advanceSalary;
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
        $routeSave = route("{$this->routeName}.save.data");

        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);
        $isSelf = !(($isAdmin === true || $user->can($permissionOtherList) === true));
        $isSelfCreate = !(($isAdmin === true || $user->can($permissionOtherCreate) === true) );

        if($isAdmin){
            $employees = Employee::whereNotIn('status', [0])->orderBy('employment_id')->get();
        }else{
            $currentRegion = $this->employeeServices->getCurrentUserRegionId();
            $employeesQuery = $this->employeeServices->getEmployeesByRegionQuery($currentRegion)
                ->where('status', 1);

            if($isSelf && $user->cannot($permissionOtherCreate)){
                $employeesQuery->where('id', $currentEmployee->id);
            }
            if($user->cannot($permissionCreate) && $user->can($permissionOtherCreate)){
                $employeesQuery->whereNotIn('id', [$currentEmployee->id]);
            }
            $employees = $employeesQuery->orderBy('employment_id')->get();
        }


        $routeName = $this->routeName;
        $pageTitle = "Advance Salary Management";

        $formAction = $request['formAction'];

        $viewPage = "pages.{$this->viewName}.index";


        $isUpdate = false;
        $row = null;
        if($formAction == 'create_new' || $formAction == 'edit'){
            $viewPage = "pages.{$this->viewName}.create";
            $pageTitle = "Create New Request";
            if($formAction == 'edit' && $request['row_id']){
                $pageTitle = "Update Request";
                $isUpdate = true;
                $row = $this->_dbModel::where('uuid',trim($request['row_id']))->first();
            }
        }
        $fileTypes = $this->publicFunctions->getFileTypes();



        return view($viewPage,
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
                'pageTitle',
                'routeDeleteAttachment',
                'isSelf',
                'isSelfCreate',
                'isAdmin',
                'fileTypes',
                'currentEmployee',
                'row',
                'isUpdate',
                'routeName'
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

        if ($request->ajax()) {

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
                $rows = $this->_dbModel::with(['employee', 'attachments', 'approvals'])->orderBy('month', 'DESC')->get();
            }elseif($user->can($permissionOtherList)){
                $currentRegion = $this->employeeServices->getCurrentUserRegionId();
                $currentRegionEmployees = $this->employeeServices->getEmployeesByRegionQuery($currentRegion)
                    ->whereNotIn('status', [0])
                    ->pluck('id')
                    ->toArray();
                $rows = $this->_dbModel::with(['employee', 'attachments', 'approvals'])->whereIn('employee_id', $currentRegionEmployees)->orderBy('month', 'DESC')->get();
            }else{
                $rows = $this->_dbModel::with(['employee', 'attachments', 'approvals'])->where('employee_id', $currentEmployeeId)->orderBy('month', 'DESC')->get();
            }
            return DataTables::of($rows)
                ->addIndexColumn() // Automatically adds a serial number column
                ->addColumn('employee_id', function ($row) {
                    $employee = $row->employee;
                    //$metaFields = $employee->meta_fields;
//                    if( isset($metaFields['profile_image']) ):
//                        $image = $metaFields['profile_image'];
//                        $img =  '<a href="#" class="avatar avatar-md">
//                                    <img src="' . $image . '" class="img-fluid rounded-circle" alt="' . $employee->full_name . '">
//                                </a>';
//                    else:
//                        $img = `<div class="d-flex align-items-center justify-content-center avatar avatar-xl rounded-circle border border-dashed me-2 flex-shrink-0 text-dark frames">
//                                    <i class="fa fa-image text-gray-3 fs-16"></i>
//                                </div>`;
//                    endif;
                    return '<a href="#">' . $employee->full_name . '</a>';
                })
                ->addColumn('month', function ($row) {
                    $tip = '';
                    if(!empty($row->notes))
                        $tip = '<a href="#" class="ms-2" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-title="' . $row->notes . '">
                                                    <i class="fa fa-info-circle text-info"></i>
                                                </a>';
                    return '<div class="d-flex align-items-center">
												<p class="fs-14 fw-medium d-flex align-items-center mb-0">' . $row->month .'</p>
												'.$tip.'
											</div>';
                })
                ->addColumn('amount', function ($row) {
                    return ($row->amount && isset($row->employee->meta_fields['paid_currency']) ? $row->employee->meta_fields['paid_currency']  . $row->amount ?? '' : $row->amount ?? '');
                })
                ->addColumn('status', function ($row) {
                    // check if request date is already past
                    $endDate = Carbon::now()->endOfMonth();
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
                            $statuses[] = '<span class="badge '.$statusClass.'">'.ucfirst($approval->status) . ' by ' . $approval->approver->employee->position->name .'</span>';
                        }

                        return implode(' ', $statuses);
                    }
                })

                ->addColumn('attachments', function ($row) {
                    $actions = '';
                    if($row->attachments) {
                        foreach ($row->attachments as $attachment) {
                            if ( $attachment ) {
                                $actions .= '<a href="' . URL::signedRoute('secure.download', ['uuid' => $attachment->uuid]) . '"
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

                    $employee = $row->employee;
                   // $metaFields = $employee->meta_fields;

                    // No actions for disabled employees
                    if(!$employee->status) return $actions;

                    $files = [];
                    if(!empty($row->attachments)){
                        foreach ($row->attachments as $file){
                            $files[] = [
                                'id' => $file->id,
                                'filename' => $file->filename,
                                'path' => URL::signedRoute('secure.download', ['uuid' => $file->uuid]),
                                'filetype' => pathinfo($file->filename, PATHINFO_EXTENSION)
                            ];
                        }
                    }

                    $approvals = $row->approvals->where('approver_id', $user->id);

                    // Check if the user is in the approval list and has a pending approval
                    $userCanApprove = $approvals->isNotEmpty() && $approvals->where('status', 'pending')->isNotEmpty();
                    $canApprove = $user->can($permissionApprove) ?: 0;
                    $canReject = $user->can($permissionReject) ?: 0;


                    if ($userHasPermission && $userCanApprove && $row->status === 'pending' ) {
                        $actions .= '<button data-route="' . route("{$this->routeName}.change.status", $row->uuid) . '"
                            data-csrf="' . csrf_token() . '"
                            class="btn btn-success-soft btn-sm me-1 mb-1 approval-confirm"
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
                        $actions .= '<button data-route="' . route("{$this->routeName}.cancel", $row->uuid) . '"
                                data-csrf="' . csrf_token() . '"
                                class="btn btn-warning-soft btn-sm me-1 mb-1 cancel-application"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Cancel">
                            <i class="fa fa-times-circle"></i>
                        </button>';
                    }

                    if ( ( $isAdmin ||
                        ($canEdit && $canEditOther) || // Has both permissions → can edit all
                        ($canEdit && $row->employee_id == $currentEmployeeId) || // Can only edit their own
                        ($canEditOther && !$canEdit && $row->employee_id != $currentEmployeeId)) && // Only has 'other' → can't edit their own
                        $row->status === 'pending' // And status is pending
                    ) {
                        $actions .= '<a href="' . route("{$this->routeName}.edit", $row->uuid) . '"
                            class="btn btn-primary-soft btn-sm me-1 mb-1"
                            data-bs-toggle="modal" data-bs-target="#addEditAdvanceFormModal"
                            data-bs-row-id="' . $row->uuid . '"
                            data-bs-month="' . $row->month . '"
                            data-bs-amount="' . $row->amount . '"
                            data-bs-notes="' . e($row->notes) . '"
                            data-bs-attachments="' . e(json_encode($files)) . '"
                            data-bs-employee="' . e($row->employee_id) . '">
                                <i class="fa fa-edit"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="top"
                                    title="Edit">

                                </i>
                        </a>';
                    }

                    if ( ( $isAdmin ||
                        ($canDelete && $canDeleteOther) || // Has both permissions → can edit all
                        ($canDelete && $row->employee_id == $currentEmployeeId) || // Can only edit their own
                        ($canDeleteOther && !$canDelete && $row->employee_id != $currentEmployeeId)) && // Only has 'other' → can't edit their own
                        $row->status === 'pending' // And status is pending
                    ) {
                        $actions .= '<button data-route="' . route("{$this->routeName}.destroy", $row->uuid) . '"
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
                ->rawColumns(['action', 'employee_id', 'month', 'status', 'attachments']) // Allow raw HTML in action column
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
        try {
            $employeeId = $request->input('employee_id');

            $rules = [
                'month' => 'required|string',
                'amount' => 'required|integer|min:1',
                'notes' => 'nullable|string|max:500',
                'row_id' => 'nullable|exists:advance_salaries,uuid', // Validate if exists in the database

                // Attachments validation
                'attachments' => 'nullable|array', // Ensure attachments is an array
                'attachments.*' => 'file|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx|max:2048', // Each file must be a valid type and max 2MB
            ];

            if(!empty($employeeId)){
                $rules['employee_id'] = 'required|exists:employees,id';
            }

            $validatedData = $request->validate($rules);

            if(empty($employeeId)){
                $validatedData['employee_id'] = auth()->user()->employee_id;
            }

            // Extract row_id (this is handled by validation already)
            $rowId = $validatedData['row_id'] ?? null;

            $data = Arr::except($validatedData, ['row_id']); // Remove

            $user = auth()->user();

            $data['user_id'] = $user->id;

            $employee = Employee::findOrFail($validatedData['employee_id']);

            if ($rowId) {
                // Find and update existing row, handle the case if row does not exist
                $row = $this->_dbModel::where('uuid',  $rowId)->first();
                $row->update($data);
            } else {
                $row = $this->_dbModel::create($data);

                $regionEmployees = $this->employeeServices->getEmployeesByRegion($employee->region_id);
                $notifiers = [];
                foreach ($regionEmployees as $approver){
                    if(!$approver->status) continue;
                    $approverUser = $approver->user;
                    if($approverUser && $approverUser->can(self::APPROVE_PERMISSION))  {
                        AdvanceSalaryApproval::create([
                            'advance_salary_id' => $row->id,
                            'approver_id' => $approverUser->id, // Assign manager or HR
                            'status' => 'pending',
                        ]);


                        $notifiers[] = $approverUser;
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
                        $notificationData[] = "<h4 class=\"card-text card-subtitle mb-2 text-muted\">A new advance salary request has been added.</h4>";
                        $notificationData[] = "<p class=\"card-text\"><strong>Added by:</strong> {$employee->full_name}</p>";
                        $notificationData[] = "<p class=\"card-text\"><strong>Added on:</strong> " . date('D, d M Y') . "</p>";
                        if($user->employee_id !== $employee->id)
                            $notificationData[] = "<p class=\"card-text\"><strong>Created by:</strong> " . $user->name . "</p>";
                        $notificationData[] = "<p class=\"card-text\"><strong>Requested For:</strong> " . date('F, Y', strtotime($row->month)) . "</p>";
                        $notificationData[] = "<p class=\"card-text\"><strong>Requested Amount:</strong> " . $row->amount . "</p>";
                        $notificationData[] = "<p class=\"card-text\"><strong>Note:</strong> " . $row->notes . "</p>";

                        $url = route("{$this->routeName}.view", $row->uuid);
                        $notificationData[] = '<p>&nbsp;</p><p class="card-text"><a class="btn btn-primary" href="' . $url . '">Click here to view the request details.</a></p>';
                        $this->publicFunctions->createNotification([
                            'title' => "A new advance salary request has been included within your system.",
                            'type' => 'alert',
                            'content' => implode('', $notificationData),
                            'timestamp' => now(),
                            'user' => $receiver->name,
                            'user_email' => $receiver->email,
                            'actions' => []
                        ]);

                        $this->employeeServices->createTodo([
                            'question' => "New advance salary request from <span class='text-primary'>{$receiver->name}</span>",
                            'user' => $receiver,
                            'display' => 'dashboard',
                        ]);

                        $notificationData = ['content' => implode('', $notificationData)];

                        $this->publicFunctions->sendNotification($receiver->email, "A new advance salary request has been added for approval.", $notificationData);
                    }
                }


            }

            // Check if attachments
            if ($row && $request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $filename = time() . '_' . $file->getClientOriginalName(); // Unique filename
                    $path = $file->storeAs('uploads/global/attachments', $filename);

                    $files= [
                        'record_id' => $row->id,
                        'filename' => $file->getClientOriginalName(),
                        'path' => $path,
                        'type' => 'advance_salary',
                        'filetype' => $file->getClientMimeType(),
                    ];
                    Attachments::create($files);
                }
            }

            $successMessage = $rowId ? "Record updated successfully" : 'Record created successfully';

            if ($request->ajax()) {

                // Return a success response with a custom message
                return response()->json([
                    'success' => true,
                    'message' => $successMessage,
                ]);
            }

            return redirect()->route("{$this->routeName}.list")
                ->with('success', $successMessage);

        } catch (\Exception $exception) {
            // Log the exception to the log file
            \Log::error('Error saving record: ' . $exception->getMessage(), [
                'request_data' => $request->all(),
                'exception' => $exception,
            ]);

            if ($request->ajax()) {
                // Return error response with a message
                return response()->json([
                    'error' => true,
                    'message' => 'There was an issue saving the record. Please try again.' . $exception->getMessage(),
                ], 500);
            }else{
                return redirect()->route("{$this->routeName}.list")
                    ->with('error', 'There was an issue saving the record. Please try again.' . $exception->getMessage());
            }
        }

    }

    public function approvedOrReject(Request $request, $uuid)
    {
        $user  = auth()->user();
        $data = $request->except('_token');
        $advanceSalary = $this->_dbModel::where('uuid', $uuid)->first();
        $approval = AdvanceSalaryApproval::findOrFail($data['approval_id']);


        $notifiers[] = $advanceSalary->employee->user ?? null;

        // Check if the leave request and approval are valid
        if ($advanceSalary->status !== 'pending' || $approval->status !== 'pending' || $approval->approver_id !== $user->id) {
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
        $approvals = AdvanceSalaryApproval::where('advance_salary_id', $advanceSalary->id)->get();

        $countApproved = $approvals->where('status', 'approved')->count();
        $countRejected = $approvals->where('status', 'rejected')->count();

        // **Exclude approvals from Super user when counting pending approvals**
        $countPending = $approvals->where('status', 'pending')->count();

        if ($countPending === 0) {
            // If any of the approver can reject the application make the main request rejected
            if ($countRejected > 0) {
                $advanceSalary->update(['status' => 'rejected']);
            } elseif ($countApproved > 0) {
                // Update status
                $advanceSalary->status = 'approved';
                $advanceSalary->approved_on = now();
                $advanceSalary->save();
            }
        }

        // Send Notification
        /**
         * send notification to Hr and Managers
         */

        if (!empty($notifiers)) {

            foreach ($notifiers as $receiver) {
                $approver = auth()->user()->employee->position->name;
                $notificationData = [];
                $notificationData[] = "<h2 class=\"card-title\">Dear {$receiver->name},</h2>";
                $notificationData[] = "<h4 class=\"card-text card-subtitle mb-2 text-muted\">Advance salary requested for {$advanceSalary->month} has been <span style='color: #0d6efd;'>{$data['status']}</span> by {$approver}.</h4>";
                if(!empty($data['reason'])) {
                    $notificationData[] = "<p class=\"card-text\"><strong>Reason:</strong> " . $approval->comments . "</p>";
                }

                $url = route("{$this->routeName}.view", $advanceSalary->uuid);
                $notificationData[] = '<p>&nbsp;</p><p class="card-text"><a class="btn btn-primary" href="' . $url . '">Click here to view the request details.</a></p>';
                $this->publicFunctions->createNotification([
                    'title' => "Advance salary requested for {$advanceSalary->month} has been {$data['status']} by {$approver}",
                    'type' => 'alert',
                    'content' => implode('', $notificationData),
                    'timestamp' => now(),
                    'user' => $receiver->name,
                    'user_email' => $receiver->email,
                    'actions' => []
                ]);

                $notificationData = ['content' => implode('', $notificationData)];
                $this->publicFunctions->sendNotification($receiver->email, "Advance salary requested for {$advanceSalary->month} has been {$data['status']} by {$approver}", $notificationData);
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Request updated successfully",
        ]);
    }

    public function cancel(Request $request, $uuid)
    {
        $data = $request->except('_token');
        $advanceSalary = $this->_dbModel::where('uuid', $uuid)->first();
        $approvals = AdvanceSalaryApproval::where('advance_salary_id', $advanceSalary->id)->get();
        $data['status'] = 'canceled';
        $notifiers = [];


        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);

        // Check user permissions
        $canCancel = $isAdmin || auth()->user()->can(self::CANCEL_PERMISSION);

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

        $advanceSalary->update(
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
                $notificationData[] = "<h4 class=\"card-text card-subtitle mb-2 text-muted\">Advance salary requested for {$advanceSalary->month} has been <span style='color: #0d6efd;'>{$data['status']}</span> by {$user}.</h4>";

                $this->publicFunctions->createNotification([
                    'title' => "Advance salary requested for {$advanceSalary->month} has been {$data['status']} by {$user}",
                    'type' => 'alert',
                    'content' => implode('', $notificationData),
                    'timestamp' => now(),
                    'user' => $receiver->name,
                    'user_email' => $receiver->email,
                    'actions' => []
                ]);

                $notificationData = ['content' => implode('', $notificationData)];
                $this->publicFunctions->sendNotification($receiver->email, "Advance salary requested for {$advanceSalary->month} has been {$data['status']} by {$user}", $notificationData);
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Request canceled successfully",
        ]);
    }



    public function saveAjaxDataSelf(Request $request): mixed{
        $request['loginAction'] = 'self';
        return $this->saveAjaxData($request);
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create(Request $request): View
    {

        $request['formAction'] = 'create_new';
        return $this->index($request);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function createSelf(Request $request): View
    {
        $request['loginAction'] = 'self';
        $request['formAction'] = 'create_new';
        return $this->index($request);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return Response
     */
    public function store(Request $request)
    {
        return $this->saveAjaxData($request);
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
     * @param $uuid
     * @return View
     */
    public function edit($uuid, Request $request): View
    {

        $request['formAction'] = 'edit';
        $request['row_id'] = $uuid;
        return $this->index($request);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param $uuid
     * @return View
     */
    public function editSelf($uuid, Request $request): View
    {
        $request['loginAction'] = 'self';
        $request['formAction'] = 'edit';
        $request['row_id'] = $uuid;
        return $this->index($request);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param $uuid
     * @return RedirectResponse
     */
    public function update(Request $request, $uuid): RedirectResponse
    {
        $request['row_id'] = $uuid;
        return $this->saveAjaxData($request);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param string $uuid
     * @param Request $request
     * @return JsonResponse|RedirectResponse
     */
    public function destroy($uuid, Request $request)
    {
        $row = $this->_dbModel::where('uuid', $uuid);

        if ($row && $request->ajax()) {
            $row->delete();
            return response()->json(['success' => 'Record deleted successfully']);
        }


        if($row) $row->delete();
        return redirect()->route("{$this->routeName}.list")
            ->with('success','Record deleted successfully');
    }

    public function destroySelf($uuid, Request $request){
        $request['loginAction'] = 'self';
        $request['row_id'] = $uuid;
        return $this->destroy($request);
    }

    public function attachmentDestroy($attachment_id, Request $request)
    {
        $row = Attachments::find($attachment_id);
        $isSelf = $request['loginAction'] ?? false;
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

            return redirect()->route($isSelf ? "resignation.list" :  "{$this->routeName}.resignation.list")
                ->with('success', 'File deleted successfully');
        }

        return response()->json(['error' => true, 'message' => 'File not found'], 404);
    }


}
