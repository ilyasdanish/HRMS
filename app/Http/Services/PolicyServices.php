<?php
namespace App\Http\Services;

use App\Models\Attachments;
use App\Models\Department;
use App\Models\Documents;
use App\Models\Employee;
use App\Models\Policy;
use App\Models\Position;
use App\Models\Region;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class PolicyServices
{
    const PERMISSION_NAME = 'policy';
    const ROUTE_NAME = 'policy';
    const VIEW_NAME = 'policy';
    const ADD_PERMISSION = self::PERMISSION_NAME . '-create';
    const EDIT_PERMISSION = self::PERMISSION_NAME . '-edit';
    const VIEW_PERMISSION = self::PERMISSION_NAME . '-view';
    const LIST_PERMISSION = self::PERMISSION_NAME . '-list';
    const DELETE_PERMISSION = self::PERMISSION_NAME . '-delete';


    protected Department $department;

    /**
     * @var Position
     */
    protected Position $position;

    /**
     * @var Employee
     */
    protected Employee $employee;

    /**
     * @var Region
     */
    protected Region $region;

    /**
     * @var Policy
     */
    protected Policy $_dbModel;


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
     * @param Policy $policy
     * @param Department $department
     * @param Position $position
     * @param EmployeeServices $employeeServices
     * @param PublicFunctions $publicFunctions
     */
    function __construct(Policy $policy, Department $department, Position $position, EmployeeServices $employeeServices, PublicFunctions $publicFunctions)
    {

        $this->_dbModel = $policy;
        $this->department = $department;
        $this->position = $position;
        $this->employeeServices = $employeeServices;
        $this->publicFunctions = $publicFunctions;
        $this->viewName = self::VIEW_NAME;
        $this->routeName = self::ROUTE_NAME;
    }

    public function getRowById($id, $idType = 'id'){
        return $this->_dbModel::where($idType,trim($id))->first();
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

            if(!$request->input('onlyEmployee')) {
                // Global query, no filters
                $rows = $this->_dbModel::with(['regions', 'departments', 'positions', 'employees', 'attachments'])->orderBy('updated_at')->get();
            } else {
                $user  = auth()->user();
                $currentEmployee = $user->employee;
                $currentEmployeeFields = $currentEmployee->meta_fields;

                // Get all parent department IDs + current one
                $departmentId = $currentEmployeeFields['department_id'] ?? null;
                $allDeptIds = $departmentId ? array_merge([$departmentId], $this->getAllParentIds($departmentId)) : [];


                // Start building the query
                $query = $this->_dbModel::with(['regions', 'departments', 'positions', 'employees', 'attachments'])
                ->where('status', 1);

                $query->where(function ($query) use ($currentEmployeeFields, $currentEmployee, $allDeptIds) {
                    $query->where(function ($q) use ($currentEmployee, $currentEmployeeFields, $allDeptIds) {
                        // 1. Match specific employee (short-circuit)
                        $q->whereHas('employees', function ($q2) use ($currentEmployee) {
                            $q2->where('employee_id', $currentEmployee->id);
                        });

                    })->orWhere(function ($q) use ($currentEmployee, $currentEmployeeFields, $allDeptIds) {
                        // 2. Only apply region, department, position if not employee-specific
                        $q->whereDoesntHave('employees') // NOT employee-specific
                        ->where(function ($nested) use ($currentEmployeeFields, $allDeptIds) {

                            // Region
                            $nested->where(function ($q2) use ($currentEmployeeFields) {
                                $q2->whereDoesntHave('regions')
                                    ->orWhereHas('regions', function ($q3) use ($currentEmployeeFields) {
                                        $q3->where('region_id', $currentEmployeeFields['region_id']);
                                    });
                            });

                            // Department (with parents)
                            $nested->where(function ($q2) use ($allDeptIds) {
                                $q2->whereDoesntHave('departments')
                                    ->orWhereHas('departments', function ($q3) use ($allDeptIds) {
                                        $q3->whereIn('department_id', $allDeptIds);
                                    });
                            });

                            // Position
                            $nested->where(function ($q2) use ($currentEmployeeFields) {
                                $q2->whereDoesntHave('positions')
                                    ->orWhereHas('positions', function ($q3) use ($currentEmployeeFields) {
                                        $q3->where('position_id', $currentEmployeeFields['position_id']);
                                    });
                            });
                        });
                    });
                });


                // Execute the query and order the results
                $rows = $query->orderBy('updated_at')->get();

            }

            return DataTables::of($rows)
                ->addIndexColumn() // Automatically adds a serial number column
                ->addColumn('status', function ($row) {
                    return $row->status == 1 ? "<span class='badge bg-success p-2'>Published</span>" : "<span class='badge bg-warning p-2'>Draft</span>";
                })
                ->addColumn('department', function ($row) {
                    $names = $row->departments->pluck('name')->toArray();
                    return implode(', ', array_map('e', $names)); // Escape for HTML
                })
                ->addColumn('position', function ($row) {
                    $names = $row->positions->pluck('name')->toArray();
                    return implode(', ', array_map('e', $names)); // Escape for HTML
                })
                ->addColumn('region', function ($row) {
                    $names = $row->regions->pluck('name')->toArray();
                    return implode(', ', array_map('e', $names)); // Escape for HTML
                })
                ->addColumn('employee', function ($row) {
                    $names = $row->employees->pluck('full_name')->toArray();
                    return implode(', ', array_map('e', $names)); // Escape for HTML
                })
                ->addColumn('last_update', function ($row) {
                    return date('d F Y', strtotime($row->updated_at));

                })
                ->addColumn('attachments', function ($row) {
                    $actions = '';
                    if($row->attachments) {
                        foreach ($row->attachments as $attachment) {
                            if ( $attachment ) {
                                $actions .= '<a href="' . URL::signedRoute('secure.download', ['uuid' => $attachment->uuid]) . '"
                                    target="_blank"
                                    class="btn btn-success-soft btn-sm me-1"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="top"
                                    title="View attachment">
                                        <i class="fa fa-eye"></i>
                                </a>';
                            }
                        }

                        return $actions;
                    }
                })
                ->addColumn('action', function ($row) {
                    $actions = '';
                    $departments = '';
                    $positions = '';
                    $regions = '';
                    $employees = '';
                    $departmentIds = $row->departments->pluck('id')->toArray();
                    $positionIds = $row->positions->pluck('id')->toArray();
                    $regionIds = $row->regions->pluck('id')->toArray();
                    $employeeIds = $row->employees->pluck('id')->toArray();
                    if(!empty($departmentIds))
                        $departments = implode(',', $departmentIds);
                    if(!empty($positionIds))
                        $positions = implode(',', $positionIds);
                    if(!empty($regionIds))
                        $regions = implode(',', $regionIds);
                    if(!empty($employeeIds))
                        $employees = implode(',', $employeeIds);

                    $files = [];
                    if(!empty($row->attachments)){
                        foreach ($row->attachments as $file){
                            $files[] = [
                                'id' => $file->id,
                                'filename' => $file->filename,
                                'path' => URL::signedRoute('secure.download', ['uuid' => $file->uuid]),
                                'filetype' => pathinfo($file->filename, PATHINFO_EXTENSION)
                            ];
                        }
                    }


                    if (auth()->user()->can(self::EDIT_PERMISSION)) {
                        $actions .= '<a href="' . route("{$this->routeName}.edit", $row->id) . '"
                        class="btn btn-primary-soft btn-sm me-1"
                        data-bs-toggle="modal" data-bs-target="#addEditPolicyFormModal"
                        data-bs-row-id="' . $row->id . '"
                        data-bs-name="' . e($row->name) . '"
                        data-bs-department="' .$departments . '"
                        data-bs-position="' . $positions .'"
                        data-bs-region="' . $regions .'"
                        data-bs-employee="' . $employees .'"
                        data-bs-attachments="' . e(json_encode($files)) . '"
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
                ->rawColumns(['status', 'action', 'attachments']) // Allow raw HTML in action column
                ->make(true);
        }
    }

    public static function getAllParentIds($departmentId): array
    {
        return Cache::remember("department_parents_{$departmentId}", 3600, function () use ($departmentId) {
            $allDepartments = Department::all(['id', 'parent_id'])->keyBy('id');
            $parents = [];
            $currentId = $departmentId;

            while (isset($allDepartments[$currentId]) && $allDepartments[$currentId]->parent_id) {
                $parentId = $allDepartments[$currentId]->parent_id;
                $parents[] = $parentId;
                $currentId = $parentId;
            }

            return $parents;
        });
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
        $today = now()->toDateString();
        $status = (int)$request->input('status', 0);
        $policyDate = $request->input('date', now());

        // Validation rules
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:policy,name,' . $request->row_id, // Ensure 'name' is unique, but exclude current row if updating
            'row_id' => 'nullable|exists:policy,id', // Validate that 'row_id' exists if provided
        ], [
            // Custom error messages
            'name.required' => 'The name field is required.',
            'name.unique' => 'The name has already been taken.',
            'row_id.exists' => 'The selected position ID does not exist.',
        ]);

        $rowId = $validated['row_id'] ?? null;
        $data = Arr::except($validated, ['row_id']);
        $data['user_id'] = auth()->id();
        $data['status'] = $status;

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


            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $filename = time() . '_' . $file->getClientOriginalName(); // Unique filename
                    $path = $file->storeAs('uploads/global/attachments', $filename);

                    $files= [
                        'record_id' => $row->id,
                        'filename' => $file->getClientOriginalName(),
                        'path' => $path,
                        'type' => 'policy',
                        'filetype' => $file->getClientMimeType(),
                    ];
                    Attachments::create($files);
                }
            }

            $row->departments()->sync($request->input('department_id', []));
            $row->positions()->sync($request->input('position_id', []));
            $row->regions()->sync($request->input('region_id', []));
            $row->employees()->sync($request->input('employee_id', []));

            DB::commit(); // Commit the transaction if everything is successful

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $rowId ? "{$this->viewName} updated successfully" :  "{$this->viewName} create successfully",
                ]);
            }else{
                return redirect()->back()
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
        $request['formAction'] = 'create_new';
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
        return $this->saveAjaxData($request);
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
        $row = $this->_dbModel::where('uuid', $uuid);

        if ($row && $request->ajax()) {
            $row->delete();
            return response()->json(['success' => 'Record deleted successfully']);
        }


        if($row) $row->delete();
        return redirect()->back()
            ->with('success','Record deleted successfully');
    }

}
