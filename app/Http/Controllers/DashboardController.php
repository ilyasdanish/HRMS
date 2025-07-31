<?php

namespace App\Http\Controllers;

use App\Http\Services\AttendanceStatisticsService;
use App\Http\Services\EmployeeServices;
use App\Http\Services\PublicFunctions;
use App\Models\Checklists;
use App\Models\ChecklistSections;
use App\Models\CompanyValues;
use App\Models\Documents;
use App\Models\Employee;
use App\Models\Holiday;
use App\Models\Leave;
use App\Models\LeaveTypes;
use App\Models\Region;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class DashboardController extends Controller
{
    protected EmployeeServices $employeeServices;
    protected PublicFunctions $publicFunctions;

    /**
     * @var AttendanceStatisticsService
     */
    protected AttendanceStatisticsService $statisticsService;
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(
        EmployeeServices $employeeServices,
        AttendanceStatisticsService $statisticsService,
        PublicFunctions $publicFunctions
    )
    {
        $this->middleware('auth');
        $this->employeeServices = $employeeServices;
        $this->statisticsService = $statisticsService;
        $this->publicFunctions = $publicFunctions;
    }

    /**
     * Show the application dashboard.
     *
     * @param Request $request
     * @return Renderable
     */
    public function index( Request $request, $type = null)
    {

        $user = auth()->user();
        $roleClass = '';
        if ($user && $user->roles->contains('color', 'admin')) {
            if (! $request->hasCookie('dashboardType')) {
                $this->setDashboardType('manager');
            }
            $dashboardType = $request->cookie('dashboardType', $type ?? 'manager');

            $dashboard = $this->dashboardElements($request, $dashboardType);
        }else {
            $dashboard = $this->dashboardElements($request, 'employee');
        }
        return view('dashboard',
            $dashboard
        );
    }

    public function employeeDashboard(Request $request)
    {
        $this->setDashboardType('employee');
        return redirect()->route('dashboard.home'); // or use route name or URL
    }

    public function managerDashboard(Request $request)
    {
        $this->setDashboardType('manager');
        return redirect()->route('dashboard.home'); // or use route name or URL
    }

    public function setDashboardType($type): void
    {
        // Set the cookie to expire in 1 day
        Cookie::queue('dashboardType', $type, 60 * 24); // Set for 1 day
    }

    public function dashboardElements(Request $request, $type = 'manager'){

        $user = auth()->user();
        $currentEmployee = $user->employee ?? null;
        $checklist = $this->employeeServices->getDashboardChecklist($user, 'dashboard');

        $regions = Region::all();
        $currentRegion = $this->employeeServices->getCurrentUserRegionId();

        $companyValues = CompanyValues::with(['attachments' => function ($q) {
            $q->orderByDesc('created_at');
        }])->get();



        $handBook = Documents::where('status', 1)->where('type', 'company-document')
            ->whereRaw('LOWER(name) LIKE ?', ['%handbook%'])
            ->whereHas('regions', function ($query) use ($currentRegion) {
                $query->where('region_id', $currentRegion);
            })
            ->orderByDesc('updated_at')
            ->first();

        if (!$handBook) {
            // fallback to global document (no region assigned)
            $handBook = Documents::where('type', 'company-document')
                ->whereRaw('LOWER(name) LIKE ?', ['%handbook%'])
                ->whereDoesntHave('regions') // documents with no region assigned
                ->orderByDesc('updated_at')
                ->first();
        }


        $todayAttendanceStats = $currentEmployee ? $this->statisticsService->getStatistics($currentEmployee) : [];

        $leaveBalanceStats = $this->leaveBalance($currentEmployee, $currentRegion);

        $lastLeaveStatus = $this->lastLeaveStatus($currentEmployee);

        // Surveys
        $surveys = $this->getSurveys($request);

        return compact(
            'currentEmployee',
            'checklist',
            'regions',
            'currentRegion',
            'companyValues',
            'handBook',
            'type',
            'todayAttendanceStats',
            'leaveBalanceStats',
            'lastLeaveStatus',
            'surveys'
        );
    }




    public function getUpcomingBirthdays(Request $request)
    {
        $today = Carbon::today();
        $limitDate = $today->copy()->addDays(30);
        $todayMD = $today->format('m-d');
        $limitMD = $limitDate->format('m-d');
        $crossesYear = $today->month > $limitDate->month;

        $query = Employee::whereNotIn('status', [0])
            ->whereHas('fields', function ($q) use ($todayMD, $limitMD, $crossesYear) {
                $q->where('meta_key', 'date_of_birth')
                    ->whereNotNull('meta_value')
                    ->whereRaw("
                  DATE_FORMAT(STR_TO_DATE(meta_value, '%Y-%m-%d'), '%m-%d') " .
                        ($crossesYear ? "NOT BETWEEN ? AND ?" : "BETWEEN ? AND ?"),
                        [$crossesYear ? $limitMD : $todayMD, $crossesYear ? $todayMD : $limitMD]
                    );
            })
            ->with(['fields'])
            ->orderByRaw("DATE_FORMAT(STR_TO_DATE((SELECT meta_value FROM employees_meta WHERE employees_meta.employee_id = employees.id AND meta_key = 'date_of_birth'), '%Y-%m-%d'), '%m-%d')")
            ->limit(5);

        $employees = $query->get();

        // If no upcoming birthdays, show empty response
        if ($employees->isEmpty()) {
            return DataTables::of(collect([]))
                ->addColumn('employee', fn () => '')
                ->with('emptyTable', 'No birthdays found')
                ->make(true);
        }

        return DataTables::of($employees)
            ->addColumn('employee', function ($row) {
                $dob = $row->fields->firstWhere('meta_key', 'date_of_birth')?->meta_value;
                $profileImage = $row->fields->firstWhere('meta_key', 'profile_image')?->meta_value;

                if( !empty($profileImage)):
                    $image = URL::signedRoute('secure.image.preview.direct', ['path' => encrypt($profileImage)]);
                    $img =  '<a href="#" class="avatar avatar-xl">
                                    <img src="' . $image . '" class="img-fluid rounded-circle" alt="' . $row->full_name . '">
                                </a>';
                else:
                    $img = '<div class="d-flex align-items-center justify-content-center avatar avatar-xl rounded-circle border border-dashed me-2 flex-shrink-0 text-dark frames">
                                    <i class="fa fa-image text-gray-3 fs-16"></i>
                                </div>';
                endif;
                return '<div  class="d-flex align-items-center justify-content-between">' . $img . '
                            <div class="ms-2">
                                <p class="text-dark mb-0"><a href="#">' . $row->full_name . '</a></p>
                                <span class="fs-12">' . ($dob ? Carbon::parse($dob)->format('d M Y') : '') . '</span>
                            </div>
                            <div class="buttons flex-grow-1 text-end">
                                <button type="button" class="btn btn-primary rounded-circle btn-sm ms-auto sr-only"><i class="fa fa-comment-alt"></i> </button>
                            </div>
                       </div>';
            })
            ->rawColumns(['employee', 'action']) // Allow raw HTML in action column
            ->make(true);
    }

    public function getTeamMembers(){

        $currentRegion = $this->employeeServices->getCurrentUserRegionId();
        $employees = $this->employeeServices->getEmployeesByRegionQuery($currentRegion)
            ->whereNotIn('status', [0])
            ->limit(6)
            ->get();

        // If no upcoming birthdays, show empty response
        if ($employees->isEmpty()) {
            return DataTables::of(collect([]))
                ->addColumn('employee', fn () => '')
                ->with('emptyTable', 'No member found')
                ->make(true);
        }

        return DataTables::of($employees)
            ->addColumn('employee', function ($row) {

                $profileImage = $row->fields->firstWhere('meta_key', 'profile_image')?->meta_value;

                if( !empty($profileImage)):
                    $image = Storage::url($profileImage);
                    $img =  '<a href="#" class="avatar avatar-md">
                                    <img src="' . $image . '" class="img-fluid rounded-circle" alt="' . $row->full_name . '">
                                </a>';
                else:
                    $img = '<div class="d-flex align-items-center justify-content-center avatar avatar-md rounded-circle border border-dashed me-2 flex-shrink-0 text-dark frames">
                                    <i class="fa fa-image text-gray-3 fs-16"></i>
                                </div>';
                endif;
                return '<div  class="d-flex align-items-center">' . $img . '
                            <div class="ms-2">
                                <p class="text-dark mb-0"><a href="#">' . $row->full_name . '</a></p>
                                <span class="fs-12">' . $row->position?->name . '</span>
                            </div>

                       </div>';
            })
            ->rawColumns(['employee', 'action']) // Allow raw HTML in action column
            ->make(true);
    }

    public function leaveBalance($currentEmployee, $currentRegion){
        // Check eligibility
        $leaveTypes = LeaveTypes::with(['conditions.regions']) // eager load nested relations
            ->where('status', 1)
            ->where(function ($query) use ($currentRegion) {
                $query
                    ->whereHas('conditions.regions', function ($q) use ($currentRegion) {
                        $q->where('regions.id', $currentRegion);
                    })
                    ->orWhereDoesntHave('conditions.regions');
            })
            ->where(function ($query) {
                $query->whereRaw('LOWER(name) LIKE ?', ['%annual%'])
                    ->orWhereRaw("LOWER(name) LIKE ?", ['%sick%']);
            })
            ->orderBy('name')
            ->get();

        $annualBalance = collect();
        $sickBalance = collect();


        foreach ($leaveTypes as $leaveType) {
            if ($leaveType) {
                if ($leaveType->short_name === 'AL' || strpos(strtolower($leaveType->name), 'annual') !== false)
                    $annualBalance->push($this->employeeServices->annualLeaveBalance($currentEmployee, $leaveType));
                else
                    $sickBalance->push($this->employeeServices->sickLeaveBalance($currentEmployee, $leaveType));
            }
        }

        return ['annual' => $annualBalance, 'sick' => $sickBalance];
    }

    public function lastLeaveStatus($currentEmployee){
        $leave =  Leave::where('employee_id', $currentEmployee->id)->whereNot('status', 'canceled')->orderByDesc('submit_date')->first();
        if($leave){
            return $leave->status;
        }

        return '';
    }

    public function getLeaves(Request $request)
    {

        $user = auth()->user();
        $currentEmployee = $user->employee;
        if ($user && $user->roles->contains('color', 'admin')) {
            $type = $request->cookie('dashboardType', 'manager');
        }else {
            $type = 'employee';
        }

        // Assuming user has a 'department_id'
        $departmentId = $currentEmployee->meta_fields['department_id'];
        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);
        if($isAdmin){
            $employees = Employee::whereNotIn('status', [0])->orderBy('employment_id')->pluck('id')->toArray();
        }else{
            // Get all employees in the department
            $employeesQuery = $this->employeeServices->getEmployeesByDepartmentQuery($departmentId)
                ->whereNotIn('status', [0]);
            $employees = $employeesQuery->orderBy('employment_id')->pluck('id')->toArray();
        }


        // Get approved leaves for those employees
        $leaves = Leave::whereIn('employee_id', $employees)
            ->where('status', 'approved') // adjust if status is integer or constant
            ->get();

        // Format data for FullCalendar
        $events = $leaves->map(function ($leave) use($type) {
            return [
                'title' => $leave->employee->full_name,
                'start' => $leave->start_date,
                'end' => $leave->end_date,
                'color' => 'transparent' // optional styling
            ];
        });

        return response()->json($events);
    }

    public function getSurveys(Request $request){
        $assignments = auth()->user()
            ->surveyAssignments()
            ->where('is_active', true)
            ->whereNull('submitted_at')
            ->where('due_date', '>=', now())
            ->with('survey')
            ->get();

        return $assignments;

    }
}
