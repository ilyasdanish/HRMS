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
    const ARCHIVE_PERMISSION = self::PERMISSION_NAME . '-archive';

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

        $routeDeleteAttachment = route("attachment.destroy", ["attachment_id"]);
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
            $employees = Employee::whereNotIn('status', [0]);
        }else{
            $currentRegion = $this->employeeServices->getCurrentUserRegionId();
            $employees = $this->employeeServices->getEmployeesByRegionQuery($currentRegion)
                ->whereNotIn('status', [0]);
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

            $user =  auth()->user();
            // Check if the user has the required permission
            $canEdit =  $user->can(self::EDIT_PERMISSION);
            $canEditEmployee =  $user->can('employee-edit');
            $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);
            $archived = $request->input('archived') == 1;

            $query = $this->_dbModel::query();

            // Filter by archived status
            $query->when($archived, function ($q) {
                $q->where('archived', 1);
            }, function ($q) {
                $q->where('archived', 0);
            });

            if (!$isAdmin) {
                $currentRegion = $this->employeeServices->getCurrentUserRegionId();
                $employeeIds = $this->employeeServices->getEmployeesByRegion($currentRegion)->pluck('id')->toArray();
                $query->whereIn('employee_id', $employeeIds);
            }

            $rows = $query->orderBy('id')->get();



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
                ->addColumn('action', function ($row) use($canEdit, $user){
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
                        data-bs-toggle="modal" data-bs-target="#addEditItemsFormModal"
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
                    if ($user->can(self::ARCHIVE_PERMISSION) && !$row->archived && $row->status !== 'Pending') {
                        $actions .= '<button data-route="' . route("{$this->routeName}.archive", $row->uuid) . '"
                        data-csrf="' . csrf_token() . '"
                        class="btn btn-warning-soft btn-sm me-1 archive-confirm"
                        data-bs-toggle="tooltip"
                        data-bs-placement="top"
                        title="Archive Item">
                            <i class="fa fa-box-archive"></i>
                        </button>';
                    }
                    if ($user->can(self::DELETE_PERMISSION) && $row->status === 'Pending') {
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
                return redirect()->back()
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
                return redirect()->back()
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

        return redirect()->back()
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
    public function destroy($uuid, Request $request)
    {
        $row = $this->_dbModel::where('uuid', $uuid);

        if ($row && $request->ajax()) {
            $row->delete();
            return response()->json(['success' => 'Record deleted successfully']);
        }


        if($row) $row->delete();
        return redirect()->back()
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
}
