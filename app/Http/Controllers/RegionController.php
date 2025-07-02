<?php

namespace App\Http\Controllers;

use App\Models\Region;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Yajra\DataTables\Facades\DataTables;

class RegionController extends Controller
{
    const PERMISSION_NAME = 'region';
    const ADD_PERMISSION = self::PERMISSION_NAME . '-create';
    const EDIT_PERMISSION = self::PERMISSION_NAME . '-edit';
    const VIEW_PERMISSION = self::PERMISSION_NAME . '-view';
    const LIST_PERMISSION = self::PERMISSION_NAME . '-list';
    const DELETE_PERMISSION = self::PERMISSION_NAME . '-delete';

    protected $timezones = [];

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:' . self::LIST_PERMISSION . '|' . self::ADD_PERMISSION . '|' . self::EDIT_PERMISSION . '|' . self::DELETE_PERMISSION, ['only' => ['index', 'show']]);
        $this->middleware('permission:' . self::ADD_PERMISSION, ['only' => ['create', 'store']]);
        $this->middleware('permission:' . self::EDIT_PERMISSION, ['only' => ['edit', 'update']]);
        $this->middleware('permission:' . self::DELETE_PERMISSION, ['only' => ['destroy']]);



        foreach (timezone_identifiers_list() as $tz) {
            $offset = now()->setTimezone($tz)->format('P'); // UTC offset
            $this->timezones[$tz] = "$tz (UTC$offset)";
        }
        asort($this->timezones);
    }


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(): View
    {
        $permissionCreate = self::ADD_PERMISSION;
        $permissionEdit = self::EDIT_PERMISSION;
        $permissionDelete = self::DELETE_PERMISSION;
        $routeCreate = route(self::PERMISSION_NAME. '.create');
        $routeSave = route(self::PERMISSION_NAME. '.save.data');
        $timezones =  $this->timezones;
        return view('pages.region.index', compact('permissionCreate', 'permissionEdit', 'permissionDelete', 'routeCreate', 'routeSave', 'timezones') );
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
            $rows = Region::latest();

            return DataTables::of($rows)
                ->addIndexColumn() // Automatically adds a serial number column
                ->addColumn('action', function ($row) {
                    $actions = '';

                    // Check for permissions and build action buttons
                    if (auth()->user()->can(self::EDIT_PERMISSION)) {
                        $actions .= '<a href="' . route(self::PERMISSION_NAME. '.edit', $row->id) . '"
                            class="btn btn-primary-soft btn-sm me-1"
                            data-bs-toggle="modal" data-bs-target="#addEditFormModal"
                            data-bs-id="'.$row->id.'"
                            data-bs-name="'.$row->name.'"
                            data-bs-sname="'.$row->short_name.'"
                            data-bs-timezone="'.$row->timezone.'"
                            >
                            <i class="fa fa-edit"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Edit ' . e($row->name) . '">

                            </i>
                        </a>';
                    }
                    if (auth()->user()->can(self::DELETE_PERMISSION)) {
                        $actions .= '<button data-route="' . route(self::PERMISSION_NAME. '.destroy', $row->id) . '"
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
                ->rawColumns(['action'])
                ->make(true);
        }
    }

    /**
     * Save or update region data for DataTable via AJAX.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function saveAjaxData(Request $request): JsonResponse
    {
        if ($request->ajax()) {
            // Improved validation: added a specific rule for region_id and 'name' as a string.
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'short_name' => 'required|string|max:3',
                'timezone' => 'required|string|max:255',
                'region_id' => 'nullable|exists:regions,id', // Optional: validate that region_id exists in the database
            ]);

            // Extract region_id (this is handled by validation already)
            $regionId = $validatedData['region_id'] ?? null;
            $data = Arr::except($validatedData, ['region_id']); // Use Arr::except()

            try {
                if ($regionId) {
                    // Find and update existing region, handle the case if region does not exist
                    $region = Region::findOrFail($regionId);
                    $region->update($data);
                } else {
                    // Create a new region if region_id is not provided
                    Region::create($data);
                }

                // Return a success response with a custom message
                return response()->json([
                    'success' => true,
                    'message' => $regionId ? 'Region updated successfully' : 'Region created successfully',
                ]);

            } catch (\Exception $exception) {
                // Log the exception to the log file
                \Log::error('Error saving region: ' . $exception->getMessage(), [
                    'request_data' => $request->all(),
                    'exception' => $exception,
                ]);

                // Return error response with a message
                return response()->json([
                    'error' => true,
                    'message' => 'There was an issue saving the region. Please try again.',
                ], 500);
            }
        }

        // Fallback for non-AJAX requests
        return redirect()->route(self::PERMISSION_NAME . '.list')
            ->with('success', 'Region updated successfully');
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(): View
    {

        $routeStore = route(self::PERMISSION_NAME. '.store');
        $isUpdate = false;
        $routeBackToList = route(self::PERMISSION_NAME. '.list');
        return view('pages.region.create', compact('routeStore', 'routeBackToList', 'isUpdate'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request): RedirectResponse
    {
        request()->validate([
            'name' => 'required|string|max:255',
            'short_name' => 'required|string|max:3',
            'timezone' => 'required|string|max:255',
        ]);

        Region::create($request->all());

        return redirect()->route(self::PERMISSION_NAME . '.list')
            ->with('success','Region created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Region  $region
     * @return \Illuminate\Http\Response
     */
    public function show(Region $region): View
    {
        return view('pages.region.show',compact('region'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param $id
     * @return View
     */
    public function edit($id): View
    {
        $region = Region::findOrFail($id);
        $isUpdate = true;
        $routeStore = route(self::PERMISSION_NAME. '.update', $region->id);
        $routeBackToList = route(self::PERMISSION_NAME. '.list');
        return view('pages.region.create',compact('region', 'routeStore', 'routeBackToList', 'isUpdate'));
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
            'short_name' => 'required|string|max:3',
            'timezone' => 'required|string|max:255',
        ]);

        $region = Region::findOrFail($id);

        $region->update($request->all());

        return redirect()->route(self::PERMISSION_NAME . '.list')
            ->with('success','Region updated successfully');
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
        $region = Region::find($id);

        if ($region && $request->ajax()) {
            $region->delete();
            return response()->json(['success' => 'Region deleted successfully']);
        }


        if($region) $region->delete();
        return redirect()->route(self::PERMISSION_NAME . 'list')
            ->with('success','Region deleted successfully');
    }
}
