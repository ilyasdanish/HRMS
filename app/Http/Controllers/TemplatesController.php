<?php

namespace App\Http\Controllers;

use App\Http\Services\EmployeeServices;
use App\Http\Services\SettingServices;
use App\Models\Attachments;
use App\Models\Categories;
use App\Models\Department;
use App\Models\EmployeeFields;
use App\Models\Region;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Notification;
use App\Http\Services\PublicFunctions;
use App\Models\Notifications;
use App\Models\User;
use App\Notifications\CustomNotification;
use Illuminate\Http\Request;
use App\Models\Templates;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redirect;
use Yajra\DataTables\Facades\DataTables;

class TemplatesController extends Controller
{

    const PERMISSION_NAME = 'template';
    const ROUTE_NAME = 'template';
    const VIEW_NAME = 'templates';
    const ADD_PERMISSION = self::PERMISSION_NAME . '-create';
    const EDIT_PERMISSION = self::PERMISSION_NAME . '-edit';
    const VIEW_PERMISSION = self::PERMISSION_NAME . '-view';
    const LIST_PERMISSION = self::PERMISSION_NAME . '-list';
    const DELETE_PERMISSION = self::PERMISSION_NAME . '-delete';

    /**
     * @var Templates
     */
    protected Templates $_dbModel;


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

    protected SettingServices $settingServices;

    function __construct(
        Templates $templates,
        EmployeeServices $employeeServices,
        PublicFunctions $publicFunctions,
        SettingServices $settingServices)
    {
        $this->middleware('auth');
        $this->middleware('permission:' . self::LIST_PERMISSION . '|' . self::ADD_PERMISSION . '|' . self::EDIT_PERMISSION . '|' . self::DELETE_PERMISSION, ['only' => ['index', 'show']]);
        $this->middleware('permission:' . self::ADD_PERMISSION, ['only' => ['create', 'store']]);
        $this->middleware('permission:' . self::EDIT_PERMISSION, ['only' => ['edit', 'update']]);
        $this->middleware('permission:' . self::DELETE_PERMISSION, ['only' => ['destroy']]);
        $this->_dbModel = $templates;
        $this->employeeServices = $employeeServices;
        $this->publicFunctions = $publicFunctions;
        $this->settingServices = $settingServices;
        $this->viewName = self::VIEW_NAME;
        $this->routeName = self::ROUTE_NAME;


    }

    public function index(Request $request)
    {
        $permissionCreate = self::ADD_PERMISSION;
        $permissionEdit = self::EDIT_PERMISSION;
        $permissionDelete = self::DELETE_PERMISSION;
        $routeCreate = route("{$this->routeName}.create");
        $routeGetData = route("{$this->routeName}.data");
        $routeSave = route("{$this->routeName}.save.data");

        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);

        $canEdit =  auth()->user()->can(self::EDIT_PERMISSION);

        $routeName = $this->routeName;
        $pageTitle = $request['pageTitle'] ?? "Templates Management";
        $pageDescription = "Control all HR portal variables. For custom updates or technical tweaks, contact Ilyas (our wizard developer at iyaqoob@enttec.com) directly.";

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

        $regions = Region::all();

        $nav = $this->settingServices->settingNav('templates');

        return view($viewPage,
            compact(
                'permissionCreate',
                'permissionEdit',
                'pageDescription',
                'permissionDelete',
                'routeCreate',
                'routeSave',
                'routeGetData',
                'routeName',
                'pageTitle',
                'isAdmin',
                'canEdit',
                'row',
                'nav',
                'regions',
                'isUpdate',
                'fileTypes',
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
            $canCreate =  auth()->user()->can(self::ADD_PERMISSION);
            $canEdit =  auth()->user()->can(self::EDIT_PERMISSION);
            $canEditEmployee =  auth()->user()->can('employee-edit');
            $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);
            $rows = $this->_dbModel::orderBy('id')->get();
            return DataTables::of($rows)
                ->addColumn('created_by', function ($row) {
                    return $row->user->name ?? '';
                })
                ->addColumn('action', function ($row) use($canEdit, $canCreate){
                    $actions = '';
                    if ($canEdit) {
                        $actions .= '<a href="' . route("{$this->routeName}.edit", $row->uuid) . '"
                        class="btn btn-primary-soft btn-sm me-1"
                        data-bs-row-id="'. $row->uuid .'"
                        data-bs-name="'. $row->name .'"
                        data-bs-description="'. $row->description .'"
                        data-bs-type="'. $row->type .'"
                        >
                            <i class="fa fa-edit"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Edit">

                            </i>
                        </a>';
                    }
                    if ($canEdit || $canCreate) {
                        $actions .= '<a href="' . route("{$this->routeName}.duplicate", $row->uuid) . '"
                        class="btn btn-primary-soft btn-sm me-1"
                        data-bs-row-id="'. $row->uuid .'"
                        data-bs-name="'. $row->name .'"
                        data-bs-description="'. $row->description .'"
                        data-bs-type="'. $row->type .'"
                        >
                            <i class="fa fa-copy"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Duplicate">

                            </i>
                        </a>';
                    }
                    if (auth()->user()->can(self::DELETE_PERMISSION)) {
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
            'row_id' => 'nullable|exists:templates,uuid',
            'template_name' => 'required|string',
            'type' => 'nullable|string',
            'template_description' => 'nullable|string',
            'fields_data' => 'nullable|json',

        ];

        $validated = $request->validate($rules);

        $rowId = $validated['row_id'] ?? null;
        $template_name = $validated['template_name'] ?? null;
        $template_description = $validated['template_description'] ?? null;
        $data = Arr::except($validated, ['row_id', 'template_name', 'template_description']);

        $data['user_id'] = auth()->id();
        $data['name'] = $template_name;
        $data['description'] = $template_description;

        try {
            if ($rowId) {
                // Find and update existing row if 'row_id' is provided
                $row = $this->_dbModel::where('uuid', $rowId);
                $row->update($data); // Update the record with the provided data
            } else {
                // Create a new row if 'row_id' is not provided

                $templates = Templates::where([
                    ['name', '=', $template_name],
                ])->get();


                if($templates){
                    // return redirect::back()->withErrors('Template name already exists');
                    //$templateData['name'] = $templateData[];
                    $concat = '';
                    foreach ($templates as $temp){
                        $concat .= '--copy';
                    }

                    $data['name'] = $data['name'] . $concat;
                }

                $row = $this->_dbModel::create($data); // Create new record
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
        $request['pageTitle'] = 'Create New';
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
        $request['pageTitle'] = 'Edit Template';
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


    public function duplicate($id, Request $request)
    {
        if(!$this->publicFunctions->isAdminAuthentic($request)) {
            return $this->publicFunctions::INSUFFICIENT_PERMISSION;
        }

        $template = Templates::where('id', $id)->first();
        $templateData = [
            'name' => $template->name . '--copy',
            'description' =>  $template->description,
            'type' =>  $template->type,
            'fields_data' =>  $template->fields_data,
            'user_id' => auth()->id()
        ];


        $copy_template = Templates::create($templateData);

       // $this->copySectionData($template->id, $copy_template->id, $request);
        return redirect::route('templates')->withSuccess($copy_template->name . ' copied successfully!');
    }

    public function getFieldsData()
    {

        $fields = EmployeeFields::with('regions')->get();
        $regions = Region::all(); // Get all regions dynamically

        $dataTable = DataTables::of($fields)
            ->addIndexColumn() // Automatically adds a serial number column
            ->addColumn('field_label', fn($field) => $field->label);

        // Add region columns dynamically
        foreach ($regions as $region) {
            $dataTable->addColumn($region->short_name, function ($field) use ($region) {
                return $this->renderCell($field, $region);
            });
        }

        return $dataTable
            ->rawColumns($regions->pluck('short_name')->toArray())
            ->make(true);
    }

    private function renderCell($field, $region)
    {
        $pivot = $field->regions->firstWhere('id', $region->id)?->pivot;
        if (!$pivot) {
            return ''; // Return empty string to avoid missing column
        }

        $visible = $pivot?->is_visible ?? false;
        $required = $pivot?->is_required ?? false;

        return '
        <button class="btn btn-sm toggle-button '.($visible ? 'btn-primary-soft' : 'btn-light').'"
                data-type="visibility" data-field="'.$field->id.'" data-region="'.$region->id.'" data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Visibility"><i class="fa fa-eye "></i> </button>
        <button class="btn btn-sm toggle-button '.($required ? 'btn-primary-soft' : 'btn-light').'"
                data-type="required" data-field="'.$field->id.'" data-region="'.$region->id.'" data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Required"><i class="fa fa-info-circle "></i> </button>
    ';
    }

    public function updateFieldsAjaxData(Request $request){
        $validated = $request->validate([
            'field_id' => 'required|integer|exists:employee_fields,id',
            'region_id' => 'required|uuid|exists:regions,id',
            'type' => 'required|in:visibility,required',
            'value' => 'required|boolean',
        ]);

        $column = $validated['type'] === 'visibility' ? 'is_visible' : 'is_required';

        DB::table('employee_fields_region')
            ->updateOrInsert(
                [
                    'employee_fields_id' => $validated['field_id'],
                    'region_id' => $validated['region_id'],
                ],
                [
                    $column => $validated['value'],
                    'updated_at' => now(),
                ]
            );

        return response()->json(['success' => true, 'message' => 'Field updated successfully']);
    }

    public function saveFieldsAjaxData(Request $request){
        $validated = $request->validate([
            'label' => 'required|string|max:255',
            'name' => 'required|string|max:255|unique:employee_fields,name',
            'region' => 'nullable|array',
        ]);

        DB::beginTransaction();

        try {
            // Create field
            $field = EmployeeFields::create([
                'label' => $validated['label'],
                'name' => $validated['name'],
            ]);

            // Step 2: Get all regions
            $regions = Region::all();

            // Step 3: Attach each region with checkbox state (or default to 0)
            foreach ($regions as $region) {
                $regionInput = $request->input("region.{$region->id}", []);

                $isVisible = isset($regionInput['is_visible']) ? 1 : 0;
                $isRequired = isset($regionInput['is_required']) ? 1 : 0;

                $field->regions()->attach($region->id, [
                    'is_visible' => $isVisible,
                    'is_required' => $isRequired,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::commit();

            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'Field updated successfully']);
            }
            return redirect()->back()->with('success', 'Field created successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();
            if ($request->ajax()) {
                return response()->json(['error' => true, 'message' => 'Failed to create field']);
            }
            return redirect()->back()->with('error', 'Failed to create field: ' . $e->getMessage());
        }
    }


}
