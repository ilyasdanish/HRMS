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
use App\Models\PerformanceReview;
use App\Models\Region;
use App\Models\ReviewFeedback;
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
        $pageDescription = 'View performance reviews analytics. Evaluate & rate performances.';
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
                'types'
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
            $query = PerformanceReview::with(['employee', 'goals']);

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

                ->addColumn('phase', function ($row) {
                   return $row->getPhaseDisplayName();
                })

                ->addColumn('phase_due_date', function ($row) {
                    $dueDate = Carbon::parse($row->phase_due_date);
                    return $dueDate->toFormattedDateString();
                })

                ->addColumn('status', function ($row) {
                    return '<span class="border border-' . $row->statusClass . ' fs-10 text-' . $row->statusClass . ' rounded px-2 py-1 text-uppercase">' . $row->status . '</span>';
                })
                ->addColumn('action', function ($row) use($user){
                    $actions = '';
                    $feedbacks = $row->feedbacks;
                    $peer_ids = $feedbacks->where('source', 'peer')->pluck('reviewer_id')->toArray();
                    $direct_ids = $feedbacks->where('source', 'direct-report')->pluck('reviewer_id')->toArray();
                    $manager_id = $feedbacks->where('source', 'manager')->pluck('reviewer_id')->toArray();
                    $internal_ids = $feedbacks->where('source', 'internal-customer')->pluck('reviewer_id')->toArray();

                    $dataPeerIds = json_encode($peer_ids);
                    $dataDirectIds = json_encode($direct_ids);
                    $dataInternalIds = json_encode($internal_ids);
                    $dataManagerId = json_encode($manager_id);

                    if ($user->can(self::EDIT_PERMISSION)) {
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

                    if ($user->can(self::CREATE_GOALS_PERMISSION)) {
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
        $existing = $existingFeedback->firstWhere('reviewer_id', $reviewerId);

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
