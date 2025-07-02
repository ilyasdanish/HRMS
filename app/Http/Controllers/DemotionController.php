<?php

namespace App\Http\Controllers;

use App\Http\Services\EmployeeServices;
use App\Http\Services\PublicFunctions;
use App\Models\Attachments;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeMeta;
use App\Models\Position;
use App\Models\Demotions;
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

class DemotionController extends Controller
{
    const PERMISSION_NAME = 'demotion';
    const ROUTE_NAME = 'employee';
    const VIEW_NAME = 'demotion';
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
     * @var Demotions
     */
    protected Demotions $_dbModel;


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
    function __construct(Demotions $demotion, Department $department, Position $position, EmployeeServices $employeeServices, PublicFunctions $publicFunctions)
    {
        $this->middleware('auth');
        $this->middleware('permission:' . self::LIST_PERMISSION . '|' . self::ADD_PERMISSION . '|' . self::EDIT_PERMISSION . '|' . self::DELETE_PERMISSION, ['only' => ['index', 'show']]);
        $this->middleware('permission:' . self::ADD_PERMISSION, ['only' => ['create', 'store']]);
        $this->middleware('permission:' . self::EDIT_PERMISSION, ['only' => ['edit', 'update']]);
        $this->middleware('permission:' . self::DELETE_PERMISSION, ['only' => ['destroy']]);
        $this->_dbModel = $demotion;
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
        $routeCreate = route("{$this->routeName}.demotion.create");
        $routeGetData = route("{$this->routeName}.demotion.data");
        $routeSave = route("{$this->routeName}.demotion.save.data");
        $routeGetSelect2Route = route("{$this->routeName}.select2.data");

        $routeDeleteAttachment = route("{$this->routeName}.demotion.attachment.destroy", ["attachment_id"]);

        // Departments
        $departments = Department::orderBy('name')->get();
        $groupedDepartments = $this->formatValuesForSelect($departments);

        // Positions
        $positions = Position::orderBy('name')->get();
        $groupedPositions = $this->formatValuesForSelect($positions);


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
        $pageTitle = "Demotions Management";

        $formAction = $request['formAction'];

        $viewPage = "pages.{$this->viewName}.index";


        $isUpdate = false;
        $row = null;
        if($formAction == 'create_new' || $formAction == 'edit'){
            $viewPage = "pages.{$this->viewName}.create";
            $pageTitle = "Create New Demotion";
            if($formAction == 'edit' && $request['row_id']){
                $pageTitle = "Update Demotion";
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
                'canApprove',
                'canReject',
                'permissionDelete',
                'routeCreate',
                'routeSave',
                'routeGetData',
                'groupedDepartments',
                'groupedPositions',
                'routeGetSelect2Route',
                'employees',
                'routeName',
                'pageTitle',
                'isAdmin',
                'canEdit',
                'rows',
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
                ->addColumn('fromDepartment', function ($row) {
                    return $row->fromDepartment->name ?? '';
                })
                ->addColumn('toDepartment', function ($row) {
                    return $row->toDepartment->name ?? '';
                })
                ->addColumn('fromPosition', function ($row) {
                    return $row->fromPosition->name ?? '';
                })
                ->addColumn('toPosition', function ($row) {
                    return $row->toPosition->name ?? '';
                })
                ->addColumn('salaryDecrement', function ($row) {
                    return ($row->salary_decrement && isset($row->employee->meta_fields['paid_currency']) ? $row->employee->meta_fields['paid_currency']  . $row->salary_decrement ?? '' : $row->salary_decrement ?? '');
                })
                ->addColumn('date', function ($row) {
                    return date('jS M, Y', strtotime($row->demotion_date));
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
                        $actions .= '<a href="' . route("{$this->routeName}.demotion.edit", $row->uuid) . '"
                        class="btn btn-primary-soft btn-sm me-1"
                        data-bs-toggle="modal" data-bs-target="#addEditFormModal"
                        data-bs-row-id="'. $row->uuid .'"
                        data-bs-from-department="'. $row->from_department_id .'"
                        data-bs-to-department="'. $row->to_department_id .'"
                        data-bs-from-position="'. $row->from_position_id .'"
                        data-bs-to-position="'. $row->to_position_id .'"
                        data-bs-salary="'. $row->salary_decrement .'"
                        data-bs-date="'. $row->demotion_date .'"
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
                        $actions .= '<button data-route="' . route("{$this->routeName}.demotion.destroy", $row->uuid) . '"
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
        $status = (int)$request->input('status', 0);
        $demotionDate = $request->input('demotion_date');

        // Flags for different types of demotion
        $isDepartmentDemotion = $request->filled(['from_department_id', 'to_department_id']);
        $isPositionDemotion = $request->filled(['from_position_id', 'to_position_id']);
        $isSalaryDemotion = $request->filled('salary_decrement');
        $salaryDecrement = (int) $request->input('salary_decrement');

        // Validation rules
        $rules = [
            'row_id' => 'nullable|exists:demotions,uuid',
            'employee_id' => 'required|exists:employees,id',
            'demotion_date' => 'required|date',

            // Attachments validation
            'attachments' => 'nullable|array', // Ensure attachments is an array
            'attachments.*' => 'file|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx|max:2048', // Each file must be a valid type and max 2MB
        ];

        if ($isDepartmentDemotion) {
            $rules['from_department_id'] = 'required|exists:departments,id';
            $rules['to_department_id'] = 'required|exists:departments,id|different:from_department_id';
        }

        if ($isPositionDemotion) {
            $rules['from_position_id'] = 'required|exists:positions,id';
            $rules['to_position_id'] = 'required|exists:positions,id|different:from_position_id';
        }

        if ($isSalaryDemotion) {
            $rules['salary_decrement'] = 'required|integer|min:1';
        }

        $validated = $request->validate($rules);

        $rowId = $validated['row_id'] ?? null;
        $data = Arr::except($validated, ['row_id']);

        if ($status) {
            $data['approver_id'] = auth()->id();
            $data['status'] = $status;
        }

        $employee = Employee::findOrFail($validated['employee_id']);

        try {
            // Helper to determine if employee meta should be updated
            $shouldUpdateMeta = $status && $demotionDate <= $today;

            // Helper function to update meta
            $updateEmployeeMeta = function ($demotion) use (
                $isDepartmentDemotion, $isPositionDemotion, $isSalaryDemotion,
                $salaryDecrement, $employee, $validated, $request
            ) {
                $meta = [];

                if ($isDepartmentDemotion) {
                    $meta['department_id'] = $validated['to_department_id'];
                }

                if ($isPositionDemotion) {
                    $meta['position_id'] = $validated['to_position_id'];
                }

                if ($isSalaryDemotion && empty($demotion->applied_at)) {
                    $gross = $employee->meta_fields['gross_salary'] - $salaryDecrement;
                    $lastDemotedSalary = $employee->meta_fields['last_demoted_gross_salary'] ?? 0;
                    if ($gross != $lastDemotedSalary) {
                        $meta['gross_salary'] = $gross;
                        $meta['basic_salary'] = round($gross * 0.6);
                        $meta['housing_allowance'] = round($gross * 0.3);
                        $meta['other_allowance'] = round($gross * 0.1);
                        $meta['last_demoted_gross_salary'] = $gross;
                    }
                }
                if(!empty($meta))
                    $this->employeeServices->saveEmployeeMeta($employee, $meta, $request);
            };

            $uploadAttachments = function ($promotion) use($validated, $request, $employee){
                if ($request->hasFile('attachments')) {
                    foreach ($request->file('attachments') as $file) {
                        $filename = time() . '_' . $file->getClientOriginalName(); // Unique filename
                        $path = $file->storeAs('uploads/global/attachments', $filename, 'public');

                        $files= [
                            'record_id' => $promotion->id,
                            'filename' => $file->getClientOriginalName(),
                            'path' => $path,
                            'type' => 'demotion',
                            'filetype' => $file->getClientMimeType(),
                        ];
                        Attachments::create($files);
                    }
                }
            };


            // Check if a pending entry already exists
            $existing = $this->_dbModel::where('employee_id', $validated['employee_id'])
                ->where('status', 0)
                ->when($isDepartmentDemotion, fn($q) => $q->where('from_department_id', $validated['from_department_id'])->where('to_department_id', $validated['to_department_id']))
                ->when($isPositionDemotion, fn($q) => $q->where('from_position_id', $validated['from_position_id'])->where('to_position_id', $validated['to_position_id']))
                ->when($isSalaryDemotion, fn($q) => $q->where('salary_decrement', $validated['salary_decrement']))
                ->first();

            if ($existing) {
                $existing->update($data);

                // Check if attachments
                if ($request->hasFile('attachments')) {
                    $uploadAttachments($existing);
                }

                if ($shouldUpdateMeta) {
                    $updateEmployeeMeta($existing);
                    if (isset($demotion) && empty($existing->applied_at)) {
                        $existing->applied_at = now();
                        $existing->save();
                    }
                }

                if ($request->ajax()) {
                    return response()->json([
                        'success' => true,
                        'message' => "Pending {$this->viewName} updated successfully",
                    ]);
                }else{
                    return redirect()->route("{$this->routeName}.demotions.list")
                        ->with('success', "Pending {$this->viewName} updated successfully");
                }
            }

            if ($rowId) {
                $demotion = $this->_dbModel::where('uuid', $rowId)->first();
                $demotion?->update($data);
            } else {
                $data['user_id'] = auth()->id();
                $demotion = $this->_dbModel::create($data);
            }

            // Check if attachments
            if ($request->hasFile('attachments')) {
                $uploadAttachments($demotion);
            }

            if ($shouldUpdateMeta) {
                $updateEmployeeMeta($demotion);
                if (isset($demotion) && empty($demotion->applied_at)) {
                    $demotion->applied_at = now();
                    $demotion->save();
                }
            }
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $rowId ? 'Record updated successfully' : 'Record created successfully',
                ]);
            }else{
                return redirect()->route("{$this->routeName}.demotions.list")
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
                return redirect()->route("{$this->routeName}.demotions.list")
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
        return redirect()->route("{$this->routeName}.demotions.list")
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

            return redirect()->route("{$this->routeName}.demotions.list")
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
