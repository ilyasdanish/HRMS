<?php

namespace App\Http\Controllers;

use App\Models\Classifications;
use App\Models\Region;
use Carbon\Carbon;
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

class ClassificationController extends Controller
{
    const PERMISSION_NAME = 'classification';
    const ROUTE_NAME = 'classification';
    const VIEW_NAME = 'classifications';
    const ADD_PERMISSION = self::PERMISSION_NAME . '-create';
    const EDIT_PERMISSION = self::PERMISSION_NAME . '-edit';
    const VIEW_PERMISSION = self::PERMISSION_NAME . '-view';
    const LIST_PERMISSION = self::PERMISSION_NAME . '-list';
    const DELETE_PERMISSION = self::PERMISSION_NAME . '-delete';

    /**
     * @var Classifications
     */
    protected Classifications $_dbModel;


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
    function __construct(Classifications $classifications)
    {
        $this->middleware('auth');
        $this->middleware('permission:' . self::LIST_PERMISSION . '|' . self::ADD_PERMISSION . '|' . self::EDIT_PERMISSION . '|' . self::DELETE_PERMISSION, ['only' => ['index', 'show']]);
        $this->middleware('permission:' . self::ADD_PERMISSION, ['only' => ['create', 'store']]);
        $this->middleware('permission:' . self::EDIT_PERMISSION, ['only' => ['edit', 'update']]);
        $this->middleware('permission:' . self::DELETE_PERMISSION, ['only' => ['destroy']]);
        $this->_dbModel = $classifications;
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
        $pageTitle = "Classifications Management";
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
                'regions',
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
            $user = auth()->user();
            $rows = $this->_dbModel::orderBy('name')->get();
            return DataTables::of($rows)
                ->addIndexColumn() // Automatically adds a serial number column
                ->addColumn('region', function ($row) {
                    $names = $row->regions->pluck('name')->toArray();
                    return implode(', ', array_map('e', $names)); // Escape for HTML
                })
                ->addColumn('action', function ($row) use ($user) {
                    $actions = '';
                    $regions = '';
                    $regionIds = $row->regions->pluck('id')->toArray();
                    if(!empty($regionIds))
                        $regions = implode(',', $regionIds);

                    if ($user->can(self::EDIT_PERMISSION)) {
                        $actions .= '<a href="' . route("{$this->routeName}.edit", $row->uuid) . '"
                        class="btn btn-primary-soft btn-sm me-1"
                        data-bs-toggle="modal" data-bs-target="#addEditFormClassificationsModal"
                        data-bs-row-id="' . $row->uuid . '"
                        data-bs-name="' . e($row->name) . '"
                        data-bs-region="'.$regions.'"
                        data-bs-description="' . e($row->description) . '"
                        >
                            <i class="fa fa-edit"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Edit ' . e($row->name) . '">

                            </i>
                        </a>';
                    }
                    if ($user->can(self::DELETE_PERMISSION)) {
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
                Rule::unique('classifications', 'name')->ignore($request->row_id, 'uuid'),
            ],
            'description' => 'nullable|string|max:500',
            'row_id' => 'nullable|exists:classifications,uuid',
        ], [
            'name.required' => 'The name field is required.',
            'name.unique' => 'The name has already been taken.',
            'description.required' => 'The details field is required.',
            'row_id.exists' => 'The selected classification ID does not exist.',
        ]);

        // Extract row_id from validated data (nullable)
        $rowId = $validatedData['row_id'] ?? null;

        // Remove 'row_id' from the data array (we don't want to store this in the database)
        $data = Arr::except($validatedData, ['row_id']);

        DB::beginTransaction(); // Start the transaction

        try {
            if ($rowId) {
                // Find and update existing row if 'row_id' is provided
                $row = $this->_dbModel::where('uuid', $rowId)->firstOrFail();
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
        $pageTitle = $request['pageTitle'] ?? "Create new {$this->viewName}";
        $formAction = $request['formAction'];
        $isUpdate = false;
        $row = null;
        if($formAction == 'edit' && $request['row_id']){
            $isUpdate = true;
            $row = $this->_dbModel::where('uuid', $request['row_id'])->first();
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
     * @param string $uuid
     * @param Request $request
     * @return JsonResponse|RedirectResponse
     */
    public function destroy($uuid, Request $request)
    {
        $row = $this->_dbModel::where('uuid', $uuid)->first();

        if ($row && $request->ajax()) {
            $row->delete();
            return response()->json(['success' => 'Record deleted successfully']);
        }


        if($row) $row->delete();
        return redirect()->route("{$this->routeName}.list")
            ->with('success','Record deleted successfully');
    }
}
