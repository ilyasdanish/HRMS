<?php

namespace App\Http\Controllers;

use App\Http\Services\EmployeeServices;
use App\Http\Services\PublicFunctions;
use App\Models\Attachments;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeMeta;
use App\Models\Position;
use App\Models\PayrollItems;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Yajra\DataTables\Facades\DataTables;

class PayrollItemsController extends Controller
{
    const PERMISSION_NAME = 'payroll-items';
    const ROUTE_NAME = 'payroll.items';
    const VIEW_NAME = 'payroll.items';
    const ADD_PERMISSION = self::PERMISSION_NAME . '-create';
    const EDIT_PERMISSION = self::PERMISSION_NAME . '-edit';
    const VIEW_PERMISSION = self::PERMISSION_NAME . '-view';
    const LIST_PERMISSION = self::PERMISSION_NAME . '-list';
    const DELETE_PERMISSION = self::PERMISSION_NAME . '-delete';

    /**
     * @var PayrollItems
     */
    protected PayrollItems $_dbModel;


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
     * Display a listing of the resource.
     *
     * @return Response
     */
    function __construct(PayrollItems $payrollItems, EmployeeServices $employeeServices, PublicFunctions $publicFunctions)
    {
        $this->middleware('auth');
        $this->middleware('permission:' . self::LIST_PERMISSION . '|' . self::ADD_PERMISSION . '|' . self::EDIT_PERMISSION . '|' . self::DELETE_PERMISSION, ['only' => ['index', 'show']]);
        $this->middleware('permission:' . self::ADD_PERMISSION, ['only' => ['create', 'store']]);
        $this->middleware('permission:' . self::EDIT_PERMISSION, ['only' => ['edit', 'update']]);
        $this->middleware('permission:' . self::DELETE_PERMISSION, ['only' => ['destroy']]);
        $this->_dbModel = $payrollItems;
        $this->employeeServices = $employeeServices;
        $this->publicFunctions = $publicFunctions;
        $this->viewName = self::VIEW_NAME;
        $this->routeName = self::ROUTE_NAME;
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
        $routeSave = route("{$this->routeName}.save.data");

        $routeDeleteAttachment = route("{$this->routeName}.attachment.destroy", ["attachment_id"]);
        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);

        $canEdit =  auth()->user()->can(self::EDIT_PERMISSION);

        $routeName = $this->routeName;
        $pageTitle = "Payroll Items Management";

        $formAction = $request['formAction'];

        $viewPage = "pages.{$this->viewName}.index";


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

        if($isAdmin){
            $employees = Employee::where('status', 1);
        }else{
            $currentRegion = $this->employeeServices->getCurrentUserRegionId();
            $employees = $this->employeeServices->getEmployeesByRegionQuery($currentRegion)
                ->where('status', 1);
        }

        // Include the specific employee (e.g., for editing a record)
        if (!empty($row)) {
            $employees->orWhere('id', $row->employee_id);
        }

        $employees = $employees->orderBy('employment_id')->get();



        return view($viewPage,
            compact(
                'permissionCreate',
                'permissionEdit',

                'permissionDelete',
                'routeCreate',
                'routeSave',
                'routeGetData',
                'employees',
                'routeName',
                'pageTitle',
                'isAdmin',
                'canEdit',
                'row',
                'isUpdate',
                'fileTypes',
                'routeDeleteAttachment'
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

            // Check if the user has the required permission
            $canEdit =  auth()->user()->can(self::EDIT_PERMISSION);
            $canEditEmployee =  auth()->user()->can('employee-edit');
            $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);
            if($isAdmin){
                $rows = $this->_dbModel::orderBy('id')->get();
            }else{
                $currentRegion = $this->employeeServices->getCurrentUserRegionId();
                $currentRegionEmployees = $this->employeeServices->getEmployeesByRegion($currentRegion)->pluck('id')->toArray();
                $rows = $this->_dbModel::whereIn('employee_id', $currentRegionEmployees)->orderBy('id')->get();
            }
            return DataTables::of($rows)

                ->addColumn('employee', function ($row) use($canEdit, $canEditEmployee){
                    $employeeUrl = '#';
                    if($canEditEmployee) {
                        $employeeUrl = route("employee.edit", [$row->employee_id]);
                    }
                    $employee = $row->employee;
                    $employeeMeta = $employee->meta_fields;
                    if(!empty($employeeMeta['profile_image'])):
                        $image = $employeeMeta['profile_image'];
                        $img =  '<a href="'.$employeeUrl.'" class="avatar avatar-md">
                                    <img src="' . $image . '" class="img-fluid rounded-circle" alt="' . $employee->full_name . '">
                                </a>';
                    else:
                        $img = '<div class="d-flex align-items-center justify-content-center avatar avatar-md rounded-circle border border-dashed me-2 flex-shrink-0 text-dark frames">
                                    <i class="fa fa-image text-gray-3 fs-16"></i>
                                </div>';
                    endif;
                    return '<div class="d-flex align-items-center">' . $img . '
                            <div class="ms-2">
                                <p class="mb-0 fs-16"><a href="'.$employeeUrl.'" class="link-dark link-dark link-opacity-50-hover">' . $employee->full_name . '</a></p>
                            </div></div>';
                })
                ->addColumn('type', function ($row) {
                    $tip = '';
                    if(!empty($row->reason))
                        $tip = '<a href="#" class="ms-2" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-title="' . $row->reason . '">
                                                    <i class="fa fa-info-circle text-info"></i>
                                                </a>';
                    return '<div class="d-flex align-items-center">
												<p class="fs-14 fw-medium d-flex align-items-center mb-0">' . $row->type .'</p>
												'.$tip.'
											</div>';
                })
                ->addColumn('created_by', function ($row) {
                    return $row->user->name ?? '';
                })
                ->addColumn('applied_month', function ($row) {
                    return $row->month ?? '';
                })
                ->addColumn('amount', function ($row) {
                    return ($row->amount && isset($row->employee->meta_fields['paid_currency']) ? $row->employee->meta_fields['paid_currency']  . $row->amount ?? '' : $row->amount ?? '');
                })
                ->addColumn('applied_on', function ($row) {
                    return $row->applied_on ? date('jS M, Y', strtotime($row->applied_on)) : '';
                })
                ->addColumn('status', function ($row) {
                    if($row->status === 'Collected') {
                        $status = '<span class="badge bg-success py-2">Collected</span>';
                    }elseif($row->status === 'Paid') {
                        $status = '<span class="badge bg-primary py-2">Paid</span>';
                    }else{
                        $status = '<span class="badge bg-warning py-2">Pending</span>';
                    }

                    return $status;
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
                ->addColumn('action', function ($row) use($canEdit){
                    $actions = '';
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
                    if ($canEdit && $row->status === 'Pending') {
                        $actions .= '<a href="' . route("{$this->routeName}.edit", $row->uuid) . '"
                        class="btn btn-primary-soft btn-sm me-1"
                        data-bs-toggle="modal" data-bs-target="#addEditFormModal"
                        data-bs-row-id="'. $row->uuid .'"
                        data-bs-month="'. $row->month .'"
                        data-bs-reason="'. $row->reason .'"
                        data-bs-amount="'. $row->amount .'"
                        data-bs-type="'. $row->type .'"
                        data-bs-employee="'. $row->employee_id .'"
                        data-bs-attachments="' . e(json_encode($files)) . '"
                        >
                            <i class="fa fa-edit"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Edit">

                            </i>
                        </a>';
                    }
                    if (auth()->user()->can(self::DELETE_PERMISSION) && $row->status === 'Pending') {
                        $actions .= '<button data-route="' . route("{$this->routeName}.destroy", $row->uuid) . '"
                        data-csrf="' . csrf_token() . '"
                        class="btn btn-danger-soft btn-sm me-1 delete-confirm"
                        data-bs-toggle="tooltip"
                        data-bs-placement="top"
                        title="Delete">
                    <i class="fa fa-trash"></i>
                </button>';
                    }

                    return $actions;
                })
                ->rawColumns(['action', 'type', 'employee',  'status', 'attachments']) // Allow raw HTML in action column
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
        $today = now()->toDateString();

        // Validation rules
        $rules = [
            'row_id' => 'nullable|exists:payroll_items,uuid',
            'employee_id' => 'required|exists:employees,id',
            'month' => 'required|string',
            'reason' => 'nullable|string',
            'amount' => 'required|integer|min:1',
            'type' => 'required|in:Addition,Deduction,Overtime',

            // Attachments validation
            'attachments' => 'nullable|array', // Ensure attachments is an array
            'attachments.*' => 'file|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx|max:2048', // Each file must be a valid type and max 2MB
        ];

        $validated = $request->validate($rules);

        $rowId = $validated['row_id'] ?? null;
        $data = Arr::except($validated, ['row_id']);

        $data['user_id'] = auth()->id();

        try {
            if ($rowId) {
                $payrollItems = $this->_dbModel::where('uuid', $rowId)->first();
                if($payrollItems->status == 'Pending'){
                    $payrollItems?->update($data);
                }else{
                    if ($request->ajax()) {
                        return response()->json([
                            'error' => false,
                            'message' => 'Already applied',
                        ]);
                    }else{
                        return redirect()->route("{$this->routeName}.list")
                            ->with('error','Already applied');
                    }
                }
            } else {
                $data['user_id'] = auth()->id();
                $payrollItems = $this->_dbModel::create($data);
            }

            // Check if attachments
            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $filename = time() . '_' . $file->getClientOriginalName(); // Unique filename
                    $path = $file->storeAs('uploads/global/attachments', $filename, 'public');

                    $files= [
                        'record_id' => $payrollItems->id,
                        'filename' => $file->getClientOriginalName(),
                        'path' => $path,
                        'type' => 'payroll_item',
                        'filetype' => $file->getClientMimeType(),
                    ];
                    Attachments::create($files);
                }
            }
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $rowId ? 'Record updated successfully' : 'Record created successfully',
                ]);
            }else{
                return redirect()->route("{$this->routeName}.list")
                    ->with('success', $rowId ? 'Record updated successfully' : 'Record created successfully');
            }
        } catch (\Exception $e) {
            \Log::error("Error saving {$this->viewName}: " . $e->getMessage(), [
                'request_data' => $request->all(),
                'exception' => $e,
            ]);
            if ($request->ajax()) {
                return response()->json([
                    'error' => true,
                    'message' => 'There was an issue saving the record. Please try again.' . $e->getMessage(),
                ], 500);
            }else{
                return redirect()->route("{$this->routeName}.list")
                    ->with('error', 'There was an issue saving the record. Please try again.'. $e->getMessage());
            }
        }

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

    public function attachmentDestroy($attachment_id, Request $request)
    {
        $row = Attachments::find($attachment_id);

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

    protected function sendNotificationToEmployee($row){
        $employee = $row->employee;
        $notifiers = [];
        if($employee->user)  {
            $notifiers[] = $employee->user;
        }

        // Send Notification
        /**
         * send notification to Employee after status changed
         */

        if (!empty($notifiers)) {

            foreach ($notifiers as $receiver) {
                $approver = auth()->user()->employee->position->name;
                $notificationData = [];
                $notificationData[] = "<h2 class=\"card-title\">Dear {$receiver->name},</h2>";
                $notificationData[] = "<h2 class=\"card-text\" style=\"color: #dc3545;\">Update on Your Role</h2>";
                $notificationData[] = "<h4 class=\"card-text card-subtitle mb-2 text-muted\">A change to your position has been <span style='color: #dc3545;'>updated</span> by {$approver}.</h4>";
                $notificationData[] = "<p class=\"card-text\"><strong>Updated on:</strong> " . date('D, d M Y') . "</p>";

                if (!empty($row->from_department_id) && !empty($row->to_department_id)) {
                    $notificationData[] = "<p class=\"card-text\"><strong>Department changed from:</strong> " . $row->fromDepartment->name . "</p>";
                    $notificationData[] = "<p class=\"card-text\"><strong>To:</strong> " . $row->toDepartment->name . "</p>";
                }

                if (!empty($row->from_position_id) && !empty($row->to_position_id)) {
                    $notificationData[] = "<p class=\"card-text\"><strong>Position changed from:</strong> " . $row->fromPosition->name . "</p>";
                    $notificationData[] = "<p class=\"card-text\"><strong>To:</strong> " . $row->toPosition->name . "</p>";
                }

                if (!empty($row->salary_decrement)) {
                    $notificationData[] = "<p class=\"card-text\"><strong>Salary Adjustment:</strong> -" . $row->salary_decrement . "</p>";
                }

                $notificationData[] = "<p class=\"card-text\"><strong>Effective from:</strong> " . date('D, d M Y', $row->demotion_date) . "</p>";

                $notificationData[] = "<p class=\"card-text\">If you have any questions or need further clarification, please feel free to contact HR.</p>";

                $this->publicFunctions->createNotification([
                    'title' => "A change to your position has been added by {$approver}",
                    'type' => 'alert',
                    'content' => implode('', $notificationData),
                    'timestamp' => now(),
                    'user' => $receiver->name,
                    'user_email' => $receiver->email,
                    'actions' => []
                ]);

                $notificationData = ['content' => implode('', $notificationData)];
                $this->publicFunctions->sendNotification($receiver->email, "A change to your position has been added by {$approver}", $notificationData);
            }
        }
    }
}
