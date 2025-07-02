<?php

namespace App\Http\Controllers;

use App\Models\Region;
use App\Models\Shift;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Yajra\DataTables\Facades\DataTables;

class ShiftController extends Controller
{
    const PERMISSION_NAME = 'shift';
    const ROUTE_NAME = 'shift';
    const VIEW_NAME = 'shifts';
    const ADD_PERMISSION = self::PERMISSION_NAME . '-create';
    const EDIT_PERMISSION = self::PERMISSION_NAME . '-edit';
    const VIEW_PERMISSION = self::PERMISSION_NAME . '-view';
    const LIST_PERMISSION = self::PERMISSION_NAME . '-list';
    const DELETE_PERMISSION = self::PERMISSION_NAME . '-delete';

    /**
     * @var Shift
     */
    protected Shift $_dbModel;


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
    function __construct(Shift $shift)
    {
        $this->middleware('auth');
        $this->middleware('permission:' . self::LIST_PERMISSION . '|' . self::ADD_PERMISSION . '|' . self::EDIT_PERMISSION . '|' . self::DELETE_PERMISSION, ['only' => ['index', 'show']]);
        $this->middleware('permission:' . self::ADD_PERMISSION, ['only' => ['create', 'store']]);
        $this->middleware('permission:' . self::EDIT_PERMISSION, ['only' => ['edit', 'update']]);
        $this->middleware('permission:' . self::DELETE_PERMISSION, ['only' => ['destroy']]);
        $this->_dbModel = $shift;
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
        $regions = Region::orderBy('name')->get();
        $pageTitle = "Shifts Management";
        return view("pages.{$this->viewName}.index",
            compact(
                'permissionCreate',
                'permissionEdit',
                'permissionDelete',
                'routeCreate',
                'routeSave',
                'routeGetData',
                'regions',
                'pageTitle',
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
                ->addColumn('region', function ($row) {
                    return $row->region->name;
                })
                ->addColumn('status', function ($row) {
                    return $row->status == 1 ? "<span class='badge bg-success p-2'>Active</span>" : "<span class='badge bg-danger p-2'>In-Active</span>";
                })
                ->addColumn('action', function ($row) {
                    $actions = '';
                    if (auth()->user()->can(self::EDIT_PERMISSION)) {
                        $actions .= '<a href="' . route("{$this->routeName}.edit", $row->id) . '"
                        class="btn btn-primary-soft btn-sm me-1"
                        data-bs-toggle="modal" data-bs-target="#addEditFormModal"
                        data-bs-row-id="' . $row->id . '"
                        data-bs-name="' . e($row->name) . '"
                        data-bs-start_time="' . e($row->start_time) . '"
                        data-bs-end_time="' . e($row->end_time) . '"
                        data-bs-region_id="' . e($row->region_id) . '"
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
                ->rawColumns(['status', 'action']) // Allow raw HTML in action column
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
        if ($request->ajax()) {
            // Improved validation: added specific rule for unique 'name' and handling of 'row_id'
            $validatedData = $request->validate([
                'name' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('shifts', 'name')
                        ->where(function ($query) use ($request) {
                            return $query->where('region_id', $request->region_id);
                        })
                        ->ignore($request->row_id), // Ignore the current row if updating
                ],
                'start_time' => 'required',
                'end_time' => 'required',
                'region_id' => 'required|exists:regions,id', // Ensure region exists
                'status' => 'required',
                'row_id' => 'nullable|exists:shifts,id', // Validate that 'row_id' exists if provided
            ], [
                // Custom error messages
                'name.required' => 'The name field is required.',
                'name.unique' => 'The name has already been taken for the selected region.',
                'start_time.required' => 'The start time field is required.',
                'end_time.required' => 'The end time field is required.',
                'region_id.required' => 'The region field is required.',
                'region_id.exists' => 'The selected region does not exist.',
                'status.required' => 'The status field is required.',
                'row_id.exists' => 'The selected position ID does not exist.',
            ]);

            // Extract row_id from validated data (nullable)
            $rowId = $validatedData['row_id'] ?? null;

            // Remove 'row_id' from the data array (we don't want to store this in the database)
            $data = Arr::except($validatedData, ['row_id']);

            DB::beginTransaction(); // Start the transaction

            try {
                if ($rowId) {
                    // Find and update existing row if 'row_id' is provided
                    $row = $this->_dbModel::findOrFail($rowId);
                    $row->update($data); // Update the record with the provided data
                } else {
                    // Create a new row if 'row_id' is not provided
                    $this->_dbModel::create($data); // Create new record
                }

                DB::commit(); // Commit the transaction if everything is successful

                // Return a success response
                return response()->json([
                    'success' => true,
                    'message' => $rowId ? "Record updated successfully" : "Record created successfully",
                ]);
            } catch (\Exception $exception) {
                DB::rollBack(); // Rollback the transaction if there is any error

                // Log the exception with request data and other relevant details for debugging
                \Log::error('Error saving record: ' . $exception->getMessage(), [
                    'request_data' => $request->all(),
                    'exception' => $exception,
                ]);

                // Return an error response with a message and a 500 status code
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
        $pageTitle = "Create New Shift";
        $routeStore = route("{$this->routeName}.store");
        $isUpdate = false;
        $routeBackToList = route("{$this->routeName}.list");
        return view("pages.{$this->viewName}.create", compact('pageTitle', 'routeStore', 'routeBackToList', 'isUpdate'));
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
            'start_time' => 'required',
            'end_time' => 'required',
            'status' => 'required',
        ]);

        $this->_dbModel::create($request->all());

        return redirect()->route("{$this->routeName}.list")
            ->with('success','Record created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param Shift $shift
     * @return View
     */
    public function show(Shift $shift): View
    {
        return view("pages.{$this->viewName}.show",compact('shift'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param $id
     * @return View
     */
    public function edit($id): View
    {
        $pageTitle = "Edit Shift";
        $row = $this->_dbModel::find(trim($id));
        $isUpdate = true;
        $routeStore = route("{$this->routeName}.update", $row->id);
        $routeBackToList = route("{$this->routeName}.list");
        return view("pages.{$this->viewName}.create",compact('pageTitle', 'row', 'routeStore', 'routeBackToList', 'isUpdate'));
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
            'start_time' => 'required',
            'end_time' => 'required',
            'status' => 'required',
        ]);

        $row = $this->_dbModel::findOrFail($id);

        $row->update($request->all());

        return redirect()->route("{$this->routeName}.list")
            ->with('success','Record updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param $id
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
