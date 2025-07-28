<?php

namespace App\Http\Controllers;

use App\Http\Services\EmployeeServices;
use App\Http\Services\PublicFunctions;
use App\Models\Attachments;
use App\Models\CompanySurvey;
use App\Models\CompanySurveyFormData;
use App\Models\CompanyValues;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Policy;
use App\Models\Position;
use App\Models\Region;
use App\Models\SurveyUserAssignment;
use App\Models\Templates;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Yajra\DataTables\Facades\DataTables;

class CompanySurveyController extends Controller
{
    const PERMISSION_NAME = 'survey';
    const ROUTE_NAME = 'survey';
    const VIEW_NAME = 'company.survey';
    const ADD_PERMISSION = self::PERMISSION_NAME . '-create';
    const EDIT_PERMISSION = self::PERMISSION_NAME . '-edit';
    const VIEW_PERMISSION = self::PERMISSION_NAME . '-view';
    const LIST_PERMISSION = self::PERMISSION_NAME . '-list';
    const DELETE_PERMISSION = self::PERMISSION_NAME . '-delete';
    const VIEW_RESPONSES_PERMISSION = self::PERMISSION_NAME . '-view-responses';
    const ARCHIVE_PERMISSION = self::PERMISSION_NAME . '-archive';

    /**
     * @var CompanySurvey
     */
    protected CompanySurvey $_dbModel;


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


    protected array $statuses = ['0' => 'Pending', '1' => 'Published', '2' => 'Draft', '3' => 'Archived'];

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    function __construct(CompanySurvey $survey, EmployeeServices $employeeServices, PublicFunctions $publicFunctions)
    {
        $this->middleware('auth');
        $this->middleware('permission:' . self::LIST_PERMISSION . '|' . self::ADD_PERMISSION . '|' . self::EDIT_PERMISSION . '|' . self::DELETE_PERMISSION, ['only' => ['index', 'show']]);
        $this->middleware('permission:' . self::ADD_PERMISSION, ['only' => ['create', 'store']]);
        $this->middleware('permission:' . self::EDIT_PERMISSION, ['only' => ['edit', 'update']]);
        $this->middleware('permission:' . self::DELETE_PERMISSION, ['only' => ['destroy']]);
        $this->_dbModel = $survey;
        $this->employeeServices = $employeeServices;
        $this->publicFunctions = $publicFunctions;
        $this->viewName = self::VIEW_NAME;
        $this->routeName = self::ROUTE_NAME;
    }


    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request): View
    {
        $permissionCreate = self::ADD_PERMISSION;
        $permissionEdit = self::EDIT_PERMISSION;
        $permissionDelete = self::DELETE_PERMISSION;
        $routeCreate = route("{$this->routeName}.create");
        $routeGetData = route("{$this->routeName}.data");
        $routeSave = route("{$this->routeName}.save.data");

        $routeDeleteAttachment = route("attachment.destroy", ["attachment_id"]);

        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);

        $canEdit =  auth()->user()->can(self::EDIT_PERMISSION);

        $routeName = $this->routeName;
        $pageTitle = $request['pageTitle'] ?? "Company Survey";
        $pageDescription = "Page description";

        $formAction = $request['formAction'];
        $viewPage = "pages.{$this->viewName}.index";
        $isUpdate = false;
        $row = null;
        if($formAction == 'create_new' || $formAction == 'edit'){
            $viewPage = "pages.{$this->viewName}.create";
            if($formAction == 'edit' && $request['row_id']){
                $isUpdate = true;
                $row = $this->_dbModel::where('uuid',trim($request['row_id']))->first();
            }
        }
        $fileTypes = $this->publicFunctions->getFileTypes();

        $existingTemplates = Templates::where('type', 'Survey')->orderBy('id')->get();

        return view($viewPage,
            compact(
                'permissionCreate',
                'permissionEdit',
                'permissionDelete',
                'routeCreate',
                'routeSave',
                'routeGetData',
                'pageDescription',
                'routeName',
                'pageTitle',
                'isAdmin',
                'canEdit',
                'row',
                'isUpdate',
                'fileTypes',
                'routeDeleteAttachment',
                'existingTemplates'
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

            $rows = $this->_dbModel::with(['user', 'assignments'])
                ->when($request->input('archived') == 1, function ($query) {
                // Archived = 1 => show only status 3
                $query->where('status', 3);
            }, function ($query) {
                // Otherwise, exclude status 2
                $query->whereNotIn('status', [3]);
            })->orderBy('title')->get();

            return DataTables::of($rows)
                ->addIndexColumn() // Automatically adds a serial number column
                ->addColumn('user', function ($row) {
                    return $row->user->name;
                })
                ->addColumn('repeat_period', function ($row) {
                    return $row->repeat_period ? ucfirst($row->repeat_period)  : '-';
                })
                ->addColumn('initial_sent_out_date', function ($row) {
                    return $row->initial_sent_out_date ? date('d/m/Y', strtotime($row->initial_sent_out_date)) : '-';
                })

                ->addColumn('visibility_days', function ($row) {
                    return $row->visibility_days > 1 ? $row->visibility_days . ' days' : ' day';
                })
                ->addColumn('submission_status', function ($row) {
                    $latestBatch = $row->latestBatch();
                    $assigned = $row->assignments->where('repeat_batch', $latestBatch)->count();
                    $submitted = $row->assignments
                        ->where('repeat_batch', $latestBatch)
                        ->whereNotNull('submitted_at')
                        ->count();
                    if ($assigned === 0) {
                        return '0/0';
                    }

                    return "{$submitted}/{$assigned}";
                })
                ->addColumn('status', function ($row) {
                    return $this->statuses[$row->status];
                })
                ->addColumn('action', function ($row) {
                    $actions = '';
                    if (auth()->user()->can(self::VIEW_RESPONSES_PERMISSION) && $row->status == 1) {
                        $actions .= '<a href="' . route("{$this->routeName}.responses", $row->uuid) . '"
                        class="btn btn-primary-soft btn-sm me-1"
                        data-bs-toggle="tooltip"
                        data-bs-placement="top"
                        title="View submitions">
                            <i class="fa fa-users"></i>
                        </a>';
                    }

                    if (auth()->user()->can(self::EDIT_PERMISSION)) {
                        $actions .= '<a href="' . route("{$this->routeName}.edit", $row->uuid) . '"
                            class="btn btn-primary-soft btn-sm me-1"
                            data-bs-toggle="modal" data-bs-target="#addEditFormModalSurvey"
                            data-bs-row-id="' . $row->uuid . '"
                            data-bs-title="' . e($row->title) . '"
                            data-bs-start="' . e($row->start) . '"
                            data-bs-end="' . e($row->end) . '"
                            data-bs-sent_to_employee="' . e($row->sent_to_employee) . '"
                            data-bs-initial_sent_out_date="' . e($row->initial_sent_out_date) . '"
                            data-bs-repeat_period="' . e($row->repeat_period) . '"
                            data-bs-visibility_days="' . e($row->visibility_days) . '"
                            data-bs-template-id="' . e($row->template_id) . '"
                            data-bs-form-data="' . e($row->form_data) . '"
                        >
                            <i class="fa fa-edit"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Edit ' . e($row->name) . '">

                            </i>
                        </a>';
                    }
                    if (auth()->user()->can(self::ARCHIVE_PERMISSION)) {
                        $actions .= '<button data-route="' . route("{$this->routeName}.archive", $row->uuid) . '"
                        data-csrf="' . csrf_token() . '"
                        class="btn btn-warning-soft btn-sm me-1 archive-confirm"
                        data-bs-toggle="tooltip"
                        data-bs-placement="top"
                        title="Archive ' . e($row->name) . '">
                            <i class="fa fa-box-archive"></i>
                        </button>';
                    }
                    if (auth()->user()->can(self::DELETE_PERMISSION)) {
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
                ->rawColumns(['status', 'action', 'attachments']) // Allow raw HTML in action column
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
        $today = now()->toDateString();
        $status = (int)$request->input('status', 0);
        // Validation rules
        $validated = $request->validate([
            'title' => 'required|string|max:255', // Ensure 'name' is unique, but exclude current row if updating
            'row_id' => 'nullable|exists:company_survey,uuid', // Validate that 'row_id' exists if provided
            'template_id' => 'nullable|exists:templates,id',
            'form_data' => 'nullable|json',
            'start' => 'nullable|date',
            'end' => 'nullable|date|after_or_equal:start',
            'sent_to_employee' => 'nullable',
            'initial_sent_out_date' => 'nullable|date',
            'repeat_period' => 'nullable|string',
            'visibility_days' => 'nullable|integer',
        ], [
            // Custom error messages
            'title.required' => 'The title field is required.',
            'title.unique' => 'The title has already been taken.',
            'row_id.exists' => 'The selected survey ID does not exist.',
            'template_id.exists' => 'The selected template ID does not exist.',
        ]);

        $rowId = $validated['row_id'] ?? null;
        $data = Arr::except($validated, ['row_id']);
        $data['user_id'] = auth()->id();

        $data['status'] = $status;

        if(!empty($data['status']) == 1 && !empty($data['start']) && $data['start'] > $today) {
            $data['status'] = 0;
        }

        DB::beginTransaction(); // Start the transaction
        try {

            if ($rowId) {
                // Find and update existing row if 'row_id' is provided
                $row = $this->_dbModel::where('uuid', $rowId)->first();
                $row->update($data); // Update the record with the provided data
            } else {
                // Create a new row if 'row_id' is not provided
                $row = $this->_dbModel::create($data); // Create new record

                // Create template if new
                if(empty($data['template_id']) && !empty($data['form_data'])) {
                    $template = $this->addTemplateFromSurvey($data);
                    $row->template_id = $template->id;
                    $row->save();
                }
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

    private function addTemplateFromSurvey($data){
        $fields = [
            'name' => $data['title'],
            'type' => 'Survey',
            'description' => 'Create from survey screen',
            'fields_data' => $data['form_data'],

        ];

        $templates = Templates::where([
            ['name', '=', $data['title']],
        ])->get();

        if($templates){
            $concat = '';
            foreach ($templates as $temp){
                $concat .= '--copy';
            }

            $fields['name'] = $fields['name'] . $concat;
        }

        // Create new record

        return Templates::create($fields);
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create(Request $request): View
    {
        $request['formAction'] = 'create_new';
        $request['pageTitle'] = 'Create new survey';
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
        $request['pageTitle'] = 'Edit survey';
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
    public function archive($uuid, Request $request)
    {
        $row = $this->_dbModel::where('uuid', $uuid)->first();

        if($row){
            $row->status = 3; // See the statuses
            $row->save();
        }

        if ($row && $request->ajax()) {
            return response()->json(['success' => 'Record archived successfully']);
        }
        return redirect()->back()
            ->with('success','Record archived successfully');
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
        return redirect()->route("{$this->routeName}.list")
            ->with('success','Record deleted successfully');
    }

    public function attachmentDestroy($attachment_id, Request $request)
    {
        $row = Attachments::find($attachment_id);

        if ($row) {
            // Delete file from storage
            $relativePath = str_replace('public/', '', $row->path); // Remove the 'public/' prefix from path
            if (Storage::disk('public')->exists($relativePath)) {
                Storage::disk('public')->delete($relativePath);
            }

            // Delete the record from the database
            $row->delete();

            if ($request->ajax()) {
                return response()->json(['success' => true, 'message' => 'File deleted successfully']);
            }

            return redirect()->route("{$this->routeName}.list")
                ->with('success', 'File deleted successfully');
        }

        return response()->json(['error' => true, 'message' => 'File not found'], 404);
    }

    public function fill($uuid)
    {
        $assignment = SurveyUserAssignment::where('uuid', $uuid)->firstOrFail();
        $this->authorizeAccess($assignment);

        // prevent multiple submissions
        if ($assignment->submitted_at) {
            return redirect()->back()->with('success', 'You already submitted this survey.');
        }

        $routeBackToList = route('dashboard.home');

        return view("pages.{$this->viewName}.fill", [
            'routeBackToList' => $routeBackToList,
            'assignment' => $assignment,
            'survey' => $assignment->survey,
            'formData' => $assignment->survey->form_data,
        ]);
    }

    public function submit(Request $request, $uuid)
    {
        $assignment = SurveyUserAssignment::where('uuid', $uuid)->firstOrFail();
        $this->authorizeAccess($assignment);

        if ($assignment->submitted_at) {
            return redirect()->back()->with('error', 'Survey already submitted.');
        }

        $formData = $assignment->survey->form_data;

        $data = $request->except('_token');

        foreach (json_decode($formData) as $field) {

            if (in_array($field->type, ['header', 'paragraph'])) {
                continue;
            }

            $meta = [
                'survey_id' => $assignment->survey_id,
                'assignment_id' => $assignment->id,
                'label_name' => $field->name,
                'label' => strip_tags($field->label),
                'value' => isset($data[$field->name]) && is_array($data[$field->name]) ? json_encode($data[$field->name]) : $data[$field->name] ?? "",
                'user_id' => $assignment->user_id
            ];

            if ($field->type == 'file') {
                if ($request->hasfile($field->name)) {
                    $postFiles = $request->file($field->name);
                    if (is_array($postFiles)) {
                        $files = array_map(fn($file) => $file->storeAs('uploads/surveys', $file->getClientOriginalName()), $postFiles);
                        $meta['value'] = json_encode($files);
                    } else {
                        $meta['value'] = $postFiles->storeAs('uploads/surveys', $postFiles->getClientOriginalName());
                    }
                }
            }

            $survey_meta = CompanySurveyFormData::where([
                ['survey_id', '=', $assignment->survey_id],
                ['assignment_id', '=', $assignment->id],
                ['label_name', '=', $field->name],
            ])->first();
            if ($survey_meta) {
                $survey_meta->update($meta);
            } else {
                CompanySurveyFormData::create($meta);
            }
        }

        // mark as submitted
        $assignment->update([
            'submitted_at' => now(),
            'is_active' => false,
        ]);

        return redirect()->route('dashboard.home')->with('success', 'Survey submitted successfully.');
    }

    protected function authorizeAccess(SurveyUserAssignment $assignment)
    {
        if ($assignment->user_id !== auth()->id()) {
            abort(403);
        }
    }

    public function viewResponses(Request $request, $uuid){
        $survey = CompanySurvey::with([
            'assignments.user',
            'assignments.formData' => function ($query) {
                $query->orderBy('label_name'); // optional for consistent columns
            }
        ])->where('uuid', $uuid)->firstOrFail();

        // Group assignments by repeat_batch
        $assignmentsGrouped = $survey->assignments?->groupBy('repeat_batch');
        $routeBackToList = route('dashboard.home');

        return view("pages.{$this->viewName}.responses", compact(
            'survey',
            'assignmentsGrouped',
                'routeBackToList'
            )
        );
    }
}
