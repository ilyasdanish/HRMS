<?php

namespace App\Http\Controllers;

use App\Http\Services\EmployeeServices;
use App\Http\Services\PublicFunctions;
use App\Models\Bank;
use App\Models\Region;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Yajra\DataTables\Facades\DataTables;

class BankController extends Controller
{
    const PERMISSION_NAME = 'bank';
    const ROUTE_NAME = 'bank';
    const VIEW_NAME = 'bank';
    const ADD_PERMISSION = self::PERMISSION_NAME . '-create';
    const EDIT_PERMISSION = self::PERMISSION_NAME . '-edit';
    const VIEW_PERMISSION = self::PERMISSION_NAME . '-view';
    const LIST_PERMISSION = self::PERMISSION_NAME . '-list';
    const DELETE_PERMISSION = self::PERMISSION_NAME . '-delete';

    /**
     * @var Bank
     */
    protected Bank $_dbModel;


    /**
     * @var
     */
    protected string $viewName;

    /**
     * @var
     */
    protected string $routeName;

    protected EmployeeServices $employeeServices;

    protected PublicFunctions $publicFunctions;


    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    function __construct(Bank $bank, EmployeeServices $employeeServices, PublicFunctions $publicFunctions)
    {
        $this->middleware('auth');
        $this->middleware('permission:' . self::LIST_PERMISSION . '|' . self::ADD_PERMISSION . '|' . self::EDIT_PERMISSION . '|' . self::DELETE_PERMISSION, ['only' => ['index', 'show']]);
        $this->middleware('permission:' . self::ADD_PERMISSION, ['only' => ['create', 'store']]);
        $this->middleware('permission:' . self::EDIT_PERMISSION, ['only' => ['edit', 'update']]);
        $this->middleware('permission:' . self::DELETE_PERMISSION, ['only' => ['destroy']]);
        $this->_dbModel = $bank;
        $this->viewName = self::VIEW_NAME;
        $this->routeName = self::ROUTE_NAME;
        $this->employeeServices = $employeeServices;
        $this->publicFunctions = $publicFunctions;
    }


    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index( Request $request): View
    {
        $permissionCreate = self::ADD_PERMISSION;
        $permissionEdit = self::EDIT_PERMISSION;
        $permissionDelete = self::DELETE_PERMISSION;
        $routeCreate = route("{$this->routeName}.create");
        $routeGetData = route("{$this->routeName}.data");
        $routeSave = route("{$this->routeName}.save.data");
        $pageTitle = "Bank Management";
        $regions = Region::all();
        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);
        return view("pages.{$this->viewName}.index",
            compact(
                'permissionCreate',
                'permissionEdit',
                'permissionDelete',
                'routeCreate',
                'routeSave',
                'routeGetData',
                'regions',
                'isAdmin',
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

            $currentRegionId = $this->employeeServices->getCurrentUserRegionId();
            $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);

            $user = auth()->user();

            if($isAdmin) {
                $rows = $this->_dbModel::orderBy('name')->get();
            }else{
                $rows = $this->getBanksByRegionId($currentRegionId);
            }
            return DataTables::of($rows)
                ->addIndexColumn() // Automatically adds a serial number column
                ->addColumn('status', function ($row) {
                    return $row->status == 1 ? "Yes" : "No";
                })
                ->addColumn('region', function ($row) {
                    $names = $row->regions->pluck('name')->toArray();
                    return implode(', ', array_map('e', $names)); // Escape for HTML
                })
                ->addColumn('action', function ($row) use($user, $isAdmin) {
                    $actions = '';
                    $regions = '';
                    $regionIds = $row->regions->pluck('id')->toArray();
                    if(!empty($regionIds))
                        $regions = implode(',', $regionIds);
                    if ($user->can(self::EDIT_PERMISSION)) {
                        $actions .= '<a href="' . route("{$this->routeName}.edit", $row->id) . '"
                        class="btn btn-primary-soft btn-sm me-1"
                        data-bs-toggle="modal" data-bs-target="#addEditFormBankModal"
                        data-bs-row-id="' . $row->id . '"
                        data-bs-name="' . e($row->name) . '"
                        data-bs-region="' . $regions . '"
                        data-bs-status="' . e($row->status) . '">
                            <i class="fa fa-edit"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Edit ' . e($row->name) . '">

                            </i>
                        </a>';
                    }
                    if ($user->can(self::DELETE_PERMISSION)) {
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


    private function getBanksByRegionId($region_id)
    {
        return Bank::whereHas('regions', function ($query) use ($region_id) {
            $query->where('regions.id', $region_id);
        })
            ->with('regions')
            ->where('status', 1)
            ->orderBy('name')
            ->get();
    }


    /**
     * Save or update region data for DataTable via AJAX.
     *
     * @param Request $request
     * @return mixed
     */
    public function saveAjaxData(Request $request): mixed
    {

        // Improved validation: added a specific rule for id and 'name' as a string.
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required',
            'row_id' => 'nullable|exists:banks,id', // Optional: validate that id exists in the database
        ]);

        // Extract region_id (this is handled by validation already)
        $rowId = $validatedData['row_id'] ?? null;
        $data = Arr::except($validatedData, ['row_id']); // Remove
        try {
            if ($rowId) {
                // Find and update existing row, handle the case if row does not exist
                $row = $this->_dbModel::findOrFail($rowId);
                $row->update($data);
            } else {
                // Create a new row if id is not provided
                $row = $this->_dbModel::create($data);
            }

            $row->regions()->sync($request->input('region_id', []));

            // Return a success response with a custom message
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
            // Log the exception to the log file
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
    public function create(Request $request): View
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
     * Show the form for editing the specified resource.
     *
     * @param $id
     * @return View
     */
    public function edit($id, Request $request): View
    {
        $request['formAction'] = 'edit';
        $request['pageTitle'] = "Edit {$this->viewName}";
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
