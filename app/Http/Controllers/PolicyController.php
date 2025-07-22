<?php

namespace App\Http\Controllers;

use App\Http\Services\EmployeeServices;
use App\Http\Services\PolicyServices;
use App\Http\Services\PublicFunctions;
use App\Models\Attachments;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Policy;
use App\Models\Position;
use App\Models\Region;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Yajra\DataTables\Facades\DataTables;

class PolicyController extends Controller
{
    const PERMISSION_NAME = 'policy';
    const ROUTE_NAME = 'policy';
    const VIEW_NAME = 'policy';
    const ADD_PERMISSION = self::PERMISSION_NAME . '-create';
    const EDIT_PERMISSION = self::PERMISSION_NAME . '-edit';
    const VIEW_PERMISSION = self::PERMISSION_NAME . '-view';
    const LIST_PERMISSION = self::PERMISSION_NAME . '-list';
    const DELETE_PERMISSION = self::PERMISSION_NAME . '-delete';

    /**
     * @var Department
     */
    protected Department $department;

    /**
     * @var Position
     */
    protected Position $position;

    /**
     * @var Employee
     */
    protected Employee $employee;

    /**
     * @var Region
     */
    protected Region $region;

    /**
     * @var Policy
     */
    protected Policy $_dbModel;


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

    protected PolicyServices $policyServices;


    /**
     * Display a listing of the resource.
     *
     * @param Policy $policy
     * @param Department $department
     * @param Position $position
     * @param EmployeeServices $employeeServices
     * @param PublicFunctions $publicFunctions
     * @param PolicyServices $policyServices
     */
    function __construct(
        Policy $policy,
        Department $department,
        Position $position,
        EmployeeServices $employeeServices,
        PublicFunctions $publicFunctions,
        PolicyServices $policyServices
    )
    {
        $this->middleware('auth');
        $this->middleware('permission:' . self::LIST_PERMISSION . '|' . self::ADD_PERMISSION . '|' . self::EDIT_PERMISSION . '|' . self::DELETE_PERMISSION, ['only' => ['index', 'show']]);
        $this->middleware('permission:' . self::ADD_PERMISSION, ['only' => ['create', 'store']]);
        $this->middleware('permission:' . self::EDIT_PERMISSION, ['only' => ['edit', 'update']]);
        $this->middleware('permission:' . self::DELETE_PERMISSION, ['only' => ['destroy']]);
        $this->_dbModel = $policy;
        $this->department = $department;
        $this->position = $position;
        $this->employeeServices = $employeeServices;
        $this->policyServices =  $policyServices;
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

        // Departments
        $departments = Department::orderBy('name')->get();
        $groupedDepartments = $this->formatValuesForSelect($departments);

        // Positions
        $positions = Position::orderBy('name')->get();
        $groupedPositions = $this->formatValuesForSelect($positions);

        // Regions
        $regions = Region::orderBy('name')->get();
        $groupedRegions = $this->formatValuesForSelect($regions);

        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);


        $canEdit =  auth()->user()->can(self::EDIT_PERMISSION);

        $routeName = $this->routeName;
        $pageTitle = "Policy Management";

        $formAction = $request['formAction'];

        $viewPage = "pages.{$this->viewName}.index";


        $isUpdate = false;
        $row = null;
        if($formAction == 'create_new' || $formAction == 'edit'){
            $viewPage = "pages.{$this->viewName}.create";
            $pageTitle = "Create New Policy";
            if($formAction == 'edit' && $request['row_id']){
                $pageTitle = "Update Policy";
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
                'groupedDepartments',
                'groupedPositions',
                'groupedRegions',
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
        return $this->policyServices->getAjaxData($request);
    }


    /**
     * Save or update region data for DataTable via AJAX.
     *
     * @param Request $request
     * @return mixed
     */
    public function saveAjaxData(Request $request): mixed
    {
        return $this->policyServices->saveAjaxData($request);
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
     * @param Policy $policy
     * @return View
     */
    public function show(Policy $policy): View
    {
        return view("pages.{$this->viewName}.show",compact('policy'));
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
}
