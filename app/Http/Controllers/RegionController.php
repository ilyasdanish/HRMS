<?php

namespace App\Http\Controllers;

use App\Http\Services\PublicFunctions;
use App\Models\Region;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Yajra\DataTables\Facades\DataTables;

class RegionController extends Controller
{
    const VIEW_NAME = 'region';
    const PERMISSION_NAME = 'region';
    const ROUTE_NAME = 'region';
    const ADD_PERMISSION = self::PERMISSION_NAME . '-create';
    const EDIT_PERMISSION = self::PERMISSION_NAME . '-edit';
    const VIEW_PERMISSION = self::PERMISSION_NAME . '-view';
    const LIST_PERMISSION = self::PERMISSION_NAME . '-list';
    const DELETE_PERMISSION = self::PERMISSION_NAME . '-delete';

    protected $timezones = [];

    /**
     * @var Region
     */
    protected Region $_dbModel;

    protected PublicFunctions $publicFunctions;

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
     * @return \Illuminate\Http\Response
     */
    function __construct(Region $region, PublicFunctions $publicFunctions)
    {
        $this->middleware('auth');
        $this->middleware('permission:' . self::LIST_PERMISSION . '|' . self::ADD_PERMISSION . '|' . self::EDIT_PERMISSION . '|' . self::DELETE_PERMISSION, ['only' => ['index', 'show']]);
        $this->middleware('permission:' . self::ADD_PERMISSION, ['only' => ['create', 'store']]);
        $this->middleware('permission:' . self::EDIT_PERMISSION, ['only' => ['edit', 'update']]);
        $this->middleware('permission:' . self::DELETE_PERMISSION, ['only' => ['destroy']]);

        $this->publicFunctions = $publicFunctions;
        $this->_dbModel = $region;
        $this->viewName = self::VIEW_NAME;
        $this->routeName = self::ROUTE_NAME;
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
        $timezones =  $this->publicFunctions->getTimeZones();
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
            $rows = $this->_dbModel::all();

            return DataTables::of($rows)
                ->addIndexColumn() // Automatically adds a serial number column
                ->addColumn('action', function ($row) {
                    $actions = '';

                    // Check for permissions and build action buttons
                    if (auth()->user()->can(self::EDIT_PERMISSION)) {
                        $actions .= '<a href="' . route(self::ROUTE_NAME. '.edit', $row->id) . '"
                            class="btn btn-primary-soft btn-sm me-1"
                            data-bs-toggle="modal" data-bs-target="#addEditFormRegionModal"
                            data-bs-id="'.$row->id.'"
                            data-bs-name="'.$row->name.'"
                            data-bs-sname="'.$row->short_name.'"
                            data-bs-phone="'.$row->phone.'"
                            data-bs-email="'.$row->email.'"
                            data-bs-address="'.$row->address.'"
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
                        $actions .= '<button data-route="' . route(self::ROUTE_NAME. '.destroy', $row->id) . '"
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
                ->rawColumns(['action', 'address'])
                ->make(true);
        }
    }

    /**
     * Save or update region data for DataTable via AJAX.
     *
     * @param Request $request
     * @return JsonResponse|RedirectResponse
     */
    public function saveAjaxData(Request $request): JsonResponse|RedirectResponse
    {

        // Improved validation: added a specific rule for region_id and 'name' as a string.
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'short_name' => 'required|string|max:3',
            'phone' => 'nullable|string',
            'email' => 'nullable|string',
            'address' => 'nullable|string',
            'timezone' => 'required|string|max:255',
            'region_id' => 'nullable|exists:regions,id', // Optional: validate that region_id exists in the database
        ]);

        // Extract region_id (this is handled by validation already)
        $regionId = $validatedData['region_id'] ?? null;
        $data = Arr::except($validatedData, ['region_id']); // Use Arr::except()

        try {
            if ($regionId) {
                // Find and update existing region, handle the case if region does not exist
                $region = $this->_dbModel::findOrFail($regionId);

                $region->update($data);


            } else {
                // Create a new region if region_id is not provided
                $region = $this->_dbModel::create($data);
            }

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $regionId ? "{$this->viewName} updated successfully" :  "{$this->viewName} create successfully",
                ]);
            }else{
                return redirect()->back()
                    ->with('success', $regionId ? "{$this->viewName} updated successfully" :  "{$this->viewName} create successfully");
            }

        } catch (\Exception $e) {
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
    public function create(Request $request): View
    {

        $routeBackToList = route($this->routeName . '.list');
        $pageTitle = $request['pageTitle'] ?? "Create new region";

        $formAction = $request['formAction'];
        $isUpdate = false;
        $row = null;
        if($formAction == 'edit' && $request['row_id']){
            $isUpdate = true;
            $row = $this->_dbModel::where('id', $request['row_id'])->first();
        }

        $timezones = $this->publicFunctions->getTimeZones();
        return view('pages.region.create', compact(
            'routeBackToList',
            'isUpdate',
            'row',
            'timezones',
            'pageTitle',
        ));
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
            'phone' => 'nullable|string',
            'email' => 'nullable|string',
            'address' => 'nullable|string',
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
    public function edit($id, Request $request): View
    {
        $request['formAction'] = 'edit';
        $request['pageTitle'] = 'Edit document';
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
        request()->validate([
            'name' => 'required|string|max:255',
            'short_name' => 'required|string|max:3',
            'phone' => 'nullable|string',
            'email' => 'nullable|string',
            'address' => 'nullable|string',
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
