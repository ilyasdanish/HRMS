<?php

namespace App\Http\Controllers;

use App\Http\Services\EmployeeServices;
use App\Http\Services\PublicFunctions;
use App\Models\Attachments;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeMeta;
use App\Models\Position;
use App\Models\Promotions;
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

class PromotionController extends Controller
{
    const PERMISSION_NAME = 'promotion';
    const ROUTE_NAME = 'employee';
    const VIEW_NAME = 'promotion';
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
     * @var Promotions
     */
    protected Promotions $_dbModel;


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
    function __construct(Promotions $promotion, Department $department, Position $position, EmployeeServices $employeeServices, PublicFunctions $publicFunctions)
    {
        $this->middleware('auth');
        $this->middleware('permission:' . self::LIST_PERMISSION . '|' . self::ADD_PERMISSION . '|' . self::EDIT_PERMISSION . '|' . self::DELETE_PERMISSION, ['only' => ['index', 'show']]);
        $this->middleware('permission:' . self::ADD_PERMISSION, ['only' => ['create', 'store']]);
        $this->middleware('permission:' . self::EDIT_PERMISSION, ['only' => ['edit', 'update']]);
        $this->middleware('permission:' . self::DELETE_PERMISSION, ['only' => ['destroy']]);
        $this->_dbModel = $promotion;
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
        $routeCreate = route("{$this->routeName}.promotion.create");
        $routeGetData = route("{$this->routeName}.promotion.data");
        $routeSave = route("{$this->routeName}.promotion.save.data");
        $routeGetSelect2Route = route("{$this->routeName}.select2.data");

        $routeDeleteAttachment = route("{$this->routeName}.promotion.attachment.destroy", ["attachment_id"]);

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

        $pageTitle = "Promotion Management";

        $formAction = $request['formAction'];

        $viewPage = "pages.{$this->viewName}.index";


        $isUpdate = false;
        $row = null;
        if($formAction == 'create_new' || $formAction == 'edit'){
            $viewPage = "pages.{$this->viewName}.create";
            $pageTitle = "Create New Promotion";
            if($formAction == 'edit' && $request['row_id']){
                $pageTitle = "Update Promotion";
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
                'groupedDepartments',
                'groupedPositions',
                'routeGetSelect2Route',
                'employees',
                'routeName',
                'pageTitle',
                'isAdmin',
                'canEdit',
                'formAction',
                'isUpdate',
                'row',
                'rows',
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
                ->addColumn('salaryIncrement', function ($row) {
                    return ($row->salary_increment && isset($row->employee->meta_fields['paid_currency']) ? $row->employee->meta_fields['paid_currency']  . $row->salary_increment ?? '' : $row->salary_increment ?? '');
                })
                ->addColumn('date', function ($row) {
                    return date('jS M, Y', strtotime($row->promotion_date));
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
                        $actions .= '<a href="' . route("{$this->routeName}.promotion.edit", $row->uuid) . '"
                        class="btn btn-primary-soft btn-sm me-1 editPopupButton"
                        data-bs-toggle="modal" data-bs-target="#addEditFormModal"
                        data-bs-row-id="'. $row->uuid .'"
                        data-bs-from-department="'. $row->from_department_id .'"
                        data-bs-to-department="'. $row->to_department_id .'"
                        data-bs-from-position="'. $row->from_position_id .'"
                        data-bs-to-position="'. $row->to_position_id .'"
                        data-bs-salary="'. $row->salary_increment .'"
                        data-bs-date="'. $row->promotion_date .'"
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
                        $actions .= '<button data-route="' . route("{$this->routeName}.promotion.destroy", $row->uuid) . '"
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
        $promotionDate = $request->input('promotion_date');

        // Flags for different types of promotion
        $isDepartmentPromotion = $request->filled(['from_department_id', 'to_department_id']);
        $isPositionPromotion = $request->filled(['from_position_id', 'to_position_id']);
        $isSalaryPromotion = $request->filled('salary_increment');
        $salaryIncrement = (int) $request->input('salary_increment');

        // Validation rules
        $rules = [
            'row_id' => 'nullable|exists:promotions,uuid',
            'employee_id' => 'required|exists:employees,id',
            'promotion_date' => 'required|date',

            // Attachments validation
            'attachments' => 'nullable|array', // Ensure attachments is an array
            'attachments.*' => 'file|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx|max:2048', // Each file must be a valid type and max 2MB
        ];

        if ($isDepartmentPromotion) {
            $rules['from_department_id'] = 'required|exists:departments,id';
            $rules['to_department_id'] = 'required|exists:departments,id|different:from_department_id';
        }

        if ($isPositionPromotion) {
            $rules['from_position_id'] = 'required|exists:positions,id';
            $rules['to_position_id'] = 'required|exists:positions,id|different:from_position_id';
        }

        if ($isSalaryPromotion) {
            $rules['salary_increment'] = 'required|integer|min:1';
        }

        $validated = $request->validate($rules);

        $rowId = $validated['row_id'] ?? null;
        $data = Arr::except($validated, ['row_id']);

        if ($status) {
            $data['approver_id'] = auth()->id();
            $data['status'] = $status;
        }else{
            $data['status'] = $status;
        }

        $employee = Employee::findOrFail($validated['employee_id']);

        try {
            // Helper to determine if employee meta should be updated
            $shouldUpdateMeta = $status && $promotionDate <= $today;

            // Helper function to update meta
            $updateEmployeeMeta = function ($promotion) use (
                $isDepartmentPromotion, $isPositionPromotion, $isSalaryPromotion,
                $salaryIncrement, $employee, $validated, $request
            ) {
                $meta = [];

                if ($isDepartmentPromotion) {
                    $meta['department_id'] = $validated['to_department_id'];
                }

                if ($isPositionPromotion) {
                    $meta['position_id'] = $validated['to_position_id'];
                }

                if ($isSalaryPromotion && empty($promotion->applied_at)) {
                    $gross = $employee->meta_fields['gross_salary'] + $salaryIncrement;
                    $lastPromotedSalary = $employee->meta_fields['last_promoted_gross_salary'] ?? 0;
                    if ($gross != $lastPromotedSalary) {
                        $meta['gross_salary'] = $gross;
                        $meta['basic_salary'] = round($gross * 0.6);
                        $meta['housing_allowance'] = round($gross * 0.3);
                        $meta['other_allowance'] = round($gross * 0.1);
                        $meta['last_promoted_gross_salary'] = $gross;
                    }
                }
                if(!empty($meta))
                    $this->employeeServices->saveEmployeeMeta($employee, $meta, $request);
            };


            // Check if a pending entry already exists
            $existing = $this->_dbModel::where('employee_id', $validated['employee_id'])
                ->where('status', 0)
                ->when($isDepartmentPromotion, fn($q) => $q->where('from_department_id', $validated['from_department_id'])->where('to_department_id', $validated['to_department_id']))
                ->when($isPositionPromotion, fn($q) => $q->where('from_position_id', $validated['from_position_id'])->where('to_position_id', $validated['to_position_id']))
                ->when($isSalaryPromotion, fn($q) => $q->where('salary_increment', $validated['salary_increment']))
                ->first();

            if ($existing) {
                $existing->update($data);

                // Check if attachments
                if ($request->hasFile('attachments')) {
                    $attachment = new Attachments();
                    $attachment->saveAttachment($request, $existing, 'promotion');
                }

                if ($shouldUpdateMeta) {
                    $updateEmployeeMeta($existing);
                    // Add applied_at if not already set
                    if (empty($existing->applied_at)) {
                        $existing->applied_at =  now();
                        $existing->save();
                    }
                }

                if ($request->ajax()) {
                    return response()->json([
                        'success' => true,
                        'message' => "Pending {$this->viewName} updated successfully",
                    ]);
                }else{
                    return redirect()->route("{$this->routeName}.promotions.list")
                        ->with('success', "Pending {$this->viewName} updated successfully");
                }
            }

            if ($rowId) {
                $promotion = $this->_dbModel::where('uuid', $rowId)->first();
                $promotion?->update($data);
            } else {
                $data['user_id'] = auth()->id();
                $promotion = $this->_dbModel::create($data);

                $this->sendNotificationToEmployee($promotion);
            }

            // Check if attachments
            if ($request->hasFile('attachments')) {
                $attachment = new Attachments();
                $attachment->saveAttachment($request, $promotion, 'promotion');
            }

            if ($shouldUpdateMeta) {
                $updateEmployeeMeta($promotion);
                if (isset($promotion) && empty($promotion->applied_at)) {
                    $promotion->applied_at =  now();
                    $promotion->save();
                }
            }
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $rowId ? 'Record updated successfully' : 'Record created successfully',
                ]);
            }else{
                return redirect()->route("{$this->routeName}.promotions.list")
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
                return redirect()->route("{$this->routeName}.promotions.list")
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
        return redirect()->route("{$this->routeName}.promotions.list")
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

            return redirect()->route("{$this->routeName}.promotions.list")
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
                $notificationData[] = "<h2 class=\"card-text text-success\">Congratulations on Your Promotion!</h2>";
                $notificationData[] = "<h4 class=\"card-text card-subtitle mb-2 text-muted\">A promotion has been <span style='color: #0d6efd;'>approved</span> and recorded by {$approver}.</h4>";
                $notificationData[] = "<p class=\"card-text\"><strong>Recorded on:</strong> " . date('D, d M Y') . "</p>";

                // Department change (if applicable)
                if (!empty($row->to_department_id)) {
                    $notificationData[] = "<p class=\"card-text\"><strong>Department Change:</strong></p>";
                    $notificationData[] = "<ul>
                        <li><strong>From:</strong> {$row->fromDepartment->name}</li>
                        <li><strong>To:</strong> {$row->toDepartment->name}</li>
                    </ul>";
                }

                // Position change (if applicable)
                if (!empty($row->to_position_id)) {
                    $notificationData[] = "<p class=\"card-text\"><strong>Position Change:</strong></p>";
                    $notificationData[] = "<ul>
                        <li><strong>From:</strong> {$row->fromPosition->name}</li>
                        <li><strong>To:</strong> {$row->toPosition->name}</li>
                    </ul>";
                }

                // Salary increase (if any)
                if (!empty($row->salary_increment)) {
                    $notificationData[] = "<p class=\"card-text\"><strong>Salary Increase:</strong> {$row->salary_increment}</p>";
                }

                $notificationData[] = "<p class=\"card-text\"><strong>Effective from:</strong> " . date('D, d M Y', $row->promotion_date) . "</p>";

                $notificationData[] = "<p class=\"card-text\">We appreciate your hard work and dedication. Keep striving for excellence!</p>";


                $this->publicFunctions->createNotification([
                    'title' => "A Promotion requested has been added by {$approver}",
                    'type' => 'alert',
                    'content' => implode('', $notificationData),
                    'timestamp' => now(),
                    'user' => $receiver->name,
                    'user_email' => $receiver->email,
                    'actions' => []
                ]);

                $notificationData = ['content' => implode('', $notificationData)];
                $this->publicFunctions->sendNotification($receiver->email, "Congratulations on Your Promotion!", $notificationData);
            }
        }
    }
}
