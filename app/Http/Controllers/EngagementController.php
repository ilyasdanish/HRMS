<?php

namespace App\Http\Controllers;

use App\Http\Services\DocumentServices;
use App\Http\Services\EmployeeServices;
use App\Http\Services\PublicFunctions;
use App\Models\Attachments;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Policy;
use App\Models\Position;
use App\Models\Region;
use App\Models\Templates;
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

class EngagementController extends Controller
{
    const PERMISSION_NAME = 'engagement';
    const ROUTE_NAME = 'engagement';
    const VIEW_NAME = 'engagement';
    const ADD_PERMISSION = self::PERMISSION_NAME . '-create';
    const EDIT_PERMISSION = self::PERMISSION_NAME . '-edit';
    const VIEW_PERMISSION = self::PERMISSION_NAME . '-view';
    const LIST_PERMISSION = self::PERMISSION_NAME . '-list';
    const DELETE_PERMISSION = self::PERMISSION_NAME . '-delete';

    const NEWSLETTER_PERMISSION_NAME = 'newsletter';
    const NEWSLETTER_ADD_PERMISSION = self::NEWSLETTER_PERMISSION_NAME . '-create';
    const NEWSLETTER_EDIT_PERMISSION = self::NEWSLETTER_PERMISSION_NAME . '-edit';
    const NEWSLETTER_VIEW_PERMISSION = self::NEWSLETTER_PERMISSION_NAME . '-view';
    const NEWSLETTER_LIST_PERMISSION = self::NEWSLETTER_PERMISSION_NAME . '-list';
    const NEWSLETTER_DELETE_PERMISSION = self::NEWSLETTER_PERMISSION_NAME . '-delete';
    const NEWSLETTER_ARCHIVE_PERMISSION = self::NEWSLETTER_PERMISSION_NAME . '-archive';
    const NEWSLETTER_NOTIFICATION_PERMISSION = self::NEWSLETTER_PERMISSION_NAME . '-notification';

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


    /**
     * @var DocumentServices
     */
    protected DocumentServices $documentServices;


    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    function __construct(
        Policy $policy,
        Department $department,
        Position $position,
        EmployeeServices $employeeServices,
        PublicFunctions $publicFunctions,
        DocumentServices $documentServices,
    )
    {
        $this->middleware('auth');
        $this->middleware('permission:' .
            self::LIST_PERMISSION . '|' .
            self::NEWSLETTER_LIST_PERMISSION . '|' .
            self::ADD_PERMISSION . '|' .
            self::NEWSLETTER_ADD_PERMISSION . '|' .
            self::EDIT_PERMISSION . '|' .
            self::NEWSLETTER_EDIT_PERMISSION . '|' .
            self::DELETE_PERMISSION . '|' .
            self::NEWSLETTER_DELETE_PERMISSION
            ,
            ['only' => ['index', 'show']]
        );
        $this->middleware('permission:' . self::ADD_PERMISSION, ['only' => ['create', 'store']]);
        $this->middleware('permission:' . self::EDIT_PERMISSION, ['only' => ['edit', 'update']]);
        $this->middleware('permission:' . self::DELETE_PERMISSION, ['only' => ['destroy']]);
        $this->_dbModel = $policy;
        $this->department = $department;
        $this->position = $position;
        $this->employeeServices = $employeeServices;
        $this->publicFunctions = $publicFunctions;
        $this->documentServices = $documentServices;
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

        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);

        if($isAdmin){
            $rows = $this->_dbModel::orderBy('id')->get();
        }else{
            $currentRegion = $this->employeeServices->getCurrentUserRegionId();
            $currentRegionEmployees = $this->employeeServices->getEmployeesByRegion($currentRegion)->pluck('id')->toArray();
            $rows = $this->_dbModel::whereIn('employee_id', $currentRegionEmployees)->orderBy('id')->get();
        }

        $canEdit =  auth()->user()->can(self::EDIT_PERMISSION);

        $routeName = $this->routeName;
        $pageTitle = $request['pageTitle'] ?? "Engagement";
        $pageDescription = "Add company values, set up custom employee surveys, and upload newsletters to keep the team informed and involved.";

        $formAction = $request['formAction'];

        $viewPage = "pages.{$this->viewName}.index";


        $isUpdate = false;
        $row = null;
        if($formAction == 'create_new' || $formAction == 'edit'){
            $viewPage = "pages.{$this->viewName}.create";
            if($formAction == 'edit' && $request['row_id']){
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

        $existingTemplates = Templates::where('type', 'Survey')->orderBy('id')->get();

        $documentStatuses = $this->documentServices->getStatuses();
        $groupedRegions = $this->documentServices->getRegions();

        return view($viewPage,
            compact(
                'pageDescription',
                'employees',
                'routeName',
                'pageTitle',
                'isAdmin',
                'canEdit',
                'rows',
                'row',
                'isUpdate',
                'fileTypes',
                'existingTemplates',
                'documentStatuses',
                'groupedRegions',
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

            $rows = $this->_dbModel::orderBy('name')->get();
            return DataTables::of($rows)
                ->addIndexColumn() // Automatically adds a serial number column
                ->addColumn('status', function ($row) {
                    return $row->status == 1 ? "<span class='badge bg-success p-2'>Active</span>" : "<span class='badge bg-danger p-2'>In-Active</span>";
                })
                ->addColumn('department', function ($row) {
                    $names = $row->departments->pluck('name')->toArray();
                    return implode(', ', array_map('e', $names)); // Escape for HTML
                })
                ->addColumn('position', function ($row) {
                    $names = $row->positions->pluck('name')->toArray();
                    return implode(', ', array_map('e', $names)); // Escape for HTML
                })
                ->addColumn('region', function ($row) {
                    $names = $row->regions->pluck('name')->toArray();
                    return implode(', ', array_map('e', $names)); // Escape for HTML
                })
                ->addColumn('employee', function ($row) {
                    $names = $row->employees->pluck('full_name')->toArray();
                    return implode(', ', array_map('e', $names)); // Escape for HTML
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
                ->addColumn('action', function ($row) {
                    $actions = '';
                    $departments = '';
                    $positions = '';
                    $regions = '';
                    $employees = '';
                    $departmentIds = $row->departments->pluck('id')->toArray();
                    $positionIds = $row->positions->pluck('id')->toArray();
                    $regionIds = $row->regions->pluck('id')->toArray();
                    $employeeIds = $row->employees->pluck('id')->toArray();
                    if(!empty($departmentIds))
                        $departments = implode(',', $departmentIds);
                    if(!empty($positionIds))
                        $positions = implode(',', $positionIds);
                    if(!empty($regionIds))
                        $regions = implode(',', $regionIds);
                    if(!empty($employeeIds))
                        $employees = implode(',', $employeeIds);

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


                    if (auth()->user()->can(self::EDIT_PERMISSION)) {
                        $actions .= '<a href="' . route("{$this->routeName}.edit", $row->id) . '"
                        class="btn btn-primary-soft btn-sm me-1"
                        data-bs-toggle="modal" data-bs-target="#addEditFormModal"
                        data-bs-row-id="' . $row->id . '"
                        data-bs-name="' . e($row->name) . '"
                        data-bs-department="' .$departments . '"
                        data-bs-position="' . $positions .'"
                        data-bs-region="' . $regions .'"
                        data-bs-employee="' . $employees .'"
                        data-bs-attachments="' . e(json_encode($files)) . '"
                        data-bs-status="' . e($row->status) . '">
                            <i class="fa fa-edit"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Edit ' . e($row->name) . '">

                            </i>
                        </a>';
                    }
                    if (auth()->user()->can(self::DELETE_PERMISSION)) {
                        $actions .= '<button data-route="' . route("{$this->routeName}.destroy", $row->id) . '"
                        data-csrf="' . csrf_token() . '"
                        class="btn btn-danger-soft btn-sm me-1 delete-confirm"
                        data-bs-toggle="tooltip"
                        data-bs-placement="top"
                        title="Delete ' . e($row->name) . '">
                            <i class="fa fa-trash"></i>
                        </button>';
                    }

                    return $actions;
                })
                ->rawColumns(['status', 'action', 'attachments']) // Allow raw HTML in action column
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
        $policyDate = $request->input('date', now());

        // Validation rules
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:policy,name,' . $request->row_id, // Ensure 'name' is unique, but exclude current row if updating
            'row_id' => 'nullable|exists:policy,id', // Validate that 'row_id' exists if provided
        ], [
            // Custom error messages
            'name.required' => 'The name field is required.',
            'name.unique' => 'The name has already been taken.',
            'row_id.exists' => 'The selected position ID does not exist.',
        ]);

        $rowId = $validated['row_id'] ?? null;
        $data = Arr::except($validated, ['row_id']);
        $data['user_id'] = auth()->id();
        $data['status'] = $status;

        DB::beginTransaction(); // Start the transaction
        try {

            if ($rowId) {
                // Find and update existing row if 'row_id' is provided
                $row = $this->_dbModel::findOrFail($rowId);
                $row->update($data); // Update the record with the provided data
            } else {
                // Create a new row if 'row_id' is not provided
                $row = $this->_dbModel::create($data); // Create new record
            }


            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $filename = time() . '_' . $file->getClientOriginalName(); // Unique filename
                    $path = $file->storeAs('uploads/global/attachments', $filename);

                    $files= [
                        'record_id' => $row->id,
                        'filename' => $file->getClientOriginalName(),
                        'path' => $path,
                        'type' => 'policy',
                        'filetype' => $file->getClientMimeType(),
                    ];
                    Attachments::create($files);
                }
            }

            $row->departments()->sync($request->input('department_id', []));
            $row->positions()->sync($request->input('position_id', []));
            $row->regions()->sync($request->input('region_id', []));
            $row->employees()->sync($request->input('employee_id', []));

            DB::commit(); // Commit the transaction if everything is successful

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $rowId ? "{$this->viewName} updated successfully" :  "{$this->viewName} create successfully",
                ]);
            }else{
                return redirect()->route("{$this->routeName}.list")
                    ->with('success', $rowId ? "{$this->viewName} updated successfully" :  "{$this->viewName} create successfully");
            }

        } catch (\Exception $e) {
            DB::rollBack(); // Rollback the transaction if there is any error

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

    public function getCompanyNewsletterAjaxData($type, Request $request)
    {
        return $this->documentServices->getAjaxData($type, $request);
    }
}
