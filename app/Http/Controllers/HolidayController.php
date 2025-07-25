<?php

namespace App\Http\Controllers;

use App\Models\Holiday;
use App\Models\Region;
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
    public function index($type = ''): View
    {
        $permissionCreate = self::ADD_PERMISSION;
        $permissionEdit = self::EDIT_PERMISSION;
        $permissionDelete = self::DELETE_PERMISSION;
        $routeCreate = route("{$this->routeName}.create");
        $routeGetData = route("{$this->routeName}.data");
        $routeSave = route("{$this->routeName}.save.data");
        $pageTitle = "Leave";
        $pageDescription = "Manage your time off efficiently. Check leave balances, view department absence calendars, and stay informed about public holidays across all office locations.";

        $regions = Region::all();
        return view("pages.{$this->viewName}.index",
            compact(
                'permissionCreate',
                'permissionEdit',
                'permissionDelete',
                'routeCreate',
                'routeSave',
                'routeGetData',
                'pageTitle',
                'pageDescription',
                'regions',
                'type'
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
                ->addColumn('region', function ($row) {
                    $names = $row->regions->pluck('name')->toArray();
                    return implode(', ', array_map('e', $names)); // Escape for HTML
                })
                ->addColumn('status', function (){
                    return '<span class="bg-success border-success px-3 py-1 border rounded text-white">Confirmed</span>';
                })
                ->addColumn('action', function ($row) {
                    $actions = '';
                    // Convert to Carbon dates
                    $startDate = Carbon::parse($row->start_date);
                    $endDate = Carbon::parse($row->end_date);

                    // Calculate days difference
                    $daysDifference = $startDate->diffInDays($endDate) + 1;

                    $regions = '';
                    $regionIds = $row->regions->pluck('id')->toArray();
                    if(!empty($regionIds))
                        $regions = implode(',', $regionIds);

                    if (auth()->user()->can(self::EDIT_PERMISSION)) {
                        $actions .= '<a href="' . route("{$this->routeName}.edit", $row->id) . '"
                        class="btn btn-primary-soft btn-sm me-1"
                        data-bs-toggle="modal" data-bs-target="#addEditFormHolidayModal"
                        data-bs-row-id="' . $row->id . '"
                        data-bs-name="' . e($row->name) . '"
                        data-bs-from="' . e($row->start_date) . '"
                        data-bs-region="'.$regions.'"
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

    public function getLatest(Request $request)
    {
        $regionId = $request->input('region_id');
        $today = Carbon::today();

        $holidaysQuery = Holiday::where(function ($query) use ($regionId) {
            $query->whereHas('regions', function ($q) use ($regionId) {
                $q->where('regions.id', $regionId);
            })
                ->orWhereDoesntHave('regions'); // holidays with no region
        });

        // Upcoming or ongoing
        $upcoming = (clone $holidaysQuery)
            ->where(function ($query) use ($today) {
                $query->where('start_date', '>=', $today)
                    ->orWhere(function ($q) use ($today) {
                        $q->where('start_date', '<=', $today)
                            ->where('end_date', '>=', $today);
                    });
            })
            ->orderBy('start_date', 'asc')
            ->limit(5)
            ->get();

        // Fallback: latest 5 past holidays
        if ($upcoming->isEmpty()) {
            $upcoming = (clone $holidaysQuery)
                ->where('end_date', '<', $today)
                ->orderBy('start_date', 'desc')
                ->limit(5)
                ->get();
        }

        return DataTables::of($upcoming)
            ->addColumn('date_range', function ($holiday) {
                // Calculate requested leave days
                $requestedDays = Carbon::createFromFormat('Y-m-d', $holiday->start_date)
                        ->diffInDays(Carbon::createFromFormat('Y-m-d', $holiday->end_date)) + 1;
                //return $requestedDays > 1 ? $requestedDays . ' Days' : $requestedDays . ' Day';
                if($requestedDays > 1) {
                    return Carbon::parse($holiday->start_date)->format('d M') .
                        ' - ' .
                        Carbon::parse($holiday->end_date)->format('d M') .
                        ' - ' .
                        Carbon::parse($holiday->start_date)->format('D') .
                        ' - ' .
                        $requestedDays . ' Days';
                }
                return Carbon::parse($holiday->start_date)->format('d M - D') .
                    ' - ' .
                    $requestedDays . ' Day';
            })
            ->make(true);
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
     * @param Request $request
     * @return View
     */
    public function create( Request $request): View
    {
        $routeStore = route("{$this->routeName}.save.data");
        $routeBackToList = route("{$this->routeName}.list");
        $pageTitle = $request['pageTitle'] ?? "Create new holiday";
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
     * @param Holiday $position
     * @return View
     */
    public function show(Holiday $row): View
    {
        return view("pages.{$this->viewName}.show",compact('row'));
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
        $request['pageTitle'] = 'Edit Public Holiday';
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
