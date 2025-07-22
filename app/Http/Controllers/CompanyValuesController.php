<?php

namespace App\Http\Controllers;

use App\Http\Services\EmployeeServices;
use App\Http\Services\PublicFunctions;
use App\Models\Attachments;
use App\Models\CompanyValues;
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
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Yajra\DataTables\Facades\DataTables;

class CompanyValuesController extends Controller
{
    const PERMISSION_NAME = 'company-values';
    const ROUTE_NAME = 'company.values';
    const VIEW_NAME = 'company.values';
    const ADD_PERMISSION = self::PERMISSION_NAME . '-create';
    const EDIT_PERMISSION = self::PERMISSION_NAME . '-edit';
    const VIEW_PERMISSION = self::PERMISSION_NAME . '-view';
    const LIST_PERMISSION = self::PERMISSION_NAME . '-list';
    const DELETE_PERMISSION = self::PERMISSION_NAME . '-delete';

    /**
     * @var CompanyValues
     */
    protected CompanyValues $_dbModel;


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
    function __construct(CompanyValues $values, EmployeeServices $employeeServices, PublicFunctions $publicFunctions)
    {
        $this->middleware('auth');
        $this->middleware('permission:' . self::LIST_PERMISSION . '|' . self::ADD_PERMISSION . '|' . self::EDIT_PERMISSION . '|' . self::DELETE_PERMISSION, ['only' => ['index', 'show']]);
        $this->middleware('permission:' . self::ADD_PERMISSION, ['only' => ['create', 'store']]);
        $this->middleware('permission:' . self::EDIT_PERMISSION, ['only' => ['edit', 'update']]);
        $this->middleware('permission:' . self::DELETE_PERMISSION, ['only' => ['destroy']]);
        $this->_dbModel = $values;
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
        $pageTitle = $request['pageTitle'] ?? "Company Values";
        $pageDescription = "Page description";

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

        return view($viewPage,
            compact(
                'permissionCreate',
                'permissionEdit',
                'permissionDelete',
                'routeCreate',
                'routeSave',
                'routeGetData',
                'pageDescription',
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

            $rows = $this->_dbModel::orderBy('name')->get();
            return DataTables::of($rows)
                ->addIndexColumn() // Automatically adds a serial number column
                ->addColumn('user', function ($row) {
                    return $row->user->name;
                })
                ->addColumn('attachments', function ($row) {
                    $actions = '';
                    if($row->attachments) {
                        foreach ($row->attachments as $attachment) {
                            if ( $attachment ) {
                                $actions .= '<a href="' . URL::signedRoute('secure.image.preview.direct', [
                                        'path' => encrypt($attachment->path),
                                    ]) . '"
                                    target="_blank"
                                    class=""
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="top"
                                    title="View attachment">
                                        <img src="'. URL::signedRoute('secure.image.preview', [
                                        'uuid' => $attachment->uuid,
                                    ]) .'" class="img-thumbnail" >
                                </a>';
                            }
                        }

                        return $actions;
                    }
                })
                ->addColumn('action', function ($row) {
                    $actions = '';
                    $files = [];
                    if(!empty($row->attachments)){
                        foreach ($row->attachments as $file){
                            $files[] = [
                                'id' => $file->id,
                                'filename' => $file->filename,
                                'path' => URL::signedRoute('secure.image.preview.direct', [
                                    'path' => encrypt($file->path),
                                ]),
                                'filetype' => pathinfo($file->filename, PATHINFO_EXTENSION)
                            ];
                        }
                    }


                    if (auth()->user()->can(self::EDIT_PERMISSION)) {
                        $actions .= '<a href="' . route("{$this->routeName}.edit", $row->uuid) . '"
                        class="btn btn-primary-soft btn-sm me-1"
                        data-bs-toggle="modal" data-bs-target="#addEditFormModal"
                        data-bs-row-id="' . $row->uuid . '"
                        data-bs-name="' . e($row->name) . '"
                        data-bs-attachments="' . e(json_encode($files)) . '">
                            <i class="fa fa-edit"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Edit ' . e($row->name) . '">

                            </i>
                        </a>';
                    }
                    if (auth()->user()->can(self::DELETE_PERMISSION)) {
                        $actions .= '<button data-route="' . route("{$this->routeName}.destroy", $row->uuid) . '"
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

        // Validation rules
        $validated = $request->validate([
            'name' => 'required|string|max:255', // Ensure 'name' is unique, but exclude current row if updating
            'row_id' => 'nullable|exists:company_values,uuid', // Validate that 'row_id' exists if provided
        ], [
            // Custom error messages
            'name.required' => 'The name field is required.',
            'name.unique' => 'The name has already been taken.',
            'row_id.exists' => 'The selected position ID does not exist.',
        ]);

        $rowId = $validated['row_id'] ?? null;
        $data = Arr::except($validated, ['row_id']);
        $data['user_id'] = auth()->id();

        DB::beginTransaction(); // Start the transaction
        try {

            if ($rowId) {
                // Find and update existing row if 'row_id' is provided
                $row = $this->_dbModel::where('uuid', $rowId)->first();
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
                        'type' => 'company_values',
                        'filetype' => $file->getClientMimeType(),
                    ];
                    Attachments::create($files);
                }
            }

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
        $request['pageTitle'] = 'Create new value';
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
        $request['pageTitle'] = 'Edit value';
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
