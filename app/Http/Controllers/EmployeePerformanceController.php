<?php

namespace App\Http\Controllers;

use App\Http\Services\DocumentServices;
use App\Http\Services\EmployeeServices;
use App\Models\Activity;
use App\Models\ActivitySection;
use App\Models\ActivityUserAssignment;
use App\Models\Attachments;
use App\Models\Bank;
use App\Models\Checklists;
use App\Models\Documents;
use App\Models\Employee;
use App\Models\EmployeeMeta;
use App\Models\Region;
use App\Models\SignedDocuments;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class EmployeePerformanceController extends Controller
{
    const PERMISSION_NAME = 'performance-activity';
    const ROUTE_NAME = 'performance.activity';
    const SUBMIT_PERMISSION = self::PERMISSION_NAME . '-submit';
    const EDIT_PERMISSION = self::PERMISSION_NAME . '-edit';
    const LIST_PERMISSION = self::PERMISSION_NAME . '-own-list';
    const DELETE_PERMISSION = self::PERMISSION_NAME . '-delete';
    const RATING_PERMISSION = self::PERMISSION_NAME . '-rating';

    /**
     * @var
     */
    protected string $viewName;

    /**
     * @var
     */
    protected string $routeName;

    protected EmployeeServices $employeeServices;
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(EmployeeServices $employeeServices)
    {
        $this->middleware('auth');

        $this->middleware('permission:' .
            self::LIST_PERMISSION . '|' .
            self::SUBMIT_PERMISSION . '|' .
            self::EDIT_PERMISSION . '|' .
            self::DELETE_PERMISSION, ['only' => ['index', 'show']]);

        $this->middleware('permission:' . self::SUBMIT_PERMISSION, ['only' => ['create', 'store']]);
        $this->middleware('permission:' . self::EDIT_PERMISSION . '|' . self::SUBMIT_PERMISSION, ['only' => ['edit', 'update']]);

        $this->employeeServices = $employeeServices;
        $this->routeName = self::ROUTE_NAME;
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {

        $user = auth()->user();
        $employeeId = $user->employee_id ?? null;
        $pageTitle = 'Performance';
        $pageDescription = 'View your performance reviews form previous years and stay aligned with your growth goals.';
        return view('pages.performance.employee.activities',
            compact(
                'pageTitle',
                'pageDescription',
            )
        );
    }

    public function getActivities(Request $request){
        $user = auth()->user();

        $assignments = ActivityUserAssignment::with(['activity', 'ratings'])
            ->where('user_id', $user->id)
            ->get();

        return DataTables::of($assignments)
            ->addColumn('title', fn ($row) => $row->activity->title ?? 'N/A')
            ->addColumn('rating', function ($row){
                return $row->ratings?->first()->rating ?? '';
            })
            ->addColumn('status', function ($row) {
                $now = now();
                $start = Carbon::parse($row->activity->start_date);
                $end = Carbon::parse($row->activity->end_date);

                if ($row->submitted_at) {
                    if($row->ratings) {
                        return '<span class="border border-success fs-10 text-success  rounded px-2 py-1 text-uppercase">Completed</span>';
                    }else{
                        return '<span class="border border-warning fs-10 text-warning rounded px-2 py-1 text-uppercase">Pending Rating</span>';
                    }
                } elseif ($now->between($start, $end)) {
                    return '<span class="border border-warning fs-10 text-warning rounded px-2 py-1 text-uppercase">Ongoing</span>';
                } elseif ($now->lt($start)) {
                    return '<span class="border border-secondary fs-10 text-secondary rounded px-2 py-1 text-uppercase">Upcoming</span>';
                } else {
                    return '<span class="border border-danger fs-10 text-danger rounded px-2 py-1 text-uppercase">Missed</span>';
                }
            })
            ->addColumn('action', function ($row) use($user) {
                $actions = '';
                $now = now();
                $start = Carbon::parse($row->activity->start_date);
                $end = Carbon::parse($row->activity->end_date);
                $allowOrEdit = true;
                if ($now->lt($start)) {
                    $allowOrEdit = false;
                }else if ($row->submitted_at) {
                    if($row->ratings) {
                        $allowOrEdit = false;
                    }
                }

                if (
                    ($user->can(self::EDIT_PERMISSION) || $user->can(self::SUBMIT_PERMISSION)) &&
                    $allowOrEdit
                ) {
                    $actions .= '<a href="' . route("{$this->routeName}.edit", $row->activity->uuid) . '"
                        class="btn btn-primary-soft btn-sm me-1"
                        >
                            <i class="fa fa-edit"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Edit Activity">

                            </i>
                        </a>';
                }

                if (
                    !empty($row->submitted_at)
                ) {
                    $actions .= '<a href="' . route("{$this->routeName}.view.report", $row->activity->uuid) . '"
                        class="btn btn-primary-soft btn-sm me-1"
                        >
                            <i class="fa fa-eye"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="View Activity Report">

                            </i>
                        </a>';
                }


                return $actions;
            })
            ->rawColumns(['status', 'action'])
            ->make(true);
    }

    public function viewReport($uuid, Request $request)
    {

        $assignment = ActivityUserAssignment::with('activity', 'sections')
            ->whereHas('activity', function ($q) use ($uuid) {
                $q->where('uuid', $uuid);
            })
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('pages.performance.employee.report',
            compact(
                'assignment',
            )
        );
    }

    public function edit($uuid, Request $request)
    {

        $assignment = ActivityUserAssignment::with('activity', 'sections')
            ->whereHas('activity', function ($q) use ($uuid) {
                $q->where('uuid', $uuid);
            })
            ->where('user_id', auth()->id())
            ->firstOrFail();

        return view('pages.performance.employee.form',
            compact(
                'assignment',
            )
        );
    }

    public function saveSectionData(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'tasks' => 'required|array|min:1',
            'tasks.*.title' => 'required|string|max:255',
            'tasks.*.menu_order' => 'nullable|integer',
            'assignment_id' => 'required|exists:activity_user_assignments,id',
        ]);

        $user = auth()->user();

        DB::transaction(function () use ($validated, $user) {
            $section = ActivitySection::whereRaw('LOWER(title) = ?', [strtolower($validated['title'])])
                ->where('user_id', $user->id)
                ->where('assignment_id', $validated['assignment_id'])
                ->first();

            if (! $section) {
                $section = ActivitySection::create([
                    'title' => $validated['title'],
                    'user_id' => $user->id,
                    'assignment_id' => $validated['assignment_id']
                ]);
            }

            $this->syncSectionTasks($section, $validated['tasks'], $user);
        });

        return redirect()->back()->with('success', 'Section saved successfully');
    }

    public function updateSectionData($uuid, Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'tasks' => 'required|array|min:1',
            'tasks.*.title' => 'required|string|max:255',
            'tasks.*.menu_order' => 'nullable|integer',
        ]);

        $user = auth()->user();

        DB::transaction(function () use ($validated, $user, $uuid) {
            $section = ActivitySection::where('uuid', $uuid)->firstOrFail();

            if ($section->title !== $validated['title']) {
                $section->title = $validated['title'];
                $section->save();
            }

            $this->syncSectionTasks($section, $validated['tasks'], $user);
        });

        return response()->json([
            'success' => true,
            'message' => "Task updated successfully",
        ]);
    }


    private function syncSectionTasks(ActivitySection $section, array $tasks, User $user): void
    {
        $existingTasks = $section->tasks()->where('user_id', $user->id)
            ->get()
            ->keyBy(fn($task) => strtolower($task->title));

        $currentSubmittedTitles = [];

        foreach ($tasks as $order => $task) {
            $taskKey = strtolower($task['title']);
            $menuOrder = $task['menu_order'] ?? $order;

            $currentSubmittedTitles[] = $taskKey;

            if ($existingTasks->has($taskKey)) {
                $existingTasks[$taskKey]->update([
                    'menu_order' => $menuOrder,
                ]);
            } else {
                $section->tasks()->create([
                    'title' => $task['title'],
                    'menu_order' => $menuOrder,
                    'user_id' => $user->id,
                ]);
            }
        }

        $section->tasks()
            ->where('user_id', $user->id)
            ->whereNotIn(DB::raw('LOWER(title)'), $currentSubmittedTitles)
            ->delete();
    }


    public function destroySection($uuid, Request $request)
    {

        $row = ActivitySection::where('uuid', $uuid)->where('user_id', auth()->id)->findOrFail();

        if ($row && $request->ajax()) {
            $row->delete();
            return response()->json(['success' => 'Record deleted successfully']);
        }


        if($row) $row->delete();
        return redirect()->route("{$this->routeName}.list")
            ->with('success','Record deleted successfully');
    }

    public function submitReport(Request $request){
        $user = auth()->user();

        $assignment = ActivityUserAssignment::where('user_id', $user->id)
            ->where('uuid', $request->input('assignment_id'))
            ->firstOrFail();

        if($assignment && empty($assignment->ratings)){
            $assignment->submitted_at = now();
            $assignment->save();
            $this->createManagerDashboardTodoWhenReportSubmit($user);
        }

        return redirect()->route("performances.home")
            ->with('success','Report submitted successfully');
    }

    protected function createManagerDashboardTodoWhenReportSubmit($user): void
    {
        $todos = new EmployeeServices();

        $currentRegionId = $this->employeeServices->getCurrentUserRegionId();
        $regionEmployees = $this->employeeServices->getEmployeesByRegion($currentRegionId);
        foreach ($regionEmployees as $approver){
            if(!$approver->status) continue;
            $manager = $approver->user;
            if($manager && ($manager->can(self::RATING_PERMISSION)))  {
                $todos->createTodo([
                    'question' => 'Rate weekly activity report for <span class="text-primary">'. $user->name .'</span>',
                    'user' => $manager,
                    'display' => 'dashboard',
                ]);
            }
        }
    }
}
