<?php

namespace App\Http\Controllers;

use App\Http\Services\EmployeeServices;
use App\Http\Services\PublicFunctions;
use App\Models\Attachments;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeMeta;
use App\Models\Position;
use App\Models\Terminations;
use App\Models\TerminationTypes;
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

class TerminationController extends Controller
{
    const PERMISSION_NAME = 'termination';
    const ROUTE_NAME = 'employee';
    const VIEW_NAME = 'termination';
    const ADD_PERMISSION = self::PERMISSION_NAME . '-create';
    const EDIT_PERMISSION = self::PERMISSION_NAME . '-edit';
    const VIEW_PERMISSION = self::PERMISSION_NAME . '-view';
    const LIST_PERMISSION = self::PERMISSION_NAME . '-list';
    const DELETE_PERMISSION = self::PERMISSION_NAME . '-delete';
    const APPROVE_PERMISSION = self::PERMISSION_NAME . '-approve';
    const REJECT_PERMISSION = self::PERMISSION_NAME . '-reject';

    /**
     * @var Department
     */
    protected Department $department;

    /**
     * @var Position
     */
    protected Position $position;

    /**
     * @var Terminations
     */
    protected Terminations $_dbModel;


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
     * @var TerminationTypes
     */
    protected TerminationTypes $type;



    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    function __construct(
        TerminationTypes $type,
        Terminations $termination,
        Department $department,
        Position $position,
        EmployeeServices $employeeServices,
        PublicFunctions $publicFunctions)
    {
        $this->middleware('auth');
        $this->middleware('permission:' . self::LIST_PERMISSION . '|' . self::ADD_PERMISSION . '|' . self::EDIT_PERMISSION . '|' . self::DELETE_PERMISSION, ['only' => ['index', 'show']]);
        $this->middleware('permission:' . self::ADD_PERMISSION, ['only' => ['create', 'store']]);
        $this->middleware('permission:' . self::EDIT_PERMISSION, ['only' => ['edit', 'update']]);
        $this->middleware('permission:' . self::DELETE_PERMISSION, ['only' => ['destroy']]);
        $this->type = $type;
        $this->_dbModel = $termination;
        $this->department = $department;
        $this->position = $position;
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
        $routeCreate = route("{$this->routeName}.termination.create");
        $routeGetData = route("{$this->routeName}.termination.data");
        $routeSave = route("{$this->routeName}.termination.save.data");
        $routeGetSelect2Route = route("{$this->routeName}.select2.data");

        $routeDeleteAttachment = route("{$this->routeName}.termination.attachment.destroy", ["attachment_id"]);

        // Types
        $types = $this->type::orderBy('name')->get();
        $groupedTypes = $this->formatValuesForSelect($types);

        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);

        if($isAdmin){
            $rows = $this->_dbModel::orderBy('id')->get();
        }else{
            $currentRegion = $this->employeeServices->getCurrentUserRegionId();
            $currentRegionEmployees = $this->employeeServices->getEmployeesByRegion($currentRegion)->pluck('id')->toArray();
            $rows = $this->_dbModel::whereIn('employee_id', $currentRegionEmployees)->orderBy('id')->get();
        }

        $canEdit =  auth()->user()->can(self::EDIT_PERMISSION);
        $canApprove = auth()->user()->can(self::APPROVE_PERMISSION);
        $canReject = auth()->user()->can(self::REJECT_PERMISSION);

        $routeName = $this->routeName;
        $pageTitle = "Termination Management";

        $formAction = $request['formAction'];

        $viewPage = "pages.{$this->viewName}.index";

        $isUpdate = false;
        $row = null;
        if($formAction == 'create_new' || $formAction == 'edit'){
            $viewPage = "pages.{$this->viewName}.create";
            $pageTitle = "Create New Termination";
            if($formAction == 'edit' && $request['row_id']){
                $pageTitle = "Update Termination";
                $isUpdate = true;
                $row = $this->_dbModel::where('uuid',trim($request['row_id']))->first();
            }
        }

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

        $fileTypes = $this->publicFunctions->getFileTypes();

        return view($viewPage,
            compact(
                'permissionCreate',
                'permissionEdit',
                'canApprove',
                'canReject',
                'permissionDelete',
                'routeCreate',
                'routeSave',
                'routeGetData',
                'groupedTypes',
                'routeGetSelect2Route',
                'employees',
                'routeName',
                'pageTitle',
                'isAdmin',
                'canEdit',
                'formAction',
                'isUpdate',
                'row',
                'routeDeleteAttachment',
                'fileTypes',
                'rows'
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
            $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);
            if($isAdmin){
                $rows = $this->_dbModel::orderBy('id')->get();
            }else{
                $currentRegion = $this->employeeServices->getCurrentUserRegionId();
                $currentRegionEmployees = $this->employeeServices->getEmployeesByRegion($currentRegion)->pluck('id')->toArray();
                $rows = $this->_dbModel::whereIn('employee_id', $currentRegionEmployees)->orderBy('id')->get();
            }
            return DataTables::of($rows)

                ->addColumn('employee', function ($row) use($canEdit){
                    $employeeUrl = '#';
                    if($canEdit) {
                        $employeeUrl = route("{$this->routeName}.edit", [$row->employee_id]);
                    }
                    if( isset($row->employee->meta_fields['profile_image']) && !empty($row->employee->meta_fields['profile_image'])):
                        $image = $row->employee->meta_fields['profile_image'];
                        $img =  '<a href="'.$employeeUrl.'" class="avatar avatar-md">
                                    <img src="' . $image . '" class="img-fluid rounded-circle" alt="' . $row->employee->full_name . '">
                                </a>';
                    else:
                        $img = '<div class="d-flex align-items-center justify-content-center avatar avatar-md rounded-circle border border-dashed me-2 flex-shrink-0 text-dark frames">
                                    <i class="fa fa-image text-gray-3 fs-16"></i>
                                </div>';
                    endif;
                    return '<div class="d-flex align-items-center">' . $img . '
                            <div class="ms-2">
                                <p class="mb-0 fs-16"><a href="'.$employeeUrl.'" class="link-dark link-dark link-opacity-50-hover">' . $row->employee->full_name . '</a></p>
                            </div></div>';
                })
                ->addColumn('type', function ($row) {
                    return $row->type->name ?? '';
                })
                ->addColumn('reason', function ($row) {
                    return $row->reason ?? '';
                })
                ->addColumn('notice_date', function ($row) {
                    return date('jS M, Y', strtotime($row->notice_date));
                })
                ->addColumn('termination_date', function ($row) {
                    return !empty($row->termination_date) ? date('jS M, Y', strtotime($row->termination_date)) : '';
                })
                ->addColumn('status', function ($row) {
                    if($row->status) {
                        $status = '<span class="badge bg-success">Approved</span>';
                    }else{
                        $status = '<span class="badge bg-danger">Pending</span>';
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
                    if ($canEdit) {
                        $actions .= '<a href="' . route("{$this->routeName}.termination.edit", $row->uuid) . '"
                        class="btn btn-primary-soft btn-sm me-1"
                        data-bs-toggle="modal" data-bs-target="#addEditFormModal"
                        data-bs-row-id="'. $row->uuid .'"
                        data-bs-reason="'. $row->reason .'"
                        data-bs-type="'. $row->type_id .'"
                        data-bs-notice-date="'. $row->notice_date .'"
                        data-bs-termination-date="'. $row->termination_date .'"
                        data-bs-employee="'. $row->employee_id .'"
                        data-bs-attachments="' . e(json_encode($files)) . '"
                        data-bs-status="'. $row->status .'">
                            <i class="fa fa-edit"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Edit">

                            </i>
                        </a>';
                    }
                    if (auth()->user()->can(self::DELETE_PERMISSION)) {
                        $actions .= '<button data-route="' . route("{$this->routeName}.termination.destroy", $row->uuid) . '"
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
                ->rawColumns(['action', 'employee',  'status', 'attachments']) // Allow raw HTML in action column
                ->make(true);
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
                'selected' => $selected == $child->id,
                'name' => str_repeat('-- ', $level) . $child->name, // Add indentation based on the level
                'children' => $this->formatValuesForSelect($values, $child->id, $level + 1, $selected)
            ];
        }

        return $formatted;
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
        $status = $request->input('status', 0);

        $rules = [
            'row_id' => 'nullable|exists:terminations,uuid',
            'employee_id' => 'required|exists:employees,id',
            'type_id' => 'required|exists:termination_types,id',
            'notice_date' => 'required|date',
            'reason' => 'required|string',
            'termination_date' => 'required|date|after_or_equal:notice_date',
            // Attachments validation
            'attachments' => 'nullable|array', // Ensure attachments is an array
            'attachments.*' => 'file|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx|max:2048', // Each file must be a valid type and max 2MB
        ];

        $validatedData = $request->validate($rules);

        $rowId = $validatedData['row_id'] ?? null;
        $data = Arr::except($validatedData, ['row_id']);

        if($status) {
            $data['approver_id'] = auth()->user()->id;
            $data['status'] = $status;
        }else{
            $data['status'] = $status;
        }

        $employee = Employee::findOrFail($validatedData['employee_id']);

        try {
            // Helper to determine if employee meta should be updated
            $shouldUpdateMeta = $status && $validatedData['termination_date'] <= $today;
            // Check if there's already a pending termination for this employee
            $existing = $this->_dbModel::where('employee_id', $validatedData['employee_id'])
                ->where('status', 0)
                ->where('type_id',  $validatedData['type_id'])
                ->first();

            if ($existing) {
                // If there's a pending termination, update it instead of creating a new one
                $existing->update($data);

                // Check if attachments
                if ($request->hasFile('attachments')) {
                    $attachment = new Attachments();
                    $attachment->saveAttachment($request, $existing, 'termination');
                }

                if($shouldUpdateMeta){
                     $employeeMeta['termination_date'] = $data['termination_date'];
                     $employeeMeta['termination_reason'] = $data['reason'];


                    // Save meta fields dynamically
                    $this->employeeServices->saveEmployeeMeta($employee, $employeeMeta, $request);
                    $this->employeeServices->changeStatus($validatedData['employee_id'], !$status, $request);
                }


                if ($request->ajax()) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Pending termination updated successfully',
                    ]);
                }else {
                    return redirect()->route("{$this->routeName}.termination.list")
                        ->with('success','Pending termination updated successfully.');
                }
            }

            if ($rowId) {
                // Find and update an existing row
                $row = $this->_dbModel::where('uuid', $rowId);
                $row->update($data);
            } else {
                // Create a new record
                $data['user_id'] = auth()->user()->id;
                $row = $this->_dbModel::create($data);
                $this->sendNotificationToEmployee($row);
            }

            // Check if attachments
            if ($request->hasFile('attachments')) {
                $attachment = new Attachments();
                $attachment->saveAttachment($request, $row, 'termination');
            }

            if($shouldUpdateMeta){
                $employeeMeta['termination_date'] = $data['termination_date'];
                $employeeMeta['termination_reason'] = $data['reason'];
                // Save meta fields dynamically
                $this->employeeServices->saveEmployeeMeta($employee, $employeeMeta, $request);
                $this->employeeServices->changeStatus($validatedData['employee_id'], !$status, $request);
            }

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $rowId ? "Record updated successfully" : 'Record created successfully',
                ]);
            }else {
                return redirect()->route("{$this->routeName}.termination.list")
                    ->with('success', $rowId ? "Record updated successfully" : 'Record created successfully');
            }



        } catch (\Exception $exception) {
            \Log::error('Error saving record: ' . $exception->getMessage(), [
                'request_data' => $request->all(),
                'exception' => $exception,
            ]);
            if ($request->ajax()) {
                return response()->json([
                    'error' => true,
                    'message' => 'There was an issue saving the record. Please try again.',
                ], 500);
            }else {
                return redirect()->route("{$this->routeName}.termination.list")
                    ->with('error', 'There was an issue saving the record. Please try again.' . $exception->getMessage());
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
        return redirect()->route("{$this->routeName}.termination.list")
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

            return redirect()->route("{$this->routeName}.termination.list")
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
                $notificationData[] = "<h4 class=\"card-text card-subtitle mb-2 text-muted\">Termination requested has been <span style='color: #0d6efd;'>Added</span> by {$approver}.</h4>";
                $notificationData[] = "<p class=\"card-text\"><strong>Added on:</strong> " . date('D, d M Y') . "</p>";
                $notificationData[] = "<p class=\"card-text\"><strong>Notice on:</strong> " . date('D, d M Y', $row->notice_date) . "</p>";
                $notificationData[] = "<p class=\"card-text\"><strong>Termination date:</strong> " .date('D, d M Y', $row->termination_date) . "</p>";
                if(!empty($row['reason'])) {
                    $notificationData[] = "<p class=\"card-text\"><strong>Reason:</strong> " . $row['reason'] . "</p>";
                }
                $this->publicFunctions->createNotification([
                    'title' => "Termination requested has been added by {$approver}",
                    'type' => 'alert',
                    'content' => implode('', $notificationData),
                    'timestamp' => now(),
                    'user' => $receiver->name,
                    'user_email' => $receiver->email,
                    'actions' => []
                ]);

                $notificationData = ['content' => implode('', $notificationData)];
                $this->publicFunctions->sendNotification($receiver->email, "Termination requested has been added by {$approver}", $notificationData);
            }
        }
    }
}
