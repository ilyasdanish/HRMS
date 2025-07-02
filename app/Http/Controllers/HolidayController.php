<?php

namespace App\Http\Controllers;

use App\Models\Holiday;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Yajra\DataTables\Facades\DataTables;

class HolidayController extends Controller
{
    const PERMISSION_NAME = 'leave-holiday';
    const ROUTE_NAME = 'holiday';
    const VIEW_NAME = 'holiday';
    const ADD_PERMISSION = self::PERMISSION_NAME . '-create';
    const EDIT_PERMISSION = self::PERMISSION_NAME . '-edit';
    const VIEW_PERMISSION = self::PERMISSION_NAME . '-view';
    const LIST_PERMISSION = self::PERMISSION_NAME . '-list';
    const DELETE_PERMISSION = self::PERMISSION_NAME . '-delete';

    /**
     * @var Holiday
     */
    protected Holiday $_dbModel;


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
    function __construct(Holiday $holiday)
    {
        $this->middleware('auth');
        $this->middleware('permission:' . self::LIST_PERMISSION . '|' . self::ADD_PERMISSION . '|' . self::EDIT_PERMISSION . '|' . self::DELETE_PERMISSION, ['only' => ['index', 'show']]);
        $this->middleware('permission:' . self::ADD_PERMISSION, ['only' => ['create', 'store']]);
        $this->middleware('permission:' . self::EDIT_PERMISSION, ['only' => ['edit', 'update']]);
        $this->middleware('permission:' . self::DELETE_PERMISSION, ['only' => ['destroy']]);
        $this->_dbModel = $holiday;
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
        $pageTitle = "Holidays Management";
        return view("pages.{$this->viewName}.index",
            compact(
                'permissionCreate',
                'permissionEdit',
                'permissionDelete',
                'routeCreate',
                'routeSave',
                'routeGetData',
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

            $rows = $this->_dbModel::orderBy('start_date')->get();
            return DataTables::of($rows)
                ->addIndexColumn() // Automatically adds a serial number column
                ->addColumn('from', function ($row) {
                    return date('d M Y', strtotime($row->start_date));
                })
                ->addColumn('to', function ($row) {
                    return date('d M Y', strtotime($row->end_date));
                })
                ->addColumn('days', function ($row) {
                    // Calculate requested leave days
                    $requestedDays = Carbon::createFromFormat('Y-m-d', $row->start_date)
                            ->diffInDays(Carbon::createFromFormat('Y-m-d', $row->end_date)) + 1;
                    return $requestedDays > 1 ? $requestedDays . ' Days' : $requestedDays . ' Day';
                })
                ->addColumn('action', function ($row) {
                    $actions = '';
                    // Convert to Carbon dates
                    $startDate = Carbon::parse($row->start_date);
                    $endDate = Carbon::parse($row->end_date);

                    // Calculate days difference
                    $daysDifference = $startDate->diffInDays($endDate) + 1;
                    if (auth()->user()->can(self::EDIT_PERMISSION)) {
                        $actions .= '<a href="' . route("{$this->routeName}.edit", $row->id) . '"
                        class="btn btn-primary-soft btn-sm me-1"
                        data-bs-toggle="modal" data-bs-target="#addEditFormModal"
                        data-bs-row-id="' . $row->id . '"
                        data-bs-name="' . e($row->name) . '"
                        data-bs-from="' . e($row->start_date) . '"
                        data-bs-to="' . e($row->end_date) . '"
                        data-bs-days="' . $daysDifference . '"
                        data-bs-description="' . e($row->description) . '"
                        >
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
                'name' => 'required|string|max:255|unique:holidays,name,' . $request->row_id, // Ensure 'name' is unique, but exclude current row if updating
                'description' => 'nullable|string|max:500',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
                'row_id' => 'nullable|exists:holidays,id', // Validate if exists in the database
            ], [
                // Custom error messages
                'name.required' => 'The name field is required.',
                'name.unique' => 'The name has already been taken.',
                'description.required' => 'The details field is required.',
                'start_date.required' => 'The start date field is required.',
                'start_date.date' => 'The start date must be date format.',
                'end_date.required' => 'The end date field is required.',
                'end_date.date' => 'The start date must be date format.',
                'end_date.after_or_equal' => 'The end date must be equal or greater then start date.',
                'row_id.exists' => 'The selected holiday ID does not exist.',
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
        $pageTitle = "Create New Holiday";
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
            'details' => 'required|string|max:255',
            'status' => 'required',
        ]);

        $this->_dbModel::create($request->all());

        return redirect()->route("{$this->routeName}.list")
            ->with('success','Record created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param Position $position
     * @return View
     */
    public function show(Position $position): View
    {
        return view("pages.{$this->viewName}.show",compact('position'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param $id
     * @return View
     */
    public function edit($id): View
    {
        $pageTitle = "Edit Position";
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
            'details' => 'required|string|max:255',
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
