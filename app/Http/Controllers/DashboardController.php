<?php

namespace App\Http\Controllers;

use App\Http\Services\EmployeeServices;
use App\Models\Checklists;
use App\Models\ChecklistSections;
use App\Models\CompanyValues;
use App\Models\Documents;
use App\Models\Employee;
use App\Models\Holiday;
use App\Models\Region;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class DashboardController extends Controller
{
    protected EmployeeServices $employeeServices;
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(EmployeeServices $employeeServices)
    {
        $this->middleware('auth');
        $this->employeeServices = $employeeServices;
    }

    /**
     * Show the application dashboard.
     *
     * @param Request $request
     * @return Renderable
     */
    public function index( Request $request)
    {

        $user = auth()->user();
        $roleClass = '';

        if ($user && $user->roles->contains('color', 'admin')) {
            $dashboard = $this->dashboardElements($request);
        }else {
            $dashboard = $this->dashboardElements($request, 'employee');
        }
        return view('dashboard',
            $dashboard
        );
    }

    public function dashboardElements(Request $request, $type = 'manager'){
        $user = auth()->user();
        $currentEmployee = $user->employee ?? null;
        $checklist = Checklists::with(['sections','sections.todos'])->where('user_id', $user->id )->where('title', $user->name . '--' . 'dashboard--checklist')->where('is_employee',  1)->first();

        if(empty($checklist)){
            $checklist = $this->createChecklist();
        }

        $regions = Region::all();
        $currentRegion = $this->employeeServices->getCurrentUserRegionId();

        $companyValues = CompanyValues::with(['attachments' => function ($q) {
            $q->orderByDesc('created_at');
        }])->get();



        $handBook = Documents::where('type', 'company-document')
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

        return compact(
            'currentEmployee',
            'checklist',
            'regions',
            'currentRegion',
            'companyValues',
            'handBook',
            'type'

        );
    }

    private function createChecklist(){
        $user = auth()->user();
        $checklist = Checklists::create([
            'title' => $user->name . '--' . 'dashboard--checklist',
            'user_id' => $user->id,
            'is_employee' => 1,
            'uuid' => Str::uuid(),
        ]);

        $section = $checklist->sections()
            ->where('user_id', $user->id)
            ->where('is_employee', 1)
            ->first();

        if (! $section) {
            $checklist->sections()->create([
                'name' => 'To-do list',
                'user_id' => $user->id,
                'is_employee' => 1,
                'uuid' => Str::uuid(),
            ]);
        }

        return $checklist;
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
                                <button type="button" class="btn btn-primary rounded-circle btn-sm ms-auto"><i class="fa fa-comment-alt"></i> </button>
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
}
