<?php

namespace App\Http\Controllers;

use App\Exports\SalaryChartExport;
use App\Http\Services\EmployeeServices;
use App\Http\Services\PayrollServices;
use App\Http\Services\PublicFunctions;
use App\Models\AdvanceSalary;
use App\Models\Attachments;
use App\Models\Department;
use App\Models\Documents;
use App\Models\Employee;
use App\Models\ExpenseCategory;
use App\Models\Expenses;
use App\Models\Payroll;
use App\Models\PayrollItems;
use App\Models\Payslips;
use App\Models\Position;
use App\Models\Region;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Maatwebsite\Excel\Facades\Excel;
use NumberFormatter;
use Yajra\DataTables\Facades\DataTables;

class PayrollController extends Controller
{
    const PERMISSION_NAME = 'payroll-generate-salary';
    const ROUTE_NAME = 'payroll';
    const VIEW_NAME = 'payroll';
    const ADD_PERMISSION = self::PERMISSION_NAME . '-create';
    const EDIT_PERMISSION = self::PERMISSION_NAME . '-edit';
    const VIEW_PERMISSION = self::PERMISSION_NAME . '-view';
    const LIST_PERMISSION = self::PERMISSION_NAME . '-list';
    const DELETE_PERMISSION = self::PERMISSION_NAME . '-delete';
    const LIST_PERMISSION_OWN = 'payroll-employee-salary-list';
    const APPROVE_PERMISSION = self::PERMISSION_NAME . '-approval';
    const SALARY_CHART_PERMISSION = 'payroll-salary-chart';


    // Items
    const PAYROLL_ITEMS_LIST_PERMISSION = 'payroll-items-list';

    // Expenses

    const PAYROLL_EXPENSES_LIST_PERMISSION = 'expenses-list-other';

    // Advance
    const PAYROLL_ADVANCE_LIST_PERMISSION = 'payroll-salary-advance-list-other';
    /**
     * @var Department
     */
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
     * @var Payroll
     */
    protected Payroll $_dbModel;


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
     * @var PayrollServices
     */
    protected PayrollServices $payrollServices;

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    function __construct(Payroll $payroll, Department $department, Position $position, EmployeeServices $employeeServices, PublicFunctions $publicFunctions, PayrollServices $payrollServices)
    {
        $this->middleware('auth');
        $this->middleware('permission:' .
            self::LIST_PERMISSION . '|' .
            self::PAYROLL_ITEMS_LIST_PERMISSION . '|' .
            self::PAYROLL_EXPENSES_LIST_PERMISSION . '|' .
            self::PAYROLL_ADVANCE_LIST_PERMISSION . '|' .
            self::ADD_PERMISSION . '|' .
            self::EDIT_PERMISSION . '|' .
            self::DELETE_PERMISSION,
            ['only' => ['index', 'show']]
        );
        $this->middleware('permission:' . self::ADD_PERMISSION, ['only' => ['create', 'store']]);
        $this->middleware('permission:' . self::EDIT_PERMISSION, ['only' => ['edit', 'update']]);
        $this->middleware('permission:' . self::DELETE_PERMISSION, ['only' => ['destroy']]);
        $this->middleware('permission:' . self::SALARY_CHART_PERMISSION, ['only' => ['salaryChart']]);
        $this->middleware('permission:' . self::APPROVE_PERMISSION . '|' . self::SALARY_CHART_PERMISSION, ['only' => ['wpsSheet', 'exportWpsSheet']]);
        $this->middleware('permission:' . self::LIST_PERMISSION_OWN, ['only' => ['mySalaries']]);
        $this->middleware('permission:' . self::APPROVE_PERMISSION, ['only' => ['approve']]);
        $this->_dbModel = $payroll;
        $this->department = $department;
        $this->position = $position;
        $this->employeeServices = $employeeServices;
        $this->publicFunctions = $publicFunctions;
        $this->viewName = self::VIEW_NAME;
        $this->routeName = self::ROUTE_NAME;

        $this->payrollServices = $payrollServices;
    }


    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request): View
    {
        $user  = auth()->user();
        $currentEmployee  = $user->employee;
        $permissionCreate = self::ADD_PERMISSION;
        $permissionEdit = self::EDIT_PERMISSION;
        $permissionDelete = self::DELETE_PERMISSION;
        $permissionApprove = self::APPROVE_PERMISSION;
        $routeCreate = route("{$this->routeName}.create");
        $routeGetData = route("{$this->routeName}.data");
        $routeSave = route("{$this->routeName}.save.data");

        $routeDeleteAttachment = route("attachment.destroy", ["attachment_id"]);

        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);

        $canEdit =  auth()->user()->can(self::EDIT_PERMISSION);

        $routeName = $this->routeName;
        $pageTitle = "Payroll";
        $pageDescription = "View and manage monthly payroll with ease. Access current and past payroll data, add new payroll items, handle salary advances and expenses efficiently, and view employee gratuity balances.";

        $formAction = $request['formAction'];

        $viewPage = "pages.{$this->viewName}.index";
        $regions = $this->employeeServices->getRegions();
        $currentRegion = $this->employeeServices->getCurrentUserRegionId();


        if($isAdmin){
            $employees = Employee::whereNotIn('status', [0]);
        }else{
            $currentRegion = $this->employeeServices->getCurrentUserRegionId();
            $employees = $this->employeeServices->getEmployeesByRegionQuery($currentRegion)
                ->whereNotIn('status', [0]);
        }

        // Include the specific employee (e.g., for editing a record)
        if (!empty($row)) {
            $employees->orWhere('id', $row->employee_id);
        }

        $employees = $employees->orderBy('employment_id')->get();


        $isUpdate = false;
        $row = null;


        if($formAction == 'create_new' || $formAction == 'edit'){
            $viewPage = "pages.{$this->viewName}.create";
            $pageTitle = "Generate Salary";
            if($formAction == 'edit' && $request['row_id']){
                $pageTitle = "Edit Salary";
                $isUpdate = true;
                $row = $this->_dbModel::where('uuid',trim($request['row_id']))->first();
            }
        }

        $fileTypes = $this->publicFunctions->getFileTypes();

        $expenseStatuses = $this->payrollServices->getExpenseStatuses();
        $expenseCategories = ExpenseCategory::all();
        return view($viewPage,
            compact(
                'permissionCreate',
                'permissionEdit',
                'permissionDelete',
                'permissionApprove',
                'routeCreate',
                'routeSave',
                'routeGetData',
                'routeName',
                'pageTitle',
                'pageDescription',
                'isAdmin',
                'canEdit',
                'row',
                'currentRegion',
                'currentEmployee',
                'regions',
                'employees',
                'isUpdate',
                'fileTypes',
                'expenseStatuses',
                'routeDeleteAttachment',
                'expenseCategories',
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

            $user  = auth()->user();

            $permissionDelete = self::DELETE_PERMISSION;
            $permissionApprove = self::APPROVE_PERMISSION;
            $permissionSalaryChart = self::SALARY_CHART_PERMISSION;
            $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);
            if($isAdmin) {
                $rows = $this->_dbModel::orderBy('name')->get();
            }else{
                $currentRegion = $this->employeeServices->getCurrentUserRegionId();
                $rows = $this->_dbModel::where('region_id', $currentRegion)->orderBy('name')->get();
            }
            return DataTables::of($rows)
                ->addIndexColumn() // Automatically adds a serial number column
                ->addColumn('name', function ($row) {
                    return $row->name;
                })
                ->addColumn('region', function ($row) {
                    return $row->region ? $row->region->name : '';
                })
                ->addColumn('generated_on', function ($row) {
                    return date('d M Y', strtotime($row->generated_date));
                })

                ->addColumn('generated_by', function ($row) {
                    return $row->user->name;
                })

                ->addColumn('approved_on', function ($row) {
                    return $row->approved_date ? date('d M Y', strtotime($row->approved_date)) : null;
                })

                ->addColumn('approved_by', function ($row) {
                    return $row->approver ? $row->approver->name : null;
                })

                ->addColumn('status', function ($row) {


                    if($row->status == 1) {
                        return '<span class="badge bg-success">Approved</span>';
                    }else if($row->status == 2) {
                        return '<span class="badge bg-danger">Rejected</span>';
                    }else if(!$row->status) {
                        return '<span class="badge bg-warning">Pending</span>';
                    }
                })

                ->addColumn('action', function ($row) use($permissionDelete, $permissionApprove, $isAdmin, $permissionSalaryChart, $user){
                    $actions = '';
                    $canApprove = $user->can($permissionApprove) ?: 0;
                    if (($isAdmin || $canApprove) && !$row->status) {
                        $actions .= '<a href="' . route("{$this->routeName}.details", $row->uuid) . '"
                        class="btn btn-primary-soft btn-sm me-1"
                        data-bs-toggle="tooltip"
                        data-bs-placement="top"
                        title="Salary Approval"
                        >
                           <i class="fa fa-check"></i>
                        </a>';
                    }

                    if ($isAdmin || $user->can($permissionSalaryChart)) {
                        $actions .= '<a href="' . route("{$this->routeName}.salary.chart.list", $row->uuid) . '"
                        class="btn btn-primary-soft btn-sm me-1"
                        data-bs-toggle="tooltip"
                        data-bs-placement="top"
                        title="Employee salary chart"
                        >
                           <i class="fa fa-list"></i>
                        </a>';
                    }

                    if (($isAdmin || $user->can($permissionApprove) || $user->can($permissionSalaryChart) && $row->status)) {
                        $actions .= '<a href="' . route("{$this->routeName}.salary.wps.sheet", $row->uuid) . '"
                        class="btn btn-primary-soft btn-sm me-1"
                        data-bs-toggle="tooltip"
                        data-bs-placement="top"
                        title="Download for WPS"
                        >
                           <i class="fa fa-download"></i>
                        </a>';
                    }

                    if ($isAdmin || (!$row->status && $user->can($permissionDelete))) {
                        $actions .= '<button data-route="' . route("{$this->routeName}.destroy", $row->uuid) . '"
                        data-csrf="' . csrf_token() . '"
                        class="btn btn-danger-soft btn-sm me-1 delete-confirm"
                        data-bs-toggle="tooltip"
                        data-bs-placement="top"
                        title="Delete ' . e(date('F Y', strtotime($row->name))) . ' salary">
                            <i class="fa fa-trash"></i>
                        </button>';
                    }

                    return $actions;
                })
                ->rawColumns(['status', 'action', 'attachments']) // Allow raw HTML in action column
                ->make(true);
        }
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
        $user = auth()->user();
        $today = now()->toDateString();
        $status = (int)$request->input('status', 0);
        $isRegion = $request->input('region_id');

        $currentRegion = $isRegion ?? $this->employeeServices->getCurrentUserRegionId();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:7',
                Rule::unique('payroll')
                    ->where(function ($query) use ($currentRegion) {
                        return $query->where('region_id', $currentRegion);
                    })
                    ->ignore($request->row_id), // Allow update when editing
            ],
            'row_id' => 'nullable|exists:payroll,id',
        ], [
            'name.required' => 'The month field is required.',
            'name.unique' => 'Salary already generated for the month of ' . date('F Y', strtotime($request->name)),
            'name.max' => 'Provide month like YYYY-MM',
            'row_id.exists' => 'The selected ID does not exist.',
        ]);


        $rowId = $validated['row_id'] ?? null;
        $data = Arr::except($validated, ['row_id']);
        $data['user_id'] = $user->id;
        $data['status'] = $status;
        $data['generated_date'] = $today;
        $data['region_id'] = $currentRegion;

        DB::beginTransaction(); // Start the transaction
        try {

            if ($rowId) {
                // Find and update existing row if 'row_id' is provided
                $row = $this->_dbModel::findOrFail($rowId);
                $this->payrollServices->calculateSalaries($row);
                $row->update($data); // Update the record with the provided data
            } else {
                // Create a new row if 'row_id' is not provided
                $row = $this->_dbModel::create($data); // Create new record
                $this->payrollServices->calculateSalaries($row);
            }

            DB::commit(); // Commit the transaction if everything is successful

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $rowId ? "{$this->viewName} updated successfully" :  "{$this->viewName} create successfully",
                ]);
            }else{
                return redirect()->route("{$this->routeName}.list")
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
                return redirect()->route("{$this->routeName}.list")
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
     * @param Payroll $payroll
     * @return View
     */
    public function show(Payroll $payroll): View
    {
        return view("pages.{$this->viewName}.show",compact('payroll'));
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
    public function destroy(string $uuid, Request $request)
    {
        $row = $this->_dbModel::with(['payrollMetas', 'region', 'user', 'payslips.meta', 'payslips.employee'])->where('uuid', $uuid)->firstOrFail();

        // First need to change related items for payroll_items and advance_salary

        $result  = $this->payrollServices->deletePayroll($row);

        if($row && !empty($result)) $row->delete();

        if ($row && !empty($result) && $request->ajax()) {
            return response()->json(['success' => 'Record deleted successfully']);
        }else if(empty($result)){
            return redirect()->back()
                ->with('error','Deletion payroll month ' . date('F, Y', strtotime($row->name)) . ' has been declined.');
        }

        return redirect()->route("{$this->routeName}.list")
            ->with('success','Record deleted successfully');
    }

    /**
     * Display a listing of the resource.
     *
     * @param $uuid
     * @param Request $request
     * @return array
     */
    public function salaryChartElements($uuid, Request $request): array
    {

        $user = auth()->user();
        $permissionApprove = self::APPROVE_PERMISSION;
        $routeApprove = route("{$this->routeName}.approve", [$uuid]);

        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);

        $canApprove =  $isAdmin || $user->can($permissionApprove);

        $row = $this->_dbModel::with(['payrollMetas', 'region', 'user', 'payslips.meta', 'payslips.employee'])->where('uuid',trim($uuid))->first();

        $totals =  $row->payrollMetas->pluck('meta_value', 'meta_key')->toArray();

        $netSalary = round($totals['net_salary'], 2);
        $netSalaryInWords = ucfirst(numberToWordsWithDecimal($netSalary));

        $routeName = $this->routeName;
        $pageTitle = $request['pageTitle'] ?? "Employee salary chart for " . date('F, Y', strtotime($row->name));

        return compact(

            'permissionApprove',
            'routeApprove',
            'routeName',
            'pageTitle',
            'isAdmin',
            'canApprove',
            'row',
            'totals',
            'netSalaryInWords'
        );

    }

    public function salaryChart($uuid, Request $request): View
    {
        $allElements = $this->salaryChartElements($uuid, $request);

        $viewPage = "pages.{$this->viewName}.chart.index";
        return view($viewPage,
            $allElements
        );
    }

    public function wpsSheet($uuid, Request $request): View
    {
        $allElements = $this->salaryChartElements($uuid, $request);

        $viewPage = "pages.{$this->viewName}.chart.wps";
        return view($viewPage,
            $allElements
        );
    }

    public function exportWpsSheet($uuid, Request $request)
    {
        $row = $this->_dbModel::with([
            'payrollMetas', 'region', 'user',
            'payslips.meta', 'payslips.employee', 'payslips.employee'
        ])->where('uuid', trim($uuid))->firstOrFail();

        $totals = $row->payrollMetas->pluck('meta_value', 'meta_key')->toArray();

        $netSalary = round($totals['net_salary'] ?? 0, 2);
        $netSalaryInWords = ucfirst(numberToWordsWithDecimal($netSalary));

        return Excel::download(
            new SalaryChartExport($row->payslips, $netSalary, $netSalaryInWords),
            $row->name . '-salaries-wps-file-export.xlsx'
        );
    }

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return View
     */
    public function mySalaries( Request $request): View
    {

        $currentMonth = Carbon::now();
        $lastMonth = Carbon::now()->subMonth();

        $user = auth()->user();
        $currentEmployee = $user->employee;
        $currentEmployeeFields = $user->employee?->meta_fields;
        $employeeId = $currentEmployee->id;
        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);
        $payslips = Payslips::with(['payroll', 'meta', 'employee'])
            ->where('employee_id', $employeeId)
            ->orderBy(Payroll::select('name')->whereColumn('payroll.id', 'payslips.pay_id'), 'desc') // order by payroll name
            ->get();


        $yearToDateEarnings = $payslips->flatMap(function ($payslip) {
            return $payslip->meta
                ->where('meta_key', 'net_salary')
                ->pluck('meta_value')
                ->map(fn($value) => (float) $value);
        })->sum();

        $payslip = $payslips->first(function ($p) use ($currentMonth) {
            return $p->created_at->month === $currentMonth->month &&
                $p->created_at->year === $currentMonth->year;
        });

        // If current month not found, try last month
        if (! $payslip) {
            $payslip = $payslips->first(function ($p) use ($lastMonth) {
                return $p->created_at->month === $lastMonth->month &&
                    $p->created_at->year === $lastMonth->year;
            });
        }

        $payPolicy = Documents::where('status', 1)->where('type', 'company-document')
            ->with('latestAttachment')
            ->whereRaw('LOWER(name) LIKE ?', ['%pay & compensation%'])
            ->orderByDesc('updated_at')
            ->first();

        $gratuity = $this->employeeServices->calculateGratuity($currentEmployee);


        $routeName = $this->routeName;
        $pageTitle = "Remuneration";
        $pageDescription = 'View salary details, earnings, and payslips. Download salary certificates and employment letters. Check the FAQ for quick answers.';
        $viewPage = "pages.{$this->viewName}.salaries";
        return view($viewPage,
            compact(
                'pageTitle',
                'pageDescription',
                'routeName',
                'pageTitle',
                'isAdmin',
                'currentEmployee',
                'currentEmployeeFields',
                'payPolicy',
                'yearToDateEarnings',
                'payslips',
                'payslip',
                'gratuity'
            )
        );
    }

    /**
     * Display a listing of the resource.
     *
     * @param $uuid
     * @param Request $request
     * @return View
     */
    public function payslip($uuid, Request $request): View
    {

        $user = auth()->user();
        $permissionApprove = self::APPROVE_PERMISSION;
        $routeApprove = route("{$this->routeName}.approve", [$uuid]);

        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);

        $canApprove =  $isAdmin || $user->can($permissionApprove);

        $payslip = Payslips::with(['payroll', 'payroll.region', 'meta', 'employee'])
            ->where('uuid', trim($uuid))
            ->firstOrFail();

        $itemMeta = $payslip->meta->firstWhere('meta_key', 'item_ids');
        $itemIds = $itemMeta ? json_decode($itemMeta->meta_value, true) : [];

        $payrollItems = collect();
        if (!empty($itemIds)) {
            $payrollItems = PayrollItems::whereIn('id', $itemIds)->get();
        }

        // Advance Salary
        $advanceSalaryMeta = $payslip->meta->firstWhere('meta_key', 'advance_salary_ids');
        $advanceSalaryIds = $advanceSalaryMeta ? json_decode($advanceSalaryMeta->meta_value, true) : [];

        $advanceSalaries = collect();
        $advanceSalariesAmount = 0;
        if (!empty($advanceSalaryIds)) {
            $advanceSalaries = AdvanceSalary::whereIn('id', $advanceSalaryIds)->get();
            $advanceSalariesAmount = $advanceSalaries->pluck('amount')->sum();
        }

        // Expenses
        $expensesMeta = $payslip->meta->firstWhere('meta_key', 'expense_ids');
        $expenseIds = $expensesMeta ? json_decode($expensesMeta->meta_value, true) : [];

        $expenses = collect();
        if (!empty($expenseIds)) {
            $expenses = Expenses::whereIn('id', $expenseIds)->get();
        }



        $employeeFields = $payslip->employee?->meta_fields;
        $payslipMeta = $payslip->meta->pluck('meta_value', 'meta_key')->toArray();

        $additions = $payrollItems->where('type', '!=', 'Deduction');
        $deductions = $payrollItems->where('type', 'Deduction');

        $totalDeductions = collect();

        $totalItemsDeductions = $deductions->pluck('amount')->sum();
        $totalAdditions = $additions->pluck('amount')->sum();

        if($totalItemsDeductions > 0){
            $totalDeductions->push($totalItemsDeductions);
        }

        // Advance Salaries
        if($advanceSalariesAmount > 0){
            $totalDeductions->push($advanceSalariesAmount);
        }

        $totalUnPaidLeaves = collect();

        if(!empty($payslipMeta['leave_full_day_deductions'])){
            $totalUnPaidLeaves->push(abs($payslipMeta['leave_full_day_deductions']));
        }

        if(!empty($payslipMeta['leave_half_day_deductions'])){
            $totalUnPaidLeaves->push(abs($payslipMeta['leave_half_day_deductions']));
        }

        $totalUnPaidLeaves = $totalUnPaidLeaves->sum() ?? 0;

        $totalDeductions->push($totalUnPaidLeaves);



        $totalDeductions =  $totalDeductions->sum();


        $netSalary = round($payslipMeta['net_salary'], 2);
        $netSalaryInWords = ucfirst(numberToWordsWithDecimal($netSalary));
        $routeName = $this->routeName;
        $pageTitle = "Employee salary chart for " . date('F, Y', strtotime($payslip->payroll->name));
        $viewPage = "pages.{$this->viewName}.payslip";


        // Date
        $endOfMonth = Carbon::parse($payslip->payroll->approved_date ?? $payslip->payroll->generated_date)->endOfMonth();
        return view($viewPage,
            compact(

                'permissionApprove',
                'routeApprove',
                'routeName',
                'pageTitle',
                'isAdmin',
                'canApprove',
                'payslip',
                'payslipMeta',
                'additions',
                'deductions',
                'totalDeductions',
                'totalAdditions',
                'employeeFields',
                'netSalaryInWords',
                'totalUnPaidLeaves',
                'endOfMonth',
                'advanceSalaries',
                'expenses',
            )
        );
    }

    /**
     * @param $uuid
     * @return RedirectResponse
     */

    public function approve($uuid): RedirectResponse
    {
        $row = $this->_dbModel::with(['payrollMetas', 'region', 'user', 'payslips.meta', 'payslips.employee'])->where('uuid',trim($uuid))->first();
        $result = '';
        if($row){
            $result  = $this->payrollServices->approve($row);
        }

        if(!empty($result)){
            return redirect()->route("{$this->routeName}.list")
                ->with('success','Payroll month ' . date('F, Y', strtotime($row->name)) . ' has been approved successfully.');
        }else{
            return redirect()->back()
                ->with('error','Payroll month ' . date('F, Y', strtotime($row->name)) . ' has been declined.');
        }
    }


    public function getGratuityAjaxData(Request $request)
    {
        if ($request->ajax()) {

            $currentRegion = $this->employeeServices->getCurrentUserRegionId();

            $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);

            if($isAdmin){
                $employees = Employee::whereNotIn('status', [0])->orderBy('employment_id')->get();
            }else{
                $employeesQuery = $this->employeeServices->getEmployeesByRegionQuery($currentRegion)
                    ->whereNotIn('status', [0]);
                $employees = $employeesQuery->orderBy('employment_id')->get();
            }
            return DataTables::of($employees)
                ->addColumn('employee_id', function ($row) {
                    return $row->employment_id;
                })
                ->addColumn('name', function ($row) {
                    return $row->full_name;
                })
                ->addColumn('joining_date', function ($row) {
                    if(!empty($row->meta_fields['joining_date']))
                        return date('d/m/Y', strtotime($row->meta_fields['joining_date']));
                    else  return '-';
                })
                ->addColumn('service_years', function ($row) {
                    if(!empty($row->meta_fields['joining_date']) && !empty($row->meta_fields['basic_salary']))
                        return $this->employeeServices->calculateGratuity($row)['years_of_service'];
                    else  return '-';
                })
                ->addColumn('basic_salary', function ($row) {
                    return $row->meta_fields['basic_salary'];
                })
                ->addColumn('paid_currency', function ($row) {
                    return $row->meta_fields['paid_currency'] ?? "AED";
                })
                ->addColumn('amount', function ($row) {
                    return $this->employeeServices->calculateGratuity($row)['gratuity_amount'];
                })
                ->addColumn('region', function ($row) {
                    return $row->region ? $row->region->name : '';
                })

                ->rawColumns(['status', 'action']) // Allow raw HTML in action column
                ->make(true);
        }
    }

}
