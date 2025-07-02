<?php

namespace App\Http\Controllers;

use App\Http\Services\EmployeeServices;
use App\Http\Services\PublicFunctions;
use App\Models\Attachments;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeMeta;
use App\Models\Position;
use App\Models\Resignation;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Yajra\DataTables\Facades\DataTables;

class ResignationController extends Controller
{
    const PERMISSION_NAME = 'resignation';
    const ROUTE_NAME = 'employee';
    const VIEW_NAME = 'resignation';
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
     * @var Resignation
     */
    protected Resignation $_dbModel;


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
    function __construct(
        Resignation $resignation,
        Department $department,
        Position $position,
        EmployeeServices $employeeServices,
        PublicFunctions $publicFunctions)
    {
        $this->middleware('auth');
        $this->middleware('permission:' .
            self::LIST_OTHER_PERMISSION . '|' .
            self::ADD_OTHER_PERMISSION . '|' .
            self::EDIT_OTHER_PERMISSION . '|' .
            self::DELETE_OTHER_PERMISSION,
            ['only' => ['index', 'show']]
        );

        $this->middleware('permission:' .
            self::LIST_PERMISSION . '|' .
            self::ADD_PERMISSION . '|' .
            self::EDIT_PERMISSION . '|' .
            self::DELETE_PERMISSION,
            ['only' => ['list', 'show']]
        );

        $this->middleware('permission:' . self::ADD_PERMISSION, ['only' => ['createSelf', 'store']]);
        $this->middleware('permission:' . self::ADD_OTHER_PERMISSION, ['only' => ['create', 'store']]);
        $this->middleware('permission:' . self::EDIT_PERMISSION, ['only' => ['editSelf', 'update']]);
        $this->middleware('permission:' . self::EDIT_OTHER_PERMISSION, ['only' => ['edit', 'update']]);
        $this->middleware('permission:' . self::DELETE_PERMISSION. '|' . self::DELETE_OTHER_PERMISSION, ['only' => ['destroy']]);

        $this->_dbModel = $resignation;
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
        $formAction = $request['formAction'];
        $isSelf = $request['loginAction'] ?? false;
        $creatRoute = $isSelf ? 'resignation.create' : "{$this->routeName}.resignation.create";
        $getDataRoute = $isSelf ? 'resignation.data' : "{$this->routeName}.resignation.data";
        $saveRoute = $isSelf ? 'resignation.save.data' : "{$this->routeName}.resignation.save.data";
        $permissionCreate = self::ADD_PERMISSION;
        $permissionOtherCreate = self::ADD_OTHER_PERMISSION;
        $permissionEdit = self::EDIT_PERMISSION;
        $permissionOtherEdit = self::EDIT_OTHER_PERMISSION;
        $permissionDelete = self::DELETE_PERMISSION;
        $permissionOtherDelete = self::DELETE_OTHER_PERMISSION;
        $routeCreate = route($creatRoute);
        $routeGetData = route($getDataRoute);
        $routeSave = route($saveRoute);
        $routeGetSelect2Route = route("{$this->routeName}.select2.data");

        $routeDeleteAttachment = route("{$this->routeName}.resignation.attachment.destroy", ["attachment_id"]);

        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);

        $canEdit =  auth()->user()->can($permissionEdit) || auth()->user()->can($permissionOtherEdit);
        $canApprove = auth()->user()->can(self::APPROVE_PERMISSION);
        $canReject = auth()->user()->can(self::REJECT_PERMISSION);

        $routeName = $this->routeName;
        $pageTitle = "Resignation Management";


        $viewPage = "pages.{$this->viewName}.index";


        $isUpdate = false;
        $row = null;
        if($formAction == 'create_new' || $formAction == 'edit'){
            $viewPage = "pages.{$this->viewName}.create";
            $pageTitle = "Create New Resignation";
            if( $formAction == 'edit' && $request['row_id']){
                $pageTitle = "Update Resignation";
                $isUpdate = true;
                $rowQuery = $this->_dbModel::where('uuid', trim($request['row_id']));

                if ($isSelf) {
                    $employeeId = auth()->user()->employee_id;
                    $rowQuery->where('employee_id', $employeeId);
                }

                $row = $rowQuery->first();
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
                'permissionOtherCreate',
                'permissionEdit',
                'permissionOtherEdit',
                'canApprove',
                'canReject',
                'permissionDelete',
                'permissionOtherDelete',
                'routeCreate',
                'routeSave',
                'routeGetData',
                'routeGetSelect2Route',
                'employees',
                'routeName',
                'pageTitle',
                'isAdmin',
                'canEdit',
                'formAction',
                'isUpdate',
                'row',
                'fileTypes',
                'isSelf',
                'routeDeleteAttachment'
            )
        );
    }

    public function list(Request $request): View
    {
        $request['loginAction'] = 'self';
        return $this->index($request);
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

            $isSelf = $request['loginAction'] ?? false;

            $user  = auth()->user();
            $currentEmployeeId  = auth()->user()->employee_id;

            $permissionOtherList = self::LIST_OTHER_PERMISSION;
            $permissionCreate = self::ADD_PERMISSION;
            $permissionOtherCreate = self::ADD_OTHER_PERMISSION;
            $permissionEdit = self::EDIT_PERMISSION;
            $permissionOtherEdit = self::EDIT_OTHER_PERMISSION;
            $permissionDelete = self::DELETE_PERMISSION;
            $permissionOtherDelete = self::DELETE_OTHER_PERMISSION;

            // Check if the user has the required permission
            $canEdit =  $user->can($permissionEdit);
            $canEditOther =  $user->can($permissionOtherEdit);
            $canDelete =  $user->can($permissionDelete);
            $canDeleteOther =  $user->can($permissionOtherDelete);
            $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);



            if($isAdmin && !$isSelf){
                $rows = $this->_dbModel::orderBy('id', 'desc')->get();
            }else if( $isSelf ){
                $rows = $this->_dbModel::where('employee_id', $user->employee_id)->orderBy('id', 'desc')->get();
            }else if( $permissionOtherList ){
                $currentRegion = $this->employeeServices->getCurrentUserRegionId();
                $currentRegionEmployees = $this->employeeServices->getEmployeesByRegion($currentRegion)->pluck('id')->toArray();
                $rows = $this->_dbModel::whereIn('employee_id', $currentRegionEmployees)->orderBy('id', 'desc')->get();
            }else{
                $rows = $this->_dbModel::where('employee_id', $user->employee_id)->orderBy('id', 'desc')->get();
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
                ->addColumn('approver_id', function ($row) use($canEdit){
                    if(!$row->approver)
                        return null;
                    $employeeUrl = '#';
                    if($canEdit) {
                        $employeeUrl = route("{$this->routeName}.edit", [$row->approver->employee->id]);
                    }
                    if( isset($row->approver->employee->meta_fields['profile_image']) && !empty($row->approver->employee->meta_fields['profile_image'])):
                        $image = $row->approver->employee->meta_fields['profile_image'];
                        $img =  '<a href="'.$employeeUrl.'" class="avatar avatar-md">
                                    <img src="' . $image . '" class="img-fluid rounded-circle" alt="' . $row->approver->employee->full_name . '">
                                </a>';
                    else:
                        $img = '<div class="d-flex align-items-center justify-content-center avatar avatar-md rounded-circle border border-dashed me-2 flex-shrink-0 text-dark frames">
                                    <i class="fa fa-image text-gray-3 fs-16"></i>
                                </div>';
                    endif;
                    return '<div class="d-flex align-items-center">' . $img . '
                            <div class="ms-2">
                                <p class="mb-0 fs-16"><a href="'.$employeeUrl.'" class="link-dark link-dark link-opacity-50-hover">' . $row->approver->employee->full_name . '</a></p>
                            </div></div>';
                })
                ->addColumn('reason', function ($row) {
                    return Str::words($row->reason ?? '', 20, '...');
                })
                ->addColumn('notice_date', function ($row) {
                    return date('jS M, Y', strtotime($row->notice_date));
                })
                ->addColumn('resignation_date', function ($row) {
                    return !empty($row->resignation_date) ? date('jS M, Y', strtotime($row->resignation_date)) : '';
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
                ->addColumn('action', function ($row) use(
                    $canEdit,
                    $canEditOther,
                    $currentEmployeeId,
                    $canDeleteOther,
                    $canDelete,
                    $isSelf
                ){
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
                    if ( ($canEditOther || ($canEdit && $row->employee_id == $currentEmployeeId) ) && !$row->status ) {
                        $actions .= '<a href="' . route($isSelf ? "resignation.edit" : "{$this->routeName}.resignation.edit", $row->uuid) . '"
                            class="btn btn-primary-soft btn-sm me-1"
                            data-bs-toggle="modal" data-bs-target="#addEditFormModal"
                            data-bs-row-id="'. $row->uuid .'"
                            data-bs-reason="'. $row->reason .'"
                            data-bs-notice-date="'. $row->notice_date .'"
                            data-bs-resignation-date="'. $row->resignation_date .'"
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
                    if ( ($canDeleteOther || ( $canDelete && $row->employee_id == $currentEmployeeId ) )) {
                        $actions .= '<button data-route="' . route($isSelf ? "resignation.destroy" : "{$this->routeName}.resignation.destroy", $row->uuid) . '"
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
                ->rawColumns(['action', 'employee', 'approver_id',  'status', 'attachments']) // Allow raw HTML in action column
                ->make(true);
        }
    }

    public function getAjaxDataSelf(Request $request){
        $request['loginAction'] = 'self';
        return $this->getAjaxData($request);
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
        $resignationDate = $request->input('resignation_date');
        $employeeId = $request->input('employee_id');

        $isSelf = $request['loginAction'] ?? false;

        $rules = [
            'row_id' => 'nullable|exists:resignations,uuid',
            'notice_date' => 'required|date',
            'reason' => 'required|string',
            // Attachments validation
            'attachments' => 'nullable|array', // Ensure attachments is an array
            'attachments.*' => 'file|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx|max:2048', // Each file must be a valid type and max 2MB
        ];

        if(!empty($employeeId)){
            $rules['employee_id'] = 'required|exists:employees,id';
        }

        if(!empty($resignationDate)){
            $rules['resignation_date'] = 'required|date|after_or_equal:notice_date';
        }



        $validatedData = $request->validate($rules);

        if(empty($employeeId)){
            $validatedData['employee_id'] = auth()->user()->employee_id;
        }

        $rowId = $validatedData['row_id'] ?? null;
        $data = Arr::except($validatedData, ['row_id']);


        if($status) {
            $data['approver_id'] = auth()->user()->id;
            $data['status'] = $status;
        }else{
            $data['status'] = $status;
        }

        $employee = Employee::findOrFail($validatedData['employee_id']);

        // Helper to determine if employee meta should be updated
        $shouldUpdateMeta = $status && $validatedData['resignation_date'] <= $today;

        try {

            // Check if there's already a pending resignation for this employee
            $existing = $this->_dbModel::where('employee_id', $validatedData['employee_id'])
                ->where('status', 0)
                ->first();

            if ($existing) {
                // If there's a pending resignation, update it instead of creating a new one
                $existing->update($data);

                // Check if attachments
                if ($request->hasFile('attachments')) {
                    $attachment = new Attachments();
                    $attachment->saveAttachment($request, $existing, 'resignation');
                }

                if($shouldUpdateMeta){
                     $employeeMeta['resignation_date'] = $data['resignation_date'];
                     $employeeMeta['resignation_reason'] = $data['reason'];


                    // Save meta fields dynamically
                    $this->employeeServices->saveEmployeeMeta($employee, $employeeMeta, $request);
                    $this->employeeServices->changeStatus($validatedData['employee_id'], !$status, $request);

                    $this->sendNotificationToEmployee($existing);
                }


                if ($request->ajax()) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Pending resignation updated successfully',
                    ]);
                }else {
                    return redirect()->route($isSelf ? "resignation.list" : "{$this->routeName}.resignation.list")
                        ->with('success','Pending resignation updated successfully.');
                }
            }

            if ($rowId) {
                // Find and update an existing row
                $resignation = $this->_dbModel::where('uuid', $rowId);
                $resignation->update($data);
            } else {
                // Create a new record
                $data['user_id'] = auth()->user()->id;
                $resignation = $this->_dbModel::create($data);

                $this->sendNotificationToManagers($resignation);
            }

            // Check if attachments
            if ($request->hasFile('attachments')) {
                $attachment = new Attachments();
                $attachment->saveAttachment($request, $resignation, 'resignation');
            }

            if($shouldUpdateMeta){
                $employeeMeta['resignation_date'] = $data['resignation_date'];
                $employeeMeta['resignation_reason'] = $data['reason'];
                // Save meta fields dynamically
                $this->employeeServices->saveEmployeeMeta($employee, $employeeMeta, $request);
                $this->employeeServices->changeStatus($validatedData['employee_id'], !$status, $request);

                $this->sendNotificationToEmployee($resignation);
            }

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $rowId ? "Record updated successfully" : 'Record created successfully',
                ]);
            }else {
                return redirect()->route($isSelf ? "resignation.list" : "{$this->routeName}.resignation.list")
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
                return redirect()->route($isSelf ? "resignation.list" : "{$this->routeName}.resignation.list")
                    ->with('error', 'There was an issue saving the record. Please try again.' . $exception->getMessage());
            }
        }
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
        return redirect()->route("{$this->routeName}.resignation.list")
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

    protected function sendNotificationToManagers($row){
        $employee = $row->employee;
        $regionEmployees = $this->employeeServices->getEmployeesByRegion($employee->region_id);
        $notifiers = [];
        foreach ($regionEmployees as $approver){
            $user = $approver->user;
            if($employee->id != $approver->id && $user && $user->can('resignation-approve'))  {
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
                $notificationData[] = "<h4 class=\"card-text card-subtitle mb-2 text-muted\">A new <span style='color: #0d6efd;'>Resignation</span> request has been added.</h4>";
                $notificationData[] = "<p class=\"card-text\"><strong>Added by:</strong> {$employee->full_name}</p>";
                $notificationData[] = "<p class=\"card-text\"><strong>Added on:</strong> " . date('D, d M Y') . "</p>";
                $notificationData[] = "<p class=\"card-text\"><strong>Reason:</strong> " . $row->reason . "</p>";

                $url = route("{$this->routeName}.resignation.view", $row->uuid);
                $notificationData[] = '<p>&nbsp;</p><p class="card-text"><a class="btn btn-primary" href="' . $url . '">Click here to view the request details.</a></p>';
                $this->publicFunctions->createNotification([
                    'title' => "A new resignation request has been included within your system.",
                    'type' => 'alert',
                    'content' => implode('', $notificationData),
                    'timestamp' => now(),
                    'user' => $receiver->name,
                    'user_email' => $receiver->email,
                    'actions' => []
                ]);

                $notificationData = ['content' => implode('', $notificationData)];

                $this->publicFunctions->sendNotification($receiver->email, "A new resignation request has been added for approval.", $notificationData);
            }
        }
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
                $notificationData[] = "<h4 class=\"card-text card-subtitle mb-2 text-muted\">Resignation requested has been <span style='color: #0d6efd;'>Approved</span> by {$approver}.</h4>";
                $notificationData[] = "<p class=\"card-text\"><strong>Approved on:</strong> " . date('D, d M Y') . "</p>";
                $this->publicFunctions->createNotification([
                    'title' => "Resignation requested has been approved by {$approver}",
                    'type' => 'alert',
                    'content' => implode('', $notificationData),
                    'timestamp' => now(),
                    'user' => $receiver->name,
                    'user_email' => $receiver->email,
                    'actions' => []
                ]);

                $notificationData = ['content' => implode('', $notificationData)];
                $this->publicFunctions->sendNotification($receiver->email, "Resignation approved", $notificationData);
            }
        }
    }
}
