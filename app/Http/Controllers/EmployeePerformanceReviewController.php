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
use App\Models\PerformanceActions;
use App\Models\PerformanceGoal;
use App\Models\PerformanceReview;
use App\Models\Region;
use App\Models\ReviewFeedback;
use App\Models\ReviewTemplate;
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

class EmployeePerformanceReviewController extends Controller
{
    const PERMISSION_NAME = 'performance-review';
    const ROUTE_NAME = 'performance.review';
    const SUBMIT_PERMISSION = self::PERMISSION_NAME . '-submit';
    const CREATE_PERMISSION = self::PERMISSION_NAME . '-create';
    const EDIT_PERMISSION = self::PERMISSION_NAME . '-edit';
    const LIST_PERMISSION = self::PERMISSION_NAME . '-list';
    const OWN_LIST_PERMISSION = self::PERMISSION_NAME . '-own-list';
    const DELETE_PERMISSION = self::PERMISSION_NAME . '-delete';
    const CHANGE_PHASE_PERMISSION = self::PERMISSION_NAME . '-change-phase';

    const REMINDER_PERMISSION = self::PERMISSION_NAME . '-remind';

    const CREATE_GOALS_PERMISSION = self::CREATE_PERMISSION . '-goals';

    /**
     * @var
     */
    protected string $viewName;

    /**
     * @var
     */
    protected string $routeName;

    /**
     * @var PerformanceReview
     */
    protected PerformanceReview $_dbModel;

    protected EmployeeServices $employeeServices;

    protected PublicFunctions $publicFunctions;
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(PerformanceReview $review, EmployeeServices $employeeServices, PublicFunctions $publicFunctions)
    {
        $this->middleware('auth');

        $this->middleware('permission:' .
            self::LIST_PERMISSION . '|' .
            self::OWN_LIST_PERMISSION . '|' .
            self::CREATE_PERMISSION . '|' .
            self::EDIT_PERMISSION . '|' .
            self::DELETE_PERMISSION, ['only' => ['index', 'show']]);

        $this->middleware('permission:' . self::CREATE_PERMISSION, ['only' => ['create', 'store']]);
        $this->middleware('permission:' . self::EDIT_PERMISSION . '|' . self::CREATE_PERMISSION, ['only' => ['edit', 'update']]);


        $this->employeeServices = $employeeServices;
        $this->publicFunctions = $publicFunctions;
        $this->routeName = self::ROUTE_NAME;
        $this->_dbModel = $review;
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
        $statuses = [];
        $regions = Region::all();
        $dashboardType = $request->cookie('dashboardType');

        $pageTitle = 'Performance';
        $pageDescription = 'Review regional weekly activity reports, assess employee performance, and record evaluations consistently.';
        $pageView = 'pages.performance.manager.review.index';

        $currentRegion = $this->employeeServices->getCurrentUserRegionId();


        $employees = Employee::whereNotIn('status', [0])->orderBy('employment_id')->get();


        $types = $this->_dbModel->getTypes();


        $row = null;

        return view($pageView,
            compact(
                'pageTitle',
                'pageDescription',
                'currentRegion',
                'employees',
                'isAdmin',
                'statuses',
                'regions',
                'row',
                'types',
            )
        );
    }

    public function getMyReviews(Request $request)
    {
        Log::info('Reached controller');
        try {
            $user = auth()->user();

            // Eager load assignments only if needed
            $query = PerformanceReview::with(['goals'])->where('employee_id', $user->employee_id)->orderByDesc('start_date');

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


            $reviews = $query->get();

            return DataTables::of($reviews)
                ->addColumn('employee', function ($row) {
                    return $row->employee->full_name;
                })
                ->addColumn('review_process', function ($row) {
                    return date('M Y', strtotime($row->start_date)) . ' - ' . date('M Y', strtotime($row->end_date));
                })

                ->addColumn('phase', function ($row) {
                    return $row->getPhaseDisplayName();
                })

                ->addColumn('phase_due_date', function ($row) {
                    $dueDate = Carbon::parse($row->phase_due_date);
                    return $dueDate->toFormattedDateString();
                })

                ->addColumn('completion_date', function ($row) {
                    $dueDate = Carbon::parse($row->completion_date);
                    return !empty($row->completion_date) ? $dueDate->toFormattedDateString() : '-';
                })

                ->addColumn('status', function ($row) {
                    return '<span class="border border-' . $row->statusClass . ' fs-10 text-' . $row->statusClass . ' rounded px-2 py-1 text-uppercase">' . $row->status . '</span>';
                })
                ->addColumn('action', function ($row) use($user){
                    $actions = '';

                    $isSelfPhase = $row->phase === 'self';
                    $isPreparationPhase = $row->phase === 'preparation';
                    if ( !$isPreparationPhase ) {
                        $actions .= '<a href="#"
                                    class="btn btn-primary-soft btn-sm me-1"
                                   >
                                    <i class="fa fa-eye" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="View preparation document" data-bs-original-title="View preparation document"></i>
                                </a>';
                    }

                    if ( $isPreparationPhase ) {
                        $actions .= '<a href="' . route("{$this->routeName}.assessment.report", [$row->uuid]) . '"
                                    class="btn btn-primary-soft btn-sm me-1"
                                   >
                                    <i class="fa fa-eye" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="View Assessment" data-bs-original-title="View Assessment"></i>
                                </a>';
                    }

                    if ( !$isSelfPhase ) {
                        $actions .= '<a href="' . route("{$this->routeName}.assessment", [$row->uuid, 'self']) . '"
                                    class="btn btn-primary-soft btn-sm me-1"
                                   >
                                    <i class="fa fa-edit" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Start Assessment" data-bs-original-title="Start Assessment"></i>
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

    public function getFeedbacks(Request $request)
    {
        Log::info('Reached controller');
        try {
            $user = auth()->user();

            // Eager load assignments only if needed
            $query = ReviewFeedback::with(['review'])
                ->where('reviewer_id', $user->employee_id)
                ->where('status', 0)
                ->whereNotIn('source', ['self', 'manager']);
            $feedbacks = $query->get();

            return DataTables::of($feedbacks)
                ->addColumn('employee', function ($row) {
                    return $row->review->employee->full_name;
                })
                ->addColumn('review_process', function ($row) {
                    return date('M Y', strtotime($row->review->start_date)) . ' - ' . date('M Y', strtotime($row->review->end_date));
                })

                ->addColumn('phase', function ($row) {
                    return $row->review->getPhaseDisplayName();
                })

                ->addColumn('type', function ($row) {
                    return $row->getSourceDisplayName();
                })

                ->addColumn('phase_due_date', function ($row) {
                    $dueDate = Carbon::parse($row->review->phase_due_date);
                    return $dueDate->toFormattedDateString();
                })

                ->addColumn('action', function ($row) use($user){
                    $actions = '';
                    $isMultiSourcePhase = $row->review->phase === 'multi-source';

                    if ( !$isMultiSourcePhase ) {
                        $actions .= '<a href="' . route("{$this->routeName}.assessment", [$row->review->uuid, $row->source]) . '"
                                    class="btn btn-primary-soft btn-sm me-1"
                                   >
                                    <i class="fa fa-edit" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Start Assessment" data-bs-original-title="Start Assessment"></i>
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

    public function getManagerReviews(Request $request)
    {
        Log::info('Reached controller');
        try {
            $user = auth()->user();
            $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);
            $regionId = $request->filled('region') || $isAdmin
                ? $request->input('region')
                : $this->employeeServices->getCurrentUserRegionId();


            // Eager load assignments only if needed
            $query = $this->_dbModel::with(['employee', 'goals']);

            // Determine IDs in current region if not admin
            if (!empty($regionId)) {
                $employeeIds = $this->employeeServices
                    ->getEmployeesByRegionQuery($regionId)
                    ->whereNotIn('status', [0])
                    ->pluck('id')->toArray();

                $query->whereIn('employee_id', $employeeIds);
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


            $reviews = $query->get();

            return DataTables::of($reviews)
                ->addColumn('employee', function ($row) {
                    return $row->employee->full_name;
                })
                ->addColumn('review_process', function ($row) {
                    return date('M Y', strtotime($row->start_date)) . ' - ' . date('M Y', strtotime($row->end_date));
                })

                ->addColumn('phase', function ($row) use($user) {
                    if($user->can(self::CHANGE_PHASE_PERMISSION)) {
                        $select = '<select class="form-select changePhase" data-id="' . $row->uuid . '">';

                        foreach ($this->_dbModel->getPhases() as $key => $label) {
                            $selected = ($row->phase === $key) ? 'selected' : '';
                            $select .= '<option value="' . $key . '" ' . $selected . '>' . $label . '</option>';
                        }

                        $select .= '</select>';
                        return $select;
                    }
                    return $row->getPhaseDisplayName();
                })

                ->addColumn('phase_due_date', function ($row) {
                    $dueDate = Carbon::parse($row->phase_due_date);
                    return $dueDate->toFormattedDateString();
                })

                ->addColumn('status', function ($row) {
                    return '<span class="border border-' . $row->statusClass . ' fs-10 text-' . $row->statusClass . ' rounded px-2 py-1 text-uppercase">' . $row->status . '</span>';
                })
                ->addColumn('action', function ($row) use($user, $isAdmin){
                    $actions = '';
                    $feedbacks = $row->feedbacks;
                    $peer_ids = $feedbacks->where('source', 'peer')->pluck('reviewer_id')->toArray();
                    $direct_ids = $feedbacks->where('source', 'direct-report')->pluck('reviewer_id')->toArray();
                    $manager_ids = $feedbacks->where('source', 'manager')->pluck('reviewer_id')->toArray();
                    $internal_ids = $feedbacks->where('source', 'internal-customer')->pluck('reviewer_id')->toArray();

                    $dataPeerIds = json_encode($peer_ids);
                    $dataDirectIds = json_encode($direct_ids);
                    $dataInternalIds = json_encode($internal_ids);
                    $dataManagerId = json_encode($manager_ids);

                    if ($isAdmin ||  $user->can(self::EDIT_PERMISSION)) {
                        $actions .= '<a href="' . route("{$this->routeName}.create", $row->uuid) . '"
                                    class="btn btn-primary-soft btn-sm me-1"
                                    data-bs-toggle="modal" data-bs-target="#addEditReviewFormModal"
                                    data-bs-row-id="' . e($row->uuid) . '"
                                    data-bs-employee="' . e($row->employee_id) . '"
                                    data-bs-peer_ids="' . e($dataPeerIds) . '"
                                    data-bs-direct_ids="' . e($dataDirectIds) . '"
                                    data-bs-internal_ids="' . e($dataInternalIds) . '"
                                    data-bs-manager="' . e($dataManagerId) . '"
                                    data-bs-from="' . e(date('Y-m-d', strtotime($row->start_date))) . '"
                                    data-bs-to="' . e(date('Y-m-d', strtotime($row->end_date))) . '"
                                    data-bs-type="' . e($row->type) . '">
                                    <i class="fa fa-edit" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Edit cycle" data-bs-original-title="Edit cycle"></i>
                                </a>';
                    }

                    if (($isAdmin || (in_array($user->employee_id, $manager_ids) && $user->can(self::CREATE_GOALS_PERMISSION)) ) && !$row->goals) {
                        $actions .= '<button
                                    class="btn btn-primary-soft btn-sm me-1"
                                    data-bs-toggle="modal" data-bs-target="#addEditGoalFormModal"
                                    data-bs-row-review_id="' . e($row->uuid) . '"
                                    >
                                    <i class="fa fa-circle-dot" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Set Goals" data-bs-original-title="Set Goals"></i>
                                </a>';
                    }

                    if (($isAdmin || in_array($user->employee_id, $manager_ids)) && in_array($row->phase, ['manager', 'review'])) {
                        $title =  $row->phase === 'manager' ? 'Start Assessment' : 'Final Review';
                        $actions .= '<a href="' . route("{$this->routeName}.assessment", [$row->uuid, 'manager']) . '"
                                    class="btn btn-primary-soft btn-sm me-1"
                                   >
                                    <i class="fa fa-pencil" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="'.$title.'" data-bs-original-title="'.$title.'"></i>
                                </a>';
                    }

                    if (($isAdmin || in_array($user->employee_id, $manager_ids)) && $row->phase === 'review') {
                        $actions .= '<button
                                    class="btn btn-primary-soft btn-sm me-1"
                                    data-bs-toggle="modal" data-bs-target="#addEditScheduleMeetingFormModal"
                                    data-bs-row-review_id="' . e($row->uuid) . '"
                                    >
                                    <i class="fa fa-calendar-days" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Schedule Meeting" data-bs-original-title="Schedule Meeting"></i>
                                </a>';
                    }

                    if ($isAdmin || $user->can(self::DELETE_PERMISSION)) {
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

                ->rawColumns(['status', 'action', 'phase'])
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



    public function viewAssessment($review_id, $assessmentType, Request $request){
        $review = $this->_dbModel::with(['employee', 'goals', 'nextGoals', 'feedbacks.strengths', 'feedbacks.ratings'])->where('uuid', $review_id)->firstOrFail();

        $user = auth()->user();
        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);
        $currentEmployeeId = $user->employee_id;

        $feedback = $review->feedbacks->where('source', $assessmentType)->where('reviewer_id', $currentEmployeeId)->first();


        // Check if the current user is authorized
        if (!$feedback) {
            abort(403, 'Unauthorized');
        }


        $employee = $review->employee;
        $employeePosition = $employee->position->name;
        $pageTitle = 'Assessment Review';
        $pageDescription = '';
        $redirectToPage = route('performances.home');
        $templatesQuery = ReviewTemplate::where('is_active', 1)->where('type', $assessmentType);
        $templates = $templatesQuery->orderBy('sort_order')->firstOrFail();
        $ratingCategories = ['Job-Specific Performance', 'Professional Behaviors', 'Company Values & Culture Alignment'];
        $questionOneTitle = '';
        $questionTwoTitle = '';
        $strength = $feedback->strengths()->first();
        $questionOneStrengths = $strength->question1 ?? ['','',''];
        $questionTwoStrengths = $strength->question2 ?? ['','',''];
        $availableTabs = [];
        $questionCategories = [];
        $feedbackSelf = null;
        $feedbackSelfRatings = null;
        $allEmployees = null;
        if($assessmentType === 'self') {
            $pageTitle = 'Self-Assessment Review';
            $pageDescription = 'Rate on scale 1-5 (1=Below Expectations, 2=Needs Improvement, 3=Meets Expectations,4=Exceeds Expectations, 5=Outstanding).';

            $questionOneTitle = 'What do you think your key strengths are in the current role?';
            $questionTwoTitle = 'In what areas do you think you can improve in your performance?';
            $redirectToPage = route('performances.home');

            if(str_contains(strtolower($employeePosition), 'manager')){
                $ratingCategories[] = 'Leadership Behaviors';
            }
            $availableTabs = ['ratings', 'goals', 'strengths'];
        }else if(in_array($assessmentType, ['peer', 'direct-report', 'internal-customer', 'manager'])) {
            $pageTitle = 'Multi-Source Feedback - Peer Review';
            $fromMonth = date('F', strtotime($review->start_date));
            $toDate = date('F Y', strtotime($review->end_date));
            $pageDescription = "You're providing feedback on <span class='text-primary'>{$employee->full_name}</span> performance from <span class='text-primary'>{$fromMonth}</span> through <span class='text-primary'>{$toDate}</span>, using a rating scale from 1 (Below Expectations), 2 (Needs Improvement), 3 (Meets Expectations), 4 (Exceeds Expectations), to 5 (Outstanding).";

            $redirectToPage = route('performances.home');
            if(str_contains(strtolower($employeePosition), 'manager')){
                $ratingCategories[] = 'Leadership Behaviors';
            }
            $availableTabs = ['ratings','questions'];

            if($assessmentType === 'peer') {
                $questionCategories = ['Peer Feedback Questions'];
            }else if($assessmentType === 'direct-report') {
                $questionCategories = ['Direct Report Feedback Questions'];
            }else if($assessmentType === 'internal-customer') {
                $pageTitle = 'Multi-Source Feedback - Internal Customer Feedback';
                $fromMonth = date('F', strtotime($review->start_date));
                $toDate = date('F Y', strtotime($review->end_date));
                $pageDescription = "You're providing feedback on <span class='text-primary'>{$employee->full_name}</span> performance from <span class='text-primary'>{$fromMonth}</span> through <span class='text-primary'>{$toDate}</span>.";

                $availableTabs = ['questions'];
                $questionCategories = ['Internal Customer Feedback Questions'];
            }else if($assessmentType === 'manager'){
                $pageTitle = 'Manager Assessment';
                $questionOneTitle = 'What are <span class="text-primary">'.$employee->full_name.'</span> key strengths in their current role?';
                $questionTwoTitle = 'In what areas could <span class="text-primary">'.$employee->full_name.'</span> improve their performance?';
                $availableTabs = ['pre-assessment', 'ratings', 'goals-review', 'strengths'];

                $feedbackSelf = $review->feedbacks->where('source', 'self')->where('reviewer_id', $employee->id)->first();
                $feedbackSelfRatings = $feedbackSelf->ratings()->orderBy('id')->get()->groupBy('category');

                if($review->phase === 'review'){
                    $pageTitle = 'Review and Discussion ';
                    $pageDescription = "You're providing feedback on <span class='text-primary'>{$employee->full_name}</span> performance from <span class='text-primary'>{$fromMonth}</span> through <span class='text-primary'>{$toDate}</span>.";
                    $availableTabs = ['meeting-notes','learning-development-needs', 'next-goals', 'overall-performance-rating', 'follow-up'];
                    $currentRegion = $this->employeeServices->getCurrentUserRegionId();
                    if($isAdmin){
                        $allEmployees = Employee::whereNotIn('status', [0])->orderBy('employment_id')->get();
                    }else{
                        $employeesQuery = $this->employeeServices->getEmployeesByRegionQuery($currentRegion)
                            ->whereNotIn('status', [0]);

                        $allEmployees = $employeesQuery->orderBy('employment_id')->get();
                    }

                }
            }
        }

        $ratings = $feedback->ratings()->get()->groupBy(function($item) {
            return $item->category . '.' . $item->subcategory;
        });

        $questions = $feedback->questions()->get()
            ->keyBy('question');

        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);

        return view('pages.performance.employee.assessment',
            compact(

                'pageTitle',
                'pageDescription',
                'review',
                'feedback',
                'availableTabs',
                'redirectToPage',
                'templates',
                'assessmentType',
                'ratingCategories',
                'questionCategories',
                'isAdmin',
                'questionOneTitle',
                'questionTwoTitle',
                'questionOneStrengths',
                'questionTwoStrengths',
                'ratings',
                'questions',
                'feedbackSelfRatings',
                'allEmployees'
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



    public function submitCycle(Request $request)
    {
        try {
            $validated = $request->validate([
                'employee_id' => 'required|uuid|exists:employees,id',
                'type' => 'required|in:probation,mid-year,annual,urgent',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
                'manager_id' => 'required|uuid|exists:employees,id',
                'peer_ids' => 'required|array|min:2',
                'peer_ids.*' => 'uuid|exists:employees,id',
                'direct_report_ids' => 'nullable|array',
                'direct_report_ids.*' => 'uuid|exists:employees,id',
                'internal_customer_ids' => 'required|array|min:1',
                'internal_customer_ids.*' => 'uuid|exists:employees,id',
                'row_id' => 'nullable|exists:performance_reviews,uuid', // For update case
            ]);

            // Extract row_id for update or null for new record
            $rowId = $validated['row_id'] ?? null;

            DB::transaction(function () use ($validated, $rowId) {
                // If row_id is present, update the existing performance review
                if ($rowId) {
                    // Find the existing review record
                    $review = PerformanceReview::where('uuid', $rowId)->firstOrFail();

                    // Update the review with new data
                    $review->update([
                        'employee_id' => $validated['employee_id'],
                        'type' => $validated['type'],
                        'start_date' => $validated['start_date'],
                        'end_date' => $validated['end_date'],
                    ]);
                } else {
                    // Create new performance review
                    $review = PerformanceReview::create([
                        'uuid' => Str::uuid(),
                        'employee_id' => $validated['employee_id'],
                        'type' => $validated['type'],
                        'start_date' => $validated['start_date'],
                        'end_date' => $validated['end_date'],
                        'phase' => 'preparation',
                        'phase_due_date' => Carbon::parse($validated['start_date'])->addWeeks(2),
                    ]);
                }

                // Handle ReviewFeedback creation/updating/removal
                // First, retrieve all existing feedback for this review
                $existingFeedback = ReviewFeedback::where('review_id', $review->id)->get();

                // Handle Self Feedback
                if(!empty($validated['employee_id'])) {
                    // First, check for any Self IDs that were removed
                    $existingSelfIds = $existingFeedback->where('source', 'self')->pluck('reviewer_id')->toArray();

                    // Remove feedback for Self that are no longer in the input
                    foreach ($existingSelfIds as $existingSelfId) {
                        if ($existingSelfId != $validated['employee_id']) {
                            $feedbackToRemove = $existingFeedback->firstWhere('reviewer_id', $existingSelfId);
                            if ($feedbackToRemove) {
                                $feedbackToRemove->delete();
                            }
                        }
                    }
                    $this->handleFeedback(
                        $validated, // Pass the validated data
                        $existingFeedback,
                        $validated['employee_id'],
                        'self',
                        'employee_id',
                        $review
                    );
                }

                // Handle Manager Feedback
                if(!empty($validated['manager_id'])) {
                    // First, check for any peer IDs that were removed
                    $existingManagerIds = $existingFeedback->where('source', 'manager')->pluck('reviewer_id')->toArray();

                    // Remove feedback for Manager that are no longer in the input
                    foreach ($existingManagerIds as $existingManagerId) {
                        if ($existingManagerId != $validated['manager_id']) {
                            $feedbackToRemove = $existingFeedback->firstWhere('reviewer_id', $existingManagerId);
                            if ($feedbackToRemove) {
                                $feedbackToRemove->delete();
                            }
                        }
                    }
                    $this->handleFeedback(
                        $validated, // Pass the validated data
                        $existingFeedback,
                        $validated['manager_id'],
                        'manager',
                        'manager_id',
                        $review
                    );
                }

                // Handle Peer Feedback
                if(!empty($validated['peer_ids'])) {
                    // First, check for any peer IDs that were removed
                    $existingPeerIds = $existingFeedback->where('source', 'peer')->pluck('reviewer_id')->toArray();

                    // Remove feedback for peer IDs that are no longer in the input
                    foreach ($existingPeerIds as $existingPeerId) {
                        if (!in_array($existingPeerId, $validated['peer_ids'])) {
                            $feedbackToRemove = $existingFeedback->firstWhere('reviewer_id', $existingPeerId);
                            if ($feedbackToRemove) {
                                $feedbackToRemove->delete();
                            }
                        }
                    }


                    foreach ($validated['peer_ids'] as $peerId) {
                        $this->handleFeedback(
                            $validated, // Pass the validated data
                            $existingFeedback,
                            $peerId,
                            'peer',
                            'peer_ids',
                            $review
                        );
                    }
                }

                // Handle Direct Report Feedback
                if(!empty($validated['direct_report_ids'])) {
                    // First, check for any peer IDs that were removed
                    $existingDirectIds = $existingFeedback->where('source', 'direct-report')->pluck('reviewer_id')->toArray();

                    // Remove feedback for Direct IDs that are no longer in the input
                    foreach ($existingDirectIds as $existingDirectId) {
                        if (!in_array($existingDirectId, $validated['direct_report_ids'])) {
                            $feedbackToRemove = $existingFeedback->firstWhere('reviewer_id', $existingDirectId);
                            if ($feedbackToRemove) {
                                $feedbackToRemove->delete();
                            }
                        }
                    }

                    foreach ($validated['direct_report_ids'] as $drId) {
                        $this->handleFeedback(
                            $validated, // Pass the validated data
                            $existingFeedback,
                            $drId,
                            'direct-report',
                            'direct_report_ids',
                            $review
                        );
                    }
                }

                // Handle Internal Customer Feedback
                if(!empty($validated['internal_customer_ids'])) {
                    // First, check for any Internal IDs that were removed
                    $existingInternalIds = $existingFeedback->where('source', 'internal-customer')->pluck('reviewer_id')->toArray();

                    // Remove feedback for peer IDs that are no longer in the input
                    foreach ($existingInternalIds as $existingInternalId) {
                        if (!in_array($existingInternalId, $validated['internal_customer_ids'])) {
                            $feedbackToRemove = $existingFeedback->firstWhere('reviewer_id', $existingInternalId);
                            if ($feedbackToRemove) {
                                $feedbackToRemove->delete();
                            }
                        }
                    }
                    foreach ($validated['internal_customer_ids'] as $customerId) {
                        $this->handleFeedback(
                            $validated, // Pass the validated data
                            $existingFeedback,
                            $customerId,
                            'internal-customer',
                            'internal_customer_ids',
                            $review
                        );
                    }
                }
            });

            // Return appropriate response
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $rowId ? "Performance review cycle updated successfully." : 'Performance review cycle created successfully.',
                ]);
            } else {
                return redirect()->route('performances.review.home')
                    ->with('success', $rowId ? 'Performance review cycle updated successfully.' : 'Performance review cycle created successfully.');
            }

        } catch (\Exception $exception) {
            // Log the exception with more context
            \Log::error('Error in performance review cycle: ' . $exception->getMessage(), [
                'request_data' => $request->all(),
                'exception' => $exception,
                'error_location' => 'submitCycle',
            ]);

            // Error response
            if ($request->ajax()) {
                return response()->json([
                    'error' => true,
                    'message' => 'There was an issue saving the record. Please try again.',
                ], 500);
            } else {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'There was an issue saving the record. Please try again.');
            }
        }
    }

    private function handleFeedback($validated, $existingFeedback, $reviewerId, $source, $input, $review)
    {

        // Check if the feedback already exists for this reviewer and source
        $existing = $existingFeedback->first(function ($item) use ($reviewerId, $source) {
            return $item->reviewer_id === $reviewerId && $item->source === $source;
        });

        // Convert input reviewers to an array for easier comparison
        $inputReviewers = is_array($validated[$input]) ? $validated[$input] : [$validated[$input]];

        if ($existing) {
            // If feedback is not in the input, remove it
            if (!in_array($reviewerId, $inputReviewers)) {
                // If reviewer is not in the current input, delete their feedback
                $existing->delete();
            }
        } else {
            // If feedback doesn't exist in the database, create new feedback
            if (in_array($reviewerId, $inputReviewers)) {
                // If reviewer is in the input, create new feedback
                ReviewFeedback::create([
                    'uuid' => Str::uuid(),
                    'review_id' => $review->id,
                    'reviewer_id' => $reviewerId,
                    'source' => $source,
                ]);
            }
        }
    }


    public function submitGoals(Request $request)
    {
        $validated = $request->validate([
            'performance_review_id' => 'required|exists:performance_reviews,uuid',
            'goals' => 'required|array|min:5',
            'goals.*.title' => 'required|string|max:255',
            'goals.*.target_criteria' => 'required|string|max:500'
        ]);

        $user = auth()->user();

        // Handle missing performance review ID
        if (!isset($validated['performance_review_id'])) {
            return response()->json([
                'error' => true,
                'message' => 'Performance review ID is required.',
            ], 400);
        }

        DB::transaction(function () use ($validated, $user) {
            $review = PerformanceReview::where('uuid', $validated['performance_review_id'])->firstOrFail();

            if($review) {
                // Remove existing goals for the performance review
                $review->goals()->delete();

                // Add new goals
                foreach ($validated['goals'] as $goal) {
                    $review->goals()->create([
                        'employee_id' => $review->employee_id,
                        'title' => $goal['title'],
                        'target_criteria' => $goal['target_criteria'],
                        'created_by' => $user->employee_id,
                    ]);
                }
            }
        });

        return response()->json([
            'success' => true,
            'message' => "Goals updated successfully",
        ]);
    }


    public function submitAssessment($review_id, $assessmentType, Request $request){
        $review = $this->_dbModel::with(['employee', 'goals', 'feedbacks', 'metas'])
            ->where('uuid', $review_id)
            ->firstOrFail();

        $user = auth()->user();
        $currentEmployeeId = $user->employee_id;

        $feedbacks = $review->feedbacks;

        // Feedback for current user with correct assessment type
        $feedback = $feedbacks
            ->where('source', $assessmentType)
            ->where('reviewer_id', $currentEmployeeId)
            ->first();

        // Abort if the user is not authorized to submit this assessment
        if (!$feedback) {
            abort(403, 'Unauthorized');
        }

        // Handle rating categories
        if (!empty($request->input('rating_category'))) {
            foreach ($request->input('rating_category') as $category) {
                $categoryName = $category['name'];

                foreach ($category['criteria'] as $rating) {
                    $data = [
                        'review_feedback_id' => $feedback->id,
                        'category' => $categoryName,
                        'subcategory' => $rating['name'],
                        'rating' => $rating['rating'] ?? 0,
                        'comments' => $rating['comments'],
                        'rating_type' => $feedback->source
                    ];

                    $feedback->ratings()->updateOrCreate(
                        [
                            'review_feedback_id' => $feedback->id,
                            'category' => $categoryName,
                            'subcategory' => $rating['name'],
                        ],
                        $data
                    );
                }
            }
        }

        // Update goal achievements
        if (!empty($request->input('goals'))) {
            foreach ($request->input('goals') as $id => $goal) {
                PerformanceGoal::where('uuid', $id)->first()?->update([
                    'achievement_level' => $goal['achievement_level'],
                    'progress_notes' => $goal['progress_notes'],
                ]);
            }
        }

        // Next goals
        if (!empty($request->input('next_goals'))) {
            foreach ($request->input('next_goals') as $id => $goal) {
                PerformanceGoal::updateOrCreate(
                    ['uuid' => $id], // Match by UUID
                    [
                        'performance_review_id' => $review->id,
                        'employee_id'           => $review->employee_id,
                        'title'                 => $goal['title'],
                        'target_criteria'       => $goal['target_criteria'] ?? null,
                        'target_date'           => $goal['target_date'] ?? null,
                        'support_needed'        => $goal['support_needed'] ?? null,
                        'action_steps'          => $goal['action_steps'] ?? null,
                        'is_next'               => 1,
                        'created_by'            => $currentEmployeeId,
                        'goal_type'             => $goal['goal_type'] ?? 'performance',

                    ]
                );
            }
        }


        // Set Strengths if available in request
        if (!empty($request->input('question1')) || !empty($request->input('question2'))) {
            $feedback->strengths()->updateOrCreate(
                [
                    'review_feedback_id' => $feedback->id,
                    'reviewer_type' => $feedback->source,
                ],
                [
                    'question1' => $request->input('question1'),
                    'question2' => $request->input('question2'),
                ]
            );
        }

        // Handle rating questions
        if (!empty($request->input('questions'))) {
            foreach ($request->input('questions') as $question) {
                $data = [
                    'review_feedback_id' => $feedback->id,
                    'question' => $question['name'],
                    'comments' => $question['comments'],
                    'reviewer_type' => $feedback->source
                ];
                $feedback->questions()->updateOrCreate(
                    [
                        'review_feedback_id' => $feedback->id,
                        'question' => $question['name'],
                    ],
                    $data
                );
            }
        }

        // Manager assessment review
        //manager_assessment_goals_review
        if (!empty($request->input('manager_assessment_goals_review'))) {
            $data = [
                'performance_review_id' => $review->id,
                'review_feedback_id' => $feedback->id,
                'meta_key' => 'manager_assessment_goals_review',
                'meta_value' => $request->input('manager_assessment_goals_review'),
                'reviewer_type' => $feedback->source
            ];
            $feedback->metas()->updateOrCreate(
                [
                    'performance_review_id' => $review->id,
                    'review_feedback_id' => $feedback->id,
                    'meta_key' => 'manager_assessment_goals_review',
                ],
                $data
            );
        }

        if (!empty($request->input('meeting_notes'))) {
            $data = [
                'performance_review_id' => $review->id,
                'review_feedback_id' => $feedback->id,
                'meta_key' => 'meeting_notes',
                'meta_value' => $request->input('meeting_notes'),
                'reviewer_type' => $feedback->source
            ];
            $feedback->metas()->updateOrCreate(
                [
                    'performance_review_id' => $review->id,
                    'review_feedback_id' => $feedback->id,
                    'meta_key' => 'meeting_notes',
                ],
                $data
            );
        }

        if (!empty($request->input('key_discussion_points'))) {
            $data = [
                'performance_review_id' => $review->id,
                'review_feedback_id' => $feedback->id,
                'meta_key' => 'key_discussion_points',
                'meta_value' => json_encode($request->input('key_discussion_points')),
                'reviewer_type' => $feedback->source
            ];
            $feedback->metas()->updateOrCreate(
                [
                    'performance_review_id' => $review->id,
                    'review_feedback_id' => $feedback->id,
                    'meta_key' => 'key_discussion_points',
                ],
                $data
            );
        }

        if (!empty($request->input('agreements_action_items'))) {
            $data = [
                'performance_review_id' => $review->id,
                'review_feedback_id' => $feedback->id,
                'meta_key' => 'agreements_action_items',
                'meta_value' => json_encode($request->input('agreements_action_items')),
                'reviewer_type' => $feedback->source
            ];
            $feedback->metas()->updateOrCreate(
                [
                    'performance_review_id' => $review->id,
                    'review_feedback_id' => $feedback->id,
                    'meta_key' => 'agreements_action_items',
                ],
                $data
            );
        }

        if (!empty($request->input('learning_development_needs'))) {
            $data = [
                'performance_review_id' => $review->id,
                'review_feedback_id' => $feedback->id,
                'meta_key' => 'learning_development_needs',
                'meta_value' => json_encode($request->input('learning_development_needs')),
                'reviewer_type' => $feedback->source
            ];
            $feedback->metas()->updateOrCreate(
                [
                    'performance_review_id' => $review->id,
                    'review_feedback_id' => $feedback->id,
                    'meta_key' => 'learning_development_needs',
                ],
                $data
            );
        }

        if ($request->has('suggested_development_activities')) {
            $activities = $request->input('suggested_development_activities');

            $selectedActivities = [];

            foreach ($activities as $activity) {
                if (!empty($activity['checked'])) {
                    $selectedActivities[] = [
                        'name' => $activity['name'] ?? '',
                        'comments' => $activity['comments'] ?? '',
                    ];
                }
            }

            // Save to performance_metas table
            $review->metas()->updateOrCreate(
                [
                    'performance_review_id' => $review->id,
                    'review_feedback_id' => $feedback->id,
                    'meta_key' => 'suggested_development_activities',
                ],
                [
                    'meta_value' => json_encode($selectedActivities),
                    'meta_description' => 'Selected development activities and comments',
                    'reviewer_type' => $feedback->source,
                ]
            );
        }

        if ($request->has('career_aspirations')) {
            $aspirations = $request->input('career_aspirations');

            $selectedAspirations = [];

            foreach ($aspirations as $aspiration) {
                $selectedAspirations[] = [
                    'name' => $aspiration['name'] ?? '',
                    'comments' => $aspiration['comments'] ?? '',
                ];
            }

            // Save to performance_metas table
            $review->metas()->updateOrCreate(
                [
                    'performance_review_id' => $review->id,
                    'review_feedback_id' => $feedback->id,
                    'meta_key' => 'career_aspirations',
                ],
                [
                    'meta_value' => json_encode($selectedAspirations),
                    'reviewer_type' => $feedback->source,
                ]
            );
        }

        if (!empty($request->input('overall_performance_review'))) {
            $data = [
                'performance_review_id' => $review->id,
                'review_feedback_id' => $feedback->id,
                'meta_key' => 'overall_performance_review',
                'meta_value' => $request->input('overall_performance_review'),
                'reviewer_type' => $feedback->source
            ];
            $feedback->metas()->updateOrCreate(
                [
                    'performance_review_id' => $review->id,
                    'review_feedback_id' => $feedback->id,
                    'meta_key' => 'overall_performance_review',
                ],
                $data
            );
        }

        if (!empty($request->input('overall_performance_review_comments'))) {
            $data = [
                'performance_review_id' => $review->id,
                'review_feedback_id' => $feedback->id,
                'meta_key' => 'overall_performance_review_comments',
                'meta_value' => $request->input('overall_performance_review_comments'),
                'reviewer_type' => $feedback->source
            ];
            $feedback->metas()->updateOrCreate(
                [
                    'performance_review_id' => $review->id,
                    'review_feedback_id' => $feedback->id,
                    'meta_key' => 'overall_performance_review_comments',
                ],
                $data
            );
        }

        if (!empty($request->input('comments_for_all_feedbacks'))) {
            $data = [
                'performance_review_id' => $review->id,
                'review_feedback_id' => $feedback->id,
                'meta_key' => 'comments_for_all_feedbacks',
                'meta_value' => $request->input('comments_for_all_feedbacks'),
                'reviewer_type' => $feedback->source
            ];
            $feedback->metas()->updateOrCreate(
                [
                    'performance_review_id' => $review->id,
                    'review_feedback_id' => $feedback->id,
                    'meta_key' => 'comments_for_all_feedbacks',
                ],
                $data
            );
        }

        // Save to actions table
        if (!empty($request->input('actions_items'))) {
            foreach ($request->input('actions_items') as $id => $item) {
                PerformanceActions::updateOrCreate(
                    ['uuid' => $id], // Match by UUID
                    [
                        'performance_review_id' => $review->id,
                        'owner_id'              => $item['owner_id'],
                        'title'                 => $item['title'],
                        'due_date'              => $item['due_date'] ?? null,
                        'status'                => $item['status'] ?? 'ongoing',
                        'created_by'            => $currentEmployeeId,
                    ]
                );
            }
        }

        $feedback->status = $request->input('status', 0);
        $feedback->save();

        $redirectToPage = route('performances.review.home');
        if($assessmentType !== 'manager' ) {
            $redirectToPage = route('performances.home');
        }
        return redirect($redirectToPage)
            ->with('success','Thank you for submitting assessment.');

    }



    public function changePhase(Request $request){
        $review = $this->_dbModel::where('uuid', $request->input('reviewId'))->firstOrFail();
        $user = auth()->user();
        $phase = $request->input('phase');
        if($user->can(self::CHANGE_PHASE_PERMISSION)){
            $due_date = $review->calculateDueDateFromToday($phase);
            $review->moveToPhase($phase, $due_date);

            return response()->json([
                'success' => true,
                'message' => "Review move to {$phase} successfully",
            ]);
        }
        return response()->json([
            'error' => true,
            'message' => "Review could not move to {$phase} successfully",
        ]);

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
