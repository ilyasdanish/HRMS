<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Yajra\DataTables\Facades\DataTables;

class DepartmentController extends Controller
{
    const PERMISSION_NAME = 'department';
    const ROUTE_NAME = 'department';
    const VIEW_NAME = 'department';
    const ADD_PERMISSION = self::PERMISSION_NAME . '-create';
    const EDIT_PERMISSION = self::PERMISSION_NAME . '-edit';
    const VIEW_PERMISSION = self::PERMISSION_NAME . '-view';
    const LIST_PERMISSION = self::PERMISSION_NAME . '-list';
    const DELETE_PERMISSION = self::PERMISSION_NAME . '-delete';

    /**
     * @var Department
     */
    protected Department $_dbModel;


    /**
     * @var
     */
    protected string $viewName;

    /**
     * @var
     */
    protected string $routeName;


    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    function __construct(Department $department)
    {
        $this->middleware('auth');
        $this->middleware('permission:' . self::LIST_PERMISSION . '|' . self::ADD_PERMISSION . '|' . self::EDIT_PERMISSION . '|' . self::DELETE_PERMISSION, ['only' => ['index', 'show']]);
        $this->middleware('permission:' . self::ADD_PERMISSION, ['only' => ['create', 'store']]);
        $this->middleware('permission:' . self::EDIT_PERMISSION, ['only' => ['edit', 'update']]);
        $this->middleware('permission:' . self::DELETE_PERMISSION, ['only' => ['destroy']]);
        $this->_dbModel = $department;
        $this->viewName = self::VIEW_NAME;
        $this->routeName = self::ROUTE_NAME;
    }


    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(): View
    {
        $permissionCreate = self::ADD_PERMISSION;
        $permissionEdit = self::EDIT_PERMISSION;
        $permissionDelete = self::DELETE_PERMISSION;
        $routeCreate = route("{$this->routeName}.create");
        $routeGetData = route("{$this->routeName}.data");
        $routeSave = route("{$this->routeName}.save.data");
        $routeGetSelect2Route = route("{$this->routeName}.select2.data");
        $departments = $this->_dbModel::orderBy('name')->get();
        $groupedDepartments = $this->formatDepartmentsForSelect($departments);
        return view("pages.{$this->viewName}.index",
            compact(
                'permissionCreate',
                'permissionEdit',
                'permissionDelete',
                'routeCreate',
                'routeSave',
                'routeGetData',
                'groupedDepartments',
                'routeGetSelect2Route'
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

            $departments = $this->_dbModel::orderBy('name')->get();

            // Flatten the tree to a flat list for DataTables
            $flattenedDepartments = json_decode(json_encode($this->flattenDepartmentTree($departments)));

            return DataTables::of($flattenedDepartments)
                ->addIndexColumn() // Automatically adds a serial number column
                ->addColumn('name', function ($row) {
                    return $row->formatted_name;
                })
                ->addColumn('action', function ($row) {
                    $actions = '';
                    if (auth()->user()->can(self::EDIT_PERMISSION)) {
                        $actions .= '<a href="' . route("{$this->routeName}.edit", $row->id) . '"
                        class="btn btn-primary-soft btn-sm me-1"
                        data-bs-toggle="modal" data-bs-target="#addEditFormModal"
                        data-bs-row-id="' . $row->id . '"
                        data-bs-name="' . e($row->name) . '"
                        data-bs-parent="' . e($row->parent_id) . '">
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
                ->rawColumns(['action']) // Allow raw HTML in action column
                ->make(true);
        }
    }

    private function formatDepartmentsForSelect($departments, $parentId = null, $level = 0, $selected = null): array
    {
        $formatted = [];

        // Filter departments by parent_id
        $childDepartments = $departments->where('parent_id', $parentId);

        foreach ($childDepartments as $department) {
            $formatted[] = [
                'id' => $department->id,
                'selected' => $selected == $department->id,
                'name' => str_repeat('-- ', $level) . $department->name, // Add indentation based on the level
                'children' => $this->formatDepartmentsForSelect($departments, $department->id, $level + 1, $selected)
            ];
        }

        return $formatted;
    }

    // Function to flatten the department tree for DataTables
    private function flattenDepartmentTree($departments, $parentId = null, $level = 0, &$flattened = []) {
        // Filter departments by parent_id
        $childDepartments = $departments->where('parent_id', $parentId);

        foreach ($childDepartments as $department) {
            // Add the current department to the flattened array
            $flattened[] = [
                'id' => $department->id,
                'parent_id' => $department->parent_id,
                'name' =>$department->name, // Add indentation based on the level
                'formatted_name' => str_repeat('-- ', $level) . $department->name, // Add indentation based on the level
            ];

            // Recursively process child departments
            $this->flattenDepartmentTree($departments, $department->id, $level + 1, $flattened);
        }

        return $flattened;
    }

    public function getDepartmentSelectBox($viewOnly = false): JsonResponse|string
    {
        $departments = $this->_dbModel::orderBy('name')->get();
        $groupedDepartments = $this->formatDepartmentsForSelect($departments);

        $htmlDropdown = view('partials.selectbox', ['values' => $groupedDepartments, 'select_name' => 'parent_id'])->render();
        if( $viewOnly )
            return $htmlDropdown;

        return response()->json(['html' => $htmlDropdown]);
    }

    /**
     * Save or update region data for DataTable via AJAX.
     *
     * @param Request $request
     * @return mixed
     */
    public function saveAjaxData(Request $request): mixed
    {
        if ($request->ajax()) {
            // Improved validation: added a specific rule for id and 'name' as a string.
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'row_id' => 'nullable|exists:departments,id', // Optional: validate that id exists in the database
                'parent_id' => 'nullable|exists:departments,id', // Validate parent_id, assuming it can be null but must exist if provided
            ]);

            // Extract region_id (this is handled by validation already)
            $rowId = $validatedData['row_id'] ?? null;
            $parentId = $validatedData['parent_id'] ?? null;

            $data = Arr::except($validatedData, ['row_id', 'parent_id']); // Remove

            if($rowId != $parentId)
                $data['parent_id'] = $parentId; // Add parent_id to data

            try {
                if ($rowId) {
                    // Find and update existing row, handle the case if row does not exist
                    $row = $this->_dbModel::findOrFail($rowId);
                    $row->update($data);
                } else {
                    // Create a new row if id is not provided
                    $this->_dbModel::create($data);
                }

                // Return a success response with a custom message
                return response()->json([
                    'success' => true,
                    'html' => $this->getDepartmentSelectBox(true),
                    'message' => $rowId ? "Record updated successfully" : 'Record created successfully',
                ]);

            } catch (\Exception $exception) {
                // Log the exception to the log file
                \Log::error('Error saving record: ' . $exception->getMessage(), [
                    'request_data' => $request->all(),
                    'exception' => $exception,
                ]);

                // Return error response with a message
                return response()->json([
                    'error' => true,
                    'message' => 'There was an issue saving the record. Please try again.',
                ], 500);
            }
        }

        // Fallback for non-AJAX requests
        return redirect()->route("{$this->routeName}.list")
            ->with('success', 'Record updated successfully');
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create(): View
    {

        $routeStore = route("{$this->routeName}.store");
        $isUpdate = false;
        $routeBackToList = route("{$this->routeName}.list");
        $routeGetSelect2Route = route("{$this->routeName}.select2.data");
        $departments = $this->_dbModel::orderBy('name')->get();
        $groupedDepartments = $this->formatDepartmentsForSelect($departments);
        return view("pages.{$this->viewName}.create", compact('routeStore', 'routeBackToList', 'isUpdate', 'routeGetSelect2Route', 'groupedDepartments'));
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
     * @param $id
     * @return View
     */
    public function edit($id): View
    {

        $row = $this->_dbModel::find(trim($id));
        $isUpdate = true;
        $routeStore = route("{$this->routeName}.update", $row->id);
        $routeBackToList = route("{$this->routeName}.list");
        $routeGetSelect2Route = route("{$this->routeName}.select2.data");
        $departments = $this->_dbModel::orderBy('name')->get();
        $groupedDepartments = $this->formatDepartmentsForSelect($departments, null, 0, $row->parent_id);
        return view("pages.{$this->viewName}.create",compact('row', 'routeStore', 'routeBackToList', 'isUpdate', 'routeGetSelect2Route', 'groupedDepartments'));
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
    public function destroy($id, Request $request)
    {
        $row = $this->_dbModel::find($id);

        if ($row && $request->ajax()) {
            $row->delete();
            return response()->json(['success' => 'Record deleted successfully']);
        }


        if($row) $row->delete();
        return redirect()->route("{$this->routeName}.list")
            ->with('success','Record deleted successfully');
    }
}
