<?php

namespace App\Http\Controllers;

use App\Http\Services\DocumentServices;
use App\Http\Services\EmployeeServices;
use App\Http\Services\PublicFunctions;
use App\Models\Activity;
use App\Models\ActivityRatings;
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
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class EmployeePerformanceController extends Controller
{
    const PERMISSION_NAME = 'performance-activity';
    const ROUTE_NAME = 'performance.activity';
    const SUBMIT_PERMISSION = self::PERMISSION_NAME . '-submit';
    const EDIT_PERMISSION = self::PERMISSION_NAME . '-edit';
    const LIST_PERMISSION = self::PERMISSION_NAME . '-list';
    const OWN_LIST_PERMISSION = self::PERMISSION_NAME . '-own-list';
    const DELETE_PERMISSION = self::PERMISSION_NAME . '-delete';
    const RATING_PERMISSION = self::PERMISSION_NAME . '-rating';
    const REMINDER_PERMISSION = self::PERMISSION_NAME . '-remind';

    protected array $statuses = ['upcoming', 'ongoing', 'completed', 'missed'];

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
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(EmployeeServices $employeeServices, PublicFunctions $publicFunctions)
    {
        $this->middleware('auth');

        $this->middleware('permission:' .
            self::LIST_PERMISSION . '|' .
            self::OWN_LIST_PERMISSION . '|' .
            self::SUBMIT_PERMISSION . '|' .
            self::EDIT_PERMISSION . '|' .
            self::DELETE_PERMISSION, ['only' => ['index', 'show']]);

        $this->middleware('permission:' . self::SUBMIT_PERMISSION, ['only' => ['create', 'store']]);
        $this->middleware('permission:' . self::EDIT_PERMISSION . '|' . self::SUBMIT_PERMISSION, ['only' => ['edit', 'update']]);
        $this->middleware('permission:' . self::LIST_PERMISSION, ['only' => ['viewActivityDetails']]);

        $this->employeeServices = $employeeServices;
        $this->publicFunctions = $publicFunctions;
        $this->routeName = self::ROUTE_NAME;
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $roleClass = '';
        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);
        $statuses = $this->statuses;
        $regions = Region::all();
        $dashboardType = $request->cookie('dashboardType');

        if($dashboardType === 'manager') {
            $pageTitle = 'Performance';
            $pageDescription = 'View weekly activity reports analytics. Evaluate & rate performances.';
            $pageView = 'pages.performance.manager.index';
        }else{
            $pageTitle = 'Performance';
            $pageDescription = 'Submit weekly activity reports and access your performance reviews. View manager ratings, past reports, and both mid-year and annual evaluations.';
            $pageView = 'pages.performance.employee.index';
        }

        return view($pageView,
            compact(
                'pageTitle',
                'pageDescription',
                'isAdmin',
                'statuses',
                'regions'
            )
        );
    }

    public function getActivities(Request $request)
    {
        Log::info('Reached controller');
        try {
            $user = auth()->user();
            $assignments = ActivityUserAssignment::with(['activity', 'rating'])
                ->where('user_id', $user->id)
                ->get();

            return DataTables::of($assignments)
                ->addColumn('title', fn ($row) => $row->activity->title ?? 'N/A')

                ->addColumn('rating', fn ($row) => $row->rating?->rating ? round($row->rating?->rating, 1) . '/10' : '-')

                ->addColumn('status', function ($row) {
                    $now = now();
                    $activity = $row->activity;

                    if (!$activity || !$activity->start_date || !$activity->end_date) {
                        return '<span class="border border-danger fs-10 text-danger rounded px-2 py-1 text-uppercase">Invalid</span>';
                    }

                    $start = Carbon::parse($activity->start_date);
                    $end = Carbon::parse($activity->end_date);

                    if ($row->submitted_at) {
                        return $row->rating
                            ? '<span class="border border-success fs-10 text-success rounded px-2 py-1 text-uppercase">Completed</span>'
                            : '<span class="border border-warning fs-10 text-warning rounded px-2 py-1 text-uppercase">Pending Rating</span>';
                    }

                    if ($now->between($start, $end)) {
                        return '<span class="border border-warning fs-10 text-warning rounded px-2 py-1 text-uppercase">Ongoing</span>';
                    }

                    return $now->lt($start)
                        ? '<span class="border border-secondary fs-10 text-secondary rounded px-2 py-1 text-uppercase">Upcoming</span>'
                        : '<span class="border border-danger fs-10 text-danger rounded px-2 py-1 text-uppercase">Missed</span>';
                })

                ->addColumn('action', function ($row) use ($user) {
                    $actions = '';
                    $activity = $row->activity;

                    if (!$activity) {
                        return $actions;
                    }

                    $now = now();
                    $start = Carbon::parse($activity->start_date);
                    $allowEdit = $now->gte($start) && (!$row->submitted_at || !$row->rating);

                    if (($user->can(self::EDIT_PERMISSION) || $user->can(self::SUBMIT_PERMISSION)) && $allowEdit) {
                        $actions .= '<a href="' . route("{$this->routeName}.edit", $activity->uuid) . '" class="btn btn-primary-soft btn-sm me-1">
                        <i class="fa fa-edit" data-bs-toggle="tooltip" title="Edit Activity"></i>
                    </a>';
                    }

                    if ($row->submitted_at) {
                        $actions .= '<a href="' . route("{$this->routeName}.view.report", $activity->uuid) . '" class="btn btn-primary-soft btn-sm me-1">
                        <i class="fa fa-eye" data-bs-toggle="tooltip" title="View Activity Report"></i>
                    </a>';
                    }

                    return $actions;
                })

                ->rawColumns(['status', 'action'])
                ->make(true);

        } catch (\Throwable $e) {
            \Log::error('getActivities error: ' . $e->getMessage(), [
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            return response()->json([
                'error' => 'An error occurred while loading activities.'
            ], 500);
        }
    }

    public function getActivityAssignments(Request $request)
    {
        Log::info('Reached controller');
        try {
            $user = auth()->user();

            $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);

            $regionId = $request->filled('region') || $isAdmin
                ? $request->input('region')
                : $this->employeeServices->getCurrentUserRegionId();


            $query = ActivityUserAssignment::with(['activity', 'user.employee', 'rating']);


            if( $request->filled('activity_id')) {
                $query->where('activity_id', $request->input('activity_id'));
            }


            $regionUserIds = [];
            if (!empty($regionId)) {
                $employeeIds = $this->employeeServices
                    ->getEmployeesByRegionQuery($regionId)
                    ->whereNotIn('status', [0])
                    ->pluck('id');

                $regionUserIds = User::whereIn('employee_id', $employeeIds)->pluck('id');
            }

            if (!empty($regionUserIds)) {
                $query->whereIn('user_id', $regionUserIds);
            }

            $assignments = $query->get();

            return DataTables::of($assignments)
                ->addColumn('employee', fn ($row) => $row->user->name ?? 'N/A')
                ->addColumn('department', fn ($row) => $row->user?->employee->department->name ?? 'N/A')
                ->addColumn('region', fn ($row) => $row->user?->employee->region->name ?? 'N/A')
                ->addColumn('submitted_at', fn ($row) => !empty($row->submitted_at)? date('m/d/Y', strtotime($row->submitted_at)) :'-')
                ->addColumn('rating', fn ($row) => $row->rating?->rating ? round($row->rating?->rating, 1) . '/10' : '-')

                ->addColumn('status', function ($row) {
                    $now = now();
                    $activity = $row->activity;

                    if (!$activity || !$activity->start_date || !$activity->end_date) {
                        return '<span class="border border-danger fs-10 text-danger rounded px-2 py-1 text-uppercase">Invalid</span>';
                    }

                    $start = Carbon::parse($activity->start_date);
                    $end = Carbon::parse($activity->end_date);

                    if ($row->submitted_at) {
                        return $row->rating
                            ? '<span class="border border-success fs-10 text-success rounded px-2 py-1 text-uppercase">Completed</span>'
                            : '<span class="border border-warning fs-10 text-warning rounded px-2 py-1 text-uppercase">Pending Rating</span>';
                    }

                    if ($now->between($start, $end)) {
                        return '<span class="border border-warning fs-10 text-warning rounded px-2 py-1 text-uppercase">Ongoing</span>';
                    }

                    return $now->lt($start)
                        ? '<span class="border border-secondary fs-10 text-secondary rounded px-2 py-1 text-uppercase">Upcoming</span>'
                        : '<span class="border border-danger fs-10 text-danger rounded px-2 py-1 text-uppercase">Missed</span>';
                })

                ->addColumn('action', function ($row) use ($user) {
                    $actions = '';
                    $activity = $row->activity;

                    if (!$activity) {
                        return $actions;
                    }

                    $now = now();
                    $start = Carbon::parse($activity->start_date);
                    $allowEdit = $now->gte($start) && (!$row->submitted_at || !$row->rating);

                    if ($user->can(self::REMINDER_PERMISSION) && empty($row->submitted_at)) {
                        $actions .= '<button
                                data-route="' . route("{$this->routeName}.send.reminder", ['activity_id' => $activity->uuid, 'employee_id' => $row->user_id]) . '"
                                data-csrf="' . csrf_token() . '"
                                class="btn btn-primary-soft btn-sm me-1 reminder-confirm"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Remind Employee"
                            >
                                <i class="fa fa-paper-plane"></i>
                        </button>';
                    }

                    if ($user->can(self::REMINDER_PERMISSION) && !empty($row->submitted_at)) {
                        $actions .= '<a
                                href="' . route("{$this->routeName}.view.report", $activity->uuid) . '"
                                data-bs-toggle="modal" data-bs-target="#addEditRatingModal"
                                data-bs-row-id="' . $row->uuid . '"
                                data-bs-rating="' . e($row->rating?->rating) . '"
                                data-bs-comments="' . e($row->rating?->comments) . '"
                                class="btn btn-primary-soft btn-sm me-1"

                            >
                                <i class="fa fa-star"  data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Remind Employee"></i>
                        </a>';
                    }

                    if ($row->submitted_at) {
                        $actions .= '<a href="' . route("{$this->routeName}.view.report", $activity->uuid) . '" class="btn btn-primary-soft btn-sm me-1">
                        <i class="fa fa-eye" data-bs-toggle="tooltip" title="View Activity Report"></i>
                    </a>';
                    }

                    return $actions;
                })

                ->rawColumns(['status', 'action'])
                ->make(true);

        } catch (\Throwable $e) {
            \Log::error('getActivities error: ' . $e->getMessage(), [
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            return response()->json([
                'error' => 'An error occurred while loading activities.'
            ], 500);
        }
    }

    public function getManagerActivities(Request $request)
    {
        Log::info('Reached controller');
        try {
            $user = auth()->user();
            $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);
            $regionId = $request->filled('region') || $isAdmin
                ? $request->input('region')
                : $this->employeeServices->getCurrentUserRegionId();


            // Eager load assignments only if needed
            $query = Activity::with(['assignments']);

            // Determine user IDs in current region if not admin
            $regionUserIds = [];
            if (!empty($regionId)) {
                $employeeIds = $this->employeeServices
                    ->getEmployeesByRegionQuery($regionId)
                    ->whereNotIn('status', [0])
                    ->pluck('id');

                $regionUserIds = User::whereIn('employee_id', $employeeIds)->pluck('id');
            }

            // 🔹 Filter by Date Range
            if ($request->filled('date_range')) {
                [$start, $end] = explode(' - ', $request->date_range);

                $start = Carbon::parse($start)->startOfDay();
                $end = Carbon::parse($end)->endOfDay();

                $query->where(function ($q) use ($start, $end) {
                    $q->whereBetween('start_date', [$start, $end])
                        ->orWhereBetween('end_date', [$start, $end])
                        ->orWhere(function ($q2) use ($start, $end) {
                            $q2->where('start_date', '<=', $start)
                                ->where('end_date', '>=', $end);
                        });
                });
            }


            $activities = $query->get();

            return DataTables::of($activities)
                ->addColumn('title', fn($row) => $row->title ?? 'N/A')

                ->addColumn('submissions', function ($row) use ($isAdmin, $regionUserIds) {
                    $assignments = $row->assignments;

                    if (!empty($regionUserIds)) {
                        $assignments = $assignments->whereIn('user_id', $regionUserIds);
                    }

                    $total = $assignments->count();
                    $completed = $assignments->whereNotNull('submitted_at')->count();

                    return "{$completed}/{$total}";
                })

                ->addColumn('status', function ($row) {
                    $now = now();
                    $start = Carbon::parse($row->start_date);
                    $end = Carbon::parse($row->end_date);

                    return match (true) {
                        $now->lt($start) => '<span class="badge bg-secondary">Upcoming</span>',
                        $now->between($start, $end) => '<span class="badge bg-warning">Ongoing</span>',
                        $now->gt($end) => '<span class="badge bg-success">Completed</span>',
                        default => '',
                    };
                })

                ->addColumn('action', function ($row) {
                    $actions = '';
                    $now = now();
                    $start = Carbon::parse($row->start_date);
                    $end = Carbon::parse($row->end_date);
                    if(!$now->lt($start)) {
                        $actions .= '<a href="' . route("{$this->routeName}.details", $row->uuid) . '"
                            class="btn btn-primary-soft btn-sm me-1"
                            data-bs-toggle="tooltip" title="View details">
                            <i class="fa fa-user"></i>
                        </a>';
                    }

                    return $actions;
                })

                ->rawColumns(['status', 'action'])
                ->make(true);

        } catch (\Throwable $e) {
            \Log::error('getManagerActivities error', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            return response()->json([
                'error' => 'An error occurred while loading activities.'
            ], 500);
        }
    }


    public function viewReport($uuid, Request $request)
    {

        $assignment = ActivityUserAssignment::with('activity', 'rating', 'sections')
            ->whereHas('activity', function ($q) use ($uuid) {
                $q->where('uuid', $uuid);
            })
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $dashboardType = $request->cookie('dashboardType','manager');

        $redirectToPage = route('performances.home');
        if($dashboardType === 'manager') {
            $redirectToPage = route('performance.activity.details', [$uuid]);
        }


        return view('pages.performance.employee.report',
            compact(
                'assignment',
                'redirectToPage'
            )
        );
    }



    public function viewActivityDetails($activity_id, Request $request){

        $redirectToPage = 'performances.home';

        $activity = Activity::where('uuid', $activity_id)->firstOrFail();

        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);
        $statuses = $this->statuses;
        $regions = Region::all();
        return view('pages.performance.manager.activity.assignments',
            compact(
                'activity',
                'redirectToPage',
                'isAdmin',
                'statuses',
                'regions'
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

        $redirectToPage = 'performances.home';
        return view('pages.performance.employee.form',
            compact(
                'assignment', 'redirectToPage'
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

        if($assignment && empty($assignment->rating)){
            $assignment->submitted_at = now();
            $assignment->save();
            $this->createManagerDashboardTodoWhenReportSubmit($user);
        }

        return redirect()->route("performances.home")
            ->with('success','Report submitted successfully');
    }

    protected function createManagerDashboardTodoWhenReportSubmit($user): void
    {
        $currentRegionId = $this->employeeServices->getCurrentUserRegionId();
        $regionEmployees = $this->employeeServices->getEmployeesByRegion($currentRegionId);
        foreach ($regionEmployees as $approver){
            if(!$approver->status) continue;
            $manager = $approver->user;
            if($manager && ($manager->can(self::RATING_PERMISSION)))  {
                $this->employeeServices->createTodo([
                    'question' => 'Rate weekly activity report for <span class="text-primary">'. $user->name .'</span>',
                    'user' => $manager,
                    'display' => 'dashboard',
                ]);
            }
        }
    }

    public function rateReport($assignment_id, Request $request)
    {
        $manager = auth()->user();

        // Check permission and validate UUID match
        if (!$manager->can(self::RATING_PERMISSION) || $request->input('assignment_id') !== $assignment_id) {
            return redirect()->back()->with('error', 'You don’t have sufficient permission.');
        }

        $request->validate([
            'assignment_id' => 'required|uuid',
            'rating' => 'required|numeric|min:1|max:10', // it can be float value like 7.4
            'comments' => 'nullable|string',
        ]);

        $assignment = ActivityUserAssignment::with('activity', 'user', 'rating')->where('uuid', $request->input('assignment_id'))->firstOrFail();

        // Create or update the rating
        $rating = ActivityRatings::updateOrCreate(
            [
                'assignment_id' => $assignment->id,
                'manager_id' => $manager->id,
            ],
            [
                'rating' => $request->input('rating'),
                'comments' => $request->input('comments'),
                'rated_at' => now(),
            ]
        );

        if($assignment->user->can('performance-activity-notification-after-rating')){

            // You can replace this with your custom mailable class if needed
            $html = "<h2 class=\"card-title\">Dear {$assignment->user->name},</h2>";
            $html .= "<h4 class=\"card-text card-subtitle mb-2 text-muted\">Your weekly report {$assignment->activity->title} has got score {$rating->rating}/10</h4>";
            if(!empty($rating->comments)) {
                $html .= "<p class=\"card-text\">Comments from Manager:</p>";
                $html .= "<p class=\"card-text\">{$rating->comments}</p>";
            }

            $this->publicFunctions->createNotification([
                'title' => "Weekly report {$assignment->activity->title} rating submitted by manager",
                'type' => 'alert',
                'content' => $html,
                'timestamp' => now(),
                'user' => $assignment->user->name,
                'user_email' => $assignment->user->email,
                'actions' => []
            ]);

            $this->publicFunctions->sendNotification(
                $assignment->user->email,
                "You got weekly report {$assignment->activity->title} rating",
                ['content' => $html]
            );
        }

        if ($request->ajax()) {
            return response()->json(['success'=> true, 'message' => 'Rating submitted successfully.']);
        }

        $dashboardType = $request->cookie('dashboardType','manager');

        $redirectToPage = route('performances.home');
        if($dashboardType === 'manager') {
            $redirectToPage = route('performance.activity.details', [$assignment->activity->uuid]);
        }

        return redirect($redirectToPage)->withInput()->with('success', 'Rating submitted successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param string $uuid
     * @param $employee_id
     * @param Request $request
     * @return JsonResponse|RedirectResponse
     */
    public function reminder($uuid, $employee_id, Request $request)
    {
        $row = Activity::where('uuid', $uuid)->first();


        if($row){
            $receiver = User::findOrFail($employee_id);

            // Send Notification
            /**
             * send notification to Employee
             */

            if (!empty($receiver) && !empty($receiver->employee_id)) {
                $notificationData = [];
                $notificationData[] = "<h2 class=\"card-title\">Dear {$receiver->name},</h2>";
                $notificationData[] = "<h4 class=\"card-text card-subtitle mb-2 text-muted\">Weekly Activity Report .</h4>";
                $notificationData[] = "<p class=\"card-text mb-2 text-muted\">Please submit your weekly tasks activity for ({$row->title}) .</p>";

                $this->publicFunctions->createNotification([
                    'title' => "Please submit your weekly tasks activity.",
                    'type' => 'alert',
                    'content' => implode('', $notificationData),
                    'timestamp' => now(),
                    'user' => $receiver->name,
                    'user_email' => $receiver->email,
                    'actions' => []
                ]);

                $this->employeeServices->createTodo([
                    'question' => 'Submit your weekly report',
                    'user' => $receiver,
                    'display' => 'dashboard',
                ]);

                $notificationData = ['content' => implode('', $notificationData)];

                $this->publicFunctions->sendNotification($receiver->email, "Please submit your weekly tasks activity.", $notificationData);
            }
        }


        if ($row && $request->ajax()) {
            return response()->json(['success' => 'Reminder sent successfully']);
        }
        return redirect()->back()
            ->with('success','Reminder sent successfully');
    }
}
