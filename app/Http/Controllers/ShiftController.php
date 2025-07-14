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
                    $names = $row->regions->pluck('name')->toArray();
                    return implode(', ', array_map('e', $names)); // Escape for HTML
                })
                ->addColumn('status', function ($row) {
                    return $row->status == 1 ? "<span class='badge bg-success p-2'>Active</span>" : "<span class='badge bg-danger p-2'>In-Active</span>";
                })
                ->addColumn('action', function ($row) {
                    $actions = '';
                    $regions = '';
                    $regionIds = $row->regions->pluck('id')->toArray();
                    if(!empty($regionIds))
                        $regions = implode(',', $regionIds);


                    if (auth()->user()->can(self::EDIT_PERMISSION)) {
                        $actions .= '<a href="' . route("{$this->routeName}.edit", $row->id) . '"
                        class="btn btn-primary-soft btn-sm me-1"
                        data-bs-toggle="modal" data-bs-target="#addEditFormShiftModal"
                        data-bs-row-id="' . $row->id . '"
                        data-bs-name="' . e($row->name) . '"
                        data-bs-start_time="' . e($row->start_time) . '"
                        data-bs-end_time="' . e($row->end_time) . '"
                        data-bs-region="' . $regions . '"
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
        // Improved validation: added specific rule for unique 'name' and handling of 'row_id'
        $validatedData = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',

            ],
            'start_time' => 'required',
            'end_time' => 'required',
            'status' => 'required',
            'row_id' => 'nullable|exists:shifts,id', // Validate that 'row_id' exists if provided
        ], [
            // Custom error messages
            'name.required' => 'The name field is required.',
            'name.unique' => 'The name has already been taken for the selected region.',
            'start_time.required' => 'The start time field is required.',
            'end_time.required' => 'The end time field is required.',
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
                $row = $this->_dbModel::create($data); // Create new record
            }

            $row->regions()->sync($request->input('region_id', []));

            DB::commit(); // Commit the transaction if everything is successful

            // Return a success response
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $rowId ? "{$this->viewName} updated successfully" : "{$this->viewName} created successfully",
                ]);
            }else{
                return redirect()->back()
                    ->with('success', $rowId ? "{$this->viewName} updated successfully" :  "{$this->viewName} create successfully");
            }
        } catch (\Exception $e) {
            DB::rollBack(); // Rollback the transaction if there is any error

            Log::error("Error saving {$this->viewName}: " . $e->getMessage(), [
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
    public function create( Request $request): View
    {
        $routeStore = route("{$this->routeName}.save.data");
        $routeBackToList = route("{$this->routeName}.list");
        $pageTitle = $request['pageTitle'] ?? "Create new {$this->viewName}";
        $formAction = $request['formAction'];
        $isUpdate = false;
        $row = null;
        if($formAction == 'edit' && $request['row_id']){
            $isUpdate = true;
            $row = $this->_dbModel::where('id', $request['row_id'])->first();
        }

        $regions = Region::all();

        return view("pages.{$this->viewName}.create",
            compact('routeStore',
                'routeBackToList',
                'isUpdate',
                'regions',
                'pageTitle',
                'row',
            )
        );
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return Response
     */
    public function store(Request $request): RedirectResponse
    {
        return $this->saveAjaxData($request);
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
    public function edit($id, Request $request): View
    {
        $request['formAction'] = 'edit';
        $request['pageTitle'] = "Edit Public {$this->viewName}";
        $request['row_id'] = $id;
        return $this->create($request);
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
        return $this->saveAjaxData($request);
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
