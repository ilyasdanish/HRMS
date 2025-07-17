<?php

namespace App\Http\Controllers;


use App\Http\Services\EmployeeServices;
use App\Http\Services\PayrollServices;
use App\Http\Services\PublicFunctions;
use App\Models\Attachments;
use App\Models\CostCenters;
use App\Models\Employee;
use App\Models\ExpenseCategory;
use App\Models\Expenses;
use App\Models\Region;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Yajra\DataTables\Facades\DataTables;

class ExpensesController extends Controller
{
    const PERMISSION_NAME = 'expenses';
    const ROUTE_NAME = 'expenses';
    const VIEW_NAME = 'payroll.expenses';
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
    const NOTIFICATION_PERMISSION = self::PERMISSION_NAME . '-notification';
    const ARCHIVE_PERMISSION = self::PERMISSION_NAME . '-archive';

    /**
     * @var Expenses
     */
    protected Expenses $_dbModel;


    /**
     * @var
     */
    protected string $viewName;

    /**
     * @var
     */
    protected string $routeName;
    /**
     * @var EmployeeServices
     */
    protected EmployeeServices $employeeServices;

    /**
     * @var PublicFunctions
     */
    protected PublicFunctions $publicFunctions;

    /**
     * @var PayrollServices
     */
    protected PayrollServices $payrollServices;

    /**
     * Display a listing of the resource.
     *
     * @return void
     */
    function __construct(Expenses $expenses, EmployeeServices $employeeServices, PublicFunctions $publicFunctions, PayrollServices $payrollServices)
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
        $this->_dbModel = $expenses;
        $this->viewName = self::VIEW_NAME;
        $this->routeName = self::ROUTE_NAME;

        $this->employeeServices = $employeeServices;
        $this->publicFunctions = $publicFunctions;
        $this->payrollServices = $payrollServices;
    }


    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index( Request $request): View
    {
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

        $routeDeleteAttachment = route("attachment.destroy", ["attachment_id"]);

        $user  = auth()->user();
        $routeCreate = route("{$this->routeName}.create");
        $routeGetData = route("{$this->routeName}.data");
        $routeSave = route("{$this->routeName}.save.data");

        $currentEmployee  = $user->employee;
        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);

        $isSelf = !(($isAdmin === true || $user->can($permissionOtherList) === true));


        if($isAdmin){
            $employees = Employee::where('status', 1)->orderBy('employment_id')->get();
        }else{
            $currentRegion = $this->employeeServices->getCurrentUserRegionId();
            $employeesQuery = $this->employeeServices->getEmployeesByRegionQuery($currentRegion)
                ->where('status', 1);
            if($isSelf){
                $employeesQuery->where('id', $currentEmployee->id);
            }
            $employees = $employeesQuery->orderBy('employment_id')->get();
        }


        $expenseStatuses = $this->payrollServices->getExpenseStatuses();

        $expenseCategories = ExpenseCategory::all();

        $formAction = $request['formAction'];

        $viewPage = "pages.{$this->viewName}.index";

        $pageTitle = $request['pageTitle'] ?? "Payroll Items Management";
        $pageDescription = $request['pageDescription'] ?? "Page description goes here...";

        $isUpdate = false;
        $row = null;
        if($formAction == 'create_new' || $formAction == 'edit'){
            $viewPage = "pages.{$this->viewName}.create";
            $pageTitle = "Create New Item";
            if($formAction == 'edit' && $request['row_id']){
                $pageTitle = "Update Item";
                $isUpdate = true;
                $row = $this->_dbModel::where('uuid',trim($request['row_id']))->first();
            }
        }

        $fileTypes = $this->publicFunctions->getFileTypes();

        return view($viewPage,
            compact(
                'permissionCreate',
                'permissionEdit',
                'permissionDelete',
                'routeCreate',
                'routeSave',
                'routeGetData',
                'expenseStatuses',
                'expenseCategories',
                'isSelf',
                'isAdmin',
                'currentEmployee',
                'employees',
                'pageTitle',
                'pageDescription',
                'row',
                'isUpdate',
                'routeDeleteAttachment',
                'fileTypes'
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
            $permissionArchive = self::ARCHIVE_PERMISSION;

            // Check if the user has the required permission
            $userHasPermission = $user->can($permissionApprove) || $user->can($permissionReject);
            $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);
            $canEdit =  $user->can($permissionEdit);
            $canEditOther =  $user->can($permissionOtherEdit);
            $canDelete =  $user->can($permissionDelete);
            $canDeleteOther =  $user->can($permissionOtherDelete);
            $canCancel =  $user->can($permissionCancel);
            $canArchive =  $user->can($permissionArchive);

            $archived = $request->input('archived') == 1;

            $query = $this->_dbModel::query();

            // Filter by archived status
            $query->when($archived, function ($q) {
                $q->where('archived', 1);
            }, function ($q) {
                $q->where('archived', 0);
            });

            if (!$isAdmin) {
                if($user->can($permissionOtherList)) {
                    $currentRegion = $this->employeeServices->getCurrentUserRegionId();
                    $currentRegionEmployees = $this->employeeServices->getEmployeesByRegionQuery($currentRegion)
                        ->whereNotIn('status', [0])
                        ->pluck('id')
                        ->toArray();

                }else{
                    $currentRegionEmployees  =  [$currentEmployeeId];
                }

                $query->whereIn('employee_id', $currentRegionEmployees);
            }

            $rows = $query->orderBy('id')->get();
            return DataTables::of($rows)
                ->addIndexColumn() // Automatically adds a serial number column
                ->addColumn('employee', function ($row) {
                    if( isset($row->employee->meta_fields['profile_image']) ):
                        $image = $row->employee->meta_fields['profile_image'];
                        $img =  '<a href="#" class="avatar avatar-md">
                                    <img src="' . $image . '" class="img-fluid rounded-circle" alt="' . $row->employee->full_name . '">
                                </a>';
                    else:
                        $img = `<div class="d-flex align-items-center justify-content-center avatar avatar-xl rounded-circle border border-dashed me-2 flex-shrink-0 text-dark frames">
                                    <i class="fa fa-image text-gray-3 fs-16"></i>
                                </div>`;
                    endif;
                    return '<div class="d-flex align-items-center">' . $img . '
                            <div class="ms-2">
                                <p class="text-dark mb-0"><a href="#">' . $row->employee->full_name . '</a></p>
                                <span class="fs-12">' . $row->employee->department?->name . '</span>
                            </div></div>';
                })
                ->addColumn('category', function ($row) {
                    $tip = '';
                    if(!empty($row->details))
                        $tip = '<a href="#" class="ms-2" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-title="' . $row->details . '">
                                                    <i class="fa fa-info-circle text-info"></i>
                                                </a>';
                    return '<div class="d-flex align-items-center">
												<p class="fs-14 fw-medium d-flex align-items-center mb-0">' . $row->category->name .'</p>
												'.$tip.'
											</div>';
                })
                ->addColumn('date', function ($row) {
                    return date('d M Y', strtotime($row->date));
                })
                ->addColumn('status', function ($row) {
                    $statusVal = '';
                    $statusClass = '';
                    foreach ($this->payrollServices->getExpenseStatuses() as $key => $status){
                        if($row->status == $key){
                            $statusClass = $status[0];
                            $statusVal = $status[1];
                        }
                    }

                    return "<span class='px-2 fs-12 py-1 border rounded text-{$statusClass} border-{$statusClass}'>{$statusVal}</span>";
                })
                ->addColumn('category', function ($row) {
                   return $row->category->name ?? '';
                })
                ->addColumn('amount', function ($row) {
                    return ($row->amount && isset($row->employee->meta_fields['paid_currency']) ? $row->employee->meta_fields['paid_currency']  . $row->amount ?? '' : $row->amount ?? '');
                })
                ->addColumn('attachments', function ($row) {
                    $actions = '';
                    if($row->attachments) {
                        foreach ($row->attachments as $attachment) {
                            if ( $attachment ) {
                                $actions .= '<a href="' . storage::url($attachment->path) . '"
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
                    $canEdit, $canDelete, $canEditOther, $canDeleteOther, $permissionCancel, $canCancel, $isAdmin, $permissionArchive, $canArchive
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
                                'path' => $file->path,
                                'filetype' => pathinfo($file->filename, PATHINFO_EXTENSION)
                            ];
                        }
                    }

                    $canApprove = $user->can($permissionApprove) ?: 0;
                    $canReject = $user->can($permissionReject) ?: 0;


                    if ($userHasPermission && !$row->status) {
                        $actions .= '<button data-route="' . route("{$this->routeName}.change.status", $row->uuid) . '"
                            data-csrf="' . csrf_token() . '"
                            class="btn btn-success-soft btn-sm me-1 mb-1 approval-confirm"
                            data-user-name="' . $user->name .'"
                            data-approval-id="' . $row->uuid .'"
                            data-bs-toggle="tooltip"
                            data-bs-approved-permission="'. $canApprove .'"
                            data-bs-reject-permission="'. $canReject .'"
                            data-bs-placement="top"
                            title="Approve/Reject">
                                <i class="fa fa-check"></i>
                        </button>';
                    }



                    if ( ($isAdmin || ($canCancel && $row->employee_id == $currentEmployeeId )) && !$row->status) {
                        $actions .= '<button data-route="' . route("{$this->routeName}.cancel", $row->uuid) . '"
                                data-csrf="' . csrf_token() . '"
                                class="btn btn-warning-soft btn-sm me-1 mb-1 cancel-application"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Cancel">
                            <i class="fa fa-times-circle"></i>
                        </button>';
                    }

                    if ( ($isAdmin || $canEditOther || ($canEdit && $row->employee_id == $currentEmployeeId)) && !$row->status) {
                        $actions .= '<a href="' . route("{$this->routeName}.edit", $row->uuid) . '"
                            class="btn btn-primary-soft btn-sm me-1 mb-1"
                            data-bs-toggle="modal" data-bs-target="#addEditExpenseFormModal"
                            data-bs-row-id="' . $row->uuid . '"
                            data-bs-date="' . e($row->date) . '"
                            data-bs-amount="' . e($row->amount) . '"
                            data-bs-details="' . e($row->details) . '"
                            data-bs-category="' . e($row->category_id) . '"
                            data-bs-attachments="' . e(json_encode($files)) . '"
                            data-bs-employee="' . e($row->employee_id) . '">
                                <i class="fa fa-edit"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="top"
                                    title="Edit">

                                </i>
                        </a>';
                    }

                    if($canArchive && !$row->archived){
                        $actions .= '<button data-route="' . route("{$this->routeName}.archive", $row->uuid) . '"
                            data-csrf="' . csrf_token() . '"
                            class="btn btn-warning-soft btn-sm me-1 archive-confirm"
                            data-bs-toggle="tooltip"
                            data-bs-placement="top"
                            title="Archive Item">
                            <i class="fa fa-box-archive"></i>
                        </button>';
                    }

                    if ( ($canDeleteOther || ( $canDelete && $row->employee_id == $currentEmployeeId ) ) && !$row->status) {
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
                ->rawColumns(['action', 'employee', 'employee_id', 'status', 'attachments']) // Allow raw HTML in action column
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
        // Improved validation: added specific rule for unique 'name' and handling of 'row_id'
        $validatedData = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'category_id' => 'required|exists:expense_categories,id',
            'date' => 'required|date',
            'amount' => 'required|integer|min:1',
            'details' => 'nullable|string|max:500',
            'row_id' => 'nullable|exists:expenses,uuid', // Validate if exists in the database

            // Attachments validation
            'attachments' => 'nullable|array', // Ensure attachments is an array
            'attachments.*' => 'file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048', // Each file must be a valid type and max 2MB
        ]);

        // Extract row_id from validated data (nullable)
        $rowId = $validatedData['row_id'] ?? null;

        // Remove 'row_id' from the data array (we don't want to store this in the database)
        $data = Arr::except($validatedData, ['row_id']);
        $employee_id = $data['employee_id'];
        // Check eligibility
        $employee = Employee::findOrFail($employee_id);

        $current_user = auth()->user();

        $data['user_id'] = $current_user->id;

        DB::beginTransaction(); // Start the transaction

        try {
            if ($rowId) {
                // Find and update existing row if 'row_id' is provided
                $row = $this->_dbModel::where('uuid', $rowId)->firstOrFail();
                $row->update($data); // Update the record with the provided data
            } else {
                // Create a new row if 'row_id' is not provided
                $row = $this->_dbModel::create($data); // Create new record

                $regionEmployees = $this->employeeServices->getEmployeesByRegion($employee->region_id);
                $notifiers = [];
                foreach ($regionEmployees as $approver){
                    if(!$approver->status) continue;
                    $user = $approver->user;
                    if($user && ($user->can(self::APPROVE_PERMISSION) || $user->can(self::NOTIFICATION_PERMISSION)))  {
                        $notifiers[] = $user;
                    }
                }
            }

            // Check if attachments
            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $filename = time() . '_' . $file->getClientOriginalName(); // Unique filename
                    $path = $file->storeAs('uploads/global/attachments', $filename, 'public');

                    $files= [
                        'record_id' => $row->id,
                        'filename' => $file->getClientOriginalName(),
                        'path' => $path,
                        'type' => 'expenses',
                        'filetype' => $file->getClientMimeType(),
                    ];
                    Attachments::create($files);
                }
            }

            // Send Notification
            /**
             * send notification to Hr and Managers
             */

            if (!empty($notifiers)) {

                foreach ($notifiers as $receiver) {


                    $categoryName = $row->category->name;

                    $notificationData = [];
                    $notificationData[] = "<h2 class=\"card-title\">Dear {$receiver->name},</h2>";
                    $notificationData[] = "<h4 class=\"card-text card-subtitle mb-2 text-muted\">A new <span style='color: #0d6efd;'>{$categoryName}</span> payroll expense request has been added.</h4>";
                    $notificationData[] = "<p class=\"card-text\"><strong>Added for:</strong> {$employee->full_name}</p>";
                    $notificationData[] = "<p class=\"card-text\"><strong>Added by:</strong> {$current_user->name}</p>";
                    $notificationData[] = "<p class=\"card-text\"><strong>Added on:</strong> " . date('D, d M Y') . "</p>";
                    $notificationData[] = "<p class=\"card-text\"><strong>Amount:</strong> " . $row->amount . "</p>";
                    $notificationData[] = "<p class=\"card-text\"><strong>Details:</strong> " . $row->details . "</p>";

                    $url = route("{$this->routeName}.view", $row->uuid);
                    $notificationData[] = '<p>&nbsp;</p><p class="card-text"><a class="btn btn-primary" href="' . $url . '">Click here to view the request details.</a></p>';
                    $this->publicFunctions->createNotification([
                        'title' => "A new {$categoryName} payroll expense request has been included within your system.",
                        'type' => 'notification',
                        'content' => implode('', $notificationData),
                        'timestamp' => now(),
                        'user' => $receiver->name,
                        'user_email' => $receiver->email,
                        'actions' => []
                    ]);

                    $notificationData = ['content' => implode('', $notificationData)];

                    $this->publicFunctions->sendNotification($receiver->email, "A new {$categoryName} payroll expense request has been added for approval.", $notificationData);
                }
            }




            DB::commit(); // Commit the transaction if everything is successful

            // Return a success response
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $rowId ? "{$this->viewName} updated successfully" : "{$this->viewName} created successfully",
                ]);
            }else{
                return redirect()->back()
                    ->with('success', $rowId ? "{$this->viewName} updated successfully" :  "{$this->viewName} create successfully");
            }
        } catch (\Exception $e) {
            DB::rollBack(); // Rollback the transaction if there is any error

            Log::error("Error saving {$this->viewName}: " . $e->getMessage(), [
                'request_data' => $request->all(),
                'exception' => $e,
            ]);
            if ($request->ajax()) {
                return response()->json([
                    'error' => true,
                    'message' => 'There was an issue saving the record. Please try again.' . $e->getMessage(),
                ], 500);
            }else{
                return redirect()->back()
                    ->with('error', 'There was an issue saving the record. Please try again.'. $e->getMessage());
            }
        }

    }


    /**
     * Show the form for creating a new resource.
     *
     * @param Request $request
     * @return View
     */
    public function create(Request $request): View
    {
        $request['pageTitle'] = 'Create an Expense';
        $request['formAction'] = 'create_new';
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
        return $this->saveAjaxData($request);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param $id
     * @return View
     */
    public function edit($id, Request $request): View
    {


        $request['pageTitle'] = 'Edit expense';
        $request['formAction'] = 'edit';
        $request['row_id'] = $id;
        return $this->index($request);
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
        $row = $this->_dbModel::where('uuid', $uuid)->first();

        if ($row && $request->ajax()) {
            $row->delete();
            return response()->json(['success' => 'Record deleted successfully']);
        }


        if($row) $row->delete();
        return redirect()->route("{$this->routeName}.list")
            ->with('success','Record deleted successfully');
    }

    public function archive($uuid, Request $request)
    {
        $row = $this->_dbModel::where('uuid', $uuid)->first();

        if($row){
            $row->archived = 1; // See the statuses
            $row->save();
        }

        if ($row && $request->ajax()) {
            return response()->json(['success' => 'Record archived successfully']);
        }
        return redirect()->back()
            ->with('success','Record archived successfully');
    }

    public function cancel(Request $request, $id)
    {
        $data = $request->except('_token');
        $row = $this->_dbModel::where('uuid', $id)->first();
        $data['status'] = 3;
        $notifiers = [];


        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);

        // Check user permissions
        $canCancel = $isAdmin || auth()->user()->can(self::CANCEL_PERMISSION);

        if (!$canCancel) {
            return response()->json([
                'error' => __("You don't have sufficient permission to do this action!"),
            ], 200);
        }

        $comments = "The requester has canceled their expense request.";

        $regionEmployees = $this->employeeServices->getEmployeesByRegion($row->employee->region_id);

        foreach ($regionEmployees as $approver){
            if(!$approver->status) continue;
            $user = $approver->user;
            if($user && $user->can(self::APPROVE_PERMISSION))  {
                $notifiers[] = $user;
            }
        }

        $row->update(
            [
                'status' => $data['status'],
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
                $notificationData[] = "<h4 class=\"card-text card-subtitle mb-2 text-muted\">Expense requested for {$row->category->name} has been <span style='color: #0d6efd;'>canceled</span> by {$user}.</h4>";

                $this->publicFunctions->createNotification([
                    'title' => "Expense requested for {$row->category->name} has been canceled by {$user}",
                    'type' => 'notification',
                    'content' => implode('', $notificationData),
                    'timestamp' => now(),
                    'user' => $receiver->name,
                    'user_email' => $receiver->email,
                    'actions' => []
                ]);

                $notificationData = ['content' => implode('', $notificationData)];
                $this->publicFunctions->sendNotification($receiver->email, "Expense requested for {$row->category->name} has been canceled by {$user}", $notificationData);
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Request canceled successfully",
        ]);
    }

    public function approvedOrReject(Request $request, $id)
    {
        $user  = auth()->user();
        $data = $request->except('_token');
        $row = $this->_dbModel::where('uuid', $id)->firstOrFail();



        $startDate = $row->start_date;
        $endDate = $row->end_date;

        $notifiers[] = $row->employee->user ?? null;

        // Check if the request and approval are valid
        if ($row->status) {
            return response()->json([
                'error' => 'The given request is already approved/rejected/canceled',
            ], 423);
        }

        // Check user permissions
        $canApprove = $user->can(self::APPROVE_PERMISSION);
        $canReject = $user->can(self::REJECT_PERMISSION);

        if (($data['status'] === 'approved' && !$canApprove) || ($data['status'] === 'rejected' && !$canReject)) {            return response()->json([
            'error' => __("You don't have sufficient permission to do this action!"),
        ], 200);
        }

        // Update approval status
        $row->update([
            'status' => $data['status'] === 'approved' ?  1 : 2,
            'approver_id' => $user->id,
        ]);



        // Send Notification
        /**
         * send notification to Hr and Managers
         */

        if (!empty($notifiers)) {

            foreach ($notifiers as $receiver) {
                $approver = $user->employee?->position?->name ?? $user->name;
                $notificationData = [];
                $notificationData[] = "<h2 class=\"card-title\">Dear {$receiver->name},</h2>";
                $notificationData[] = "<h4 class=\"card-text card-subtitle mb-2 text-muted\">Expense requested for {$row->category->name} has been <span style='color: #0d6efd;'>{$data['status']}</span> by {$approver}.</h4>";
                if(!empty($data['reason'])) {
                    $notificationData[] = "<p class=\"card-text\"><strong>Comments:</strong> " . $data['reason'] . "</p>";
                }

                $this->publicFunctions->createNotification([
                    'title' => "Expense requested for {$row->category->name} has been {$data['status']} by {$approver}",
                    'type' => 'notification',
                    'content' => implode('', $notificationData),
                    'timestamp' => now(),
                    'user' => $receiver->name,
                    'user_email' => $receiver->email,
                    'actions' => []
                ]);

                $notificationData = ['content' => implode('', $notificationData)];
                $this->publicFunctions->sendNotification($receiver->email, "Expense requested for {$row->category->name} has been {$data['status']} by {$approver}", $notificationData);
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Request updated successfully",
        ]);
    }
}
