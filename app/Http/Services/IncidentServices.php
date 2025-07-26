<?php

namespace App\Http\Services;



use App\Models\Attachments;
use App\Models\Documents;
use App\Models\Employee;
use App\Models\Incidents;
use App\Models\Region;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class IncidentServices
{
    const PERMISSION_NAME = 'safety-incident';

    const ROUTE_NAME = 'safety.incident';
    const VIEW_NAME = 'compliance';
    const ADD_PERMISSION = self::PERMISSION_NAME . '-create';
    const EDIT_PERMISSION = self::PERMISSION_NAME . '-edit';
    const VIEW_PERMISSION = self::PERMISSION_NAME . '-view';
    const LIST_PERMISSION = self::PERMISSION_NAME . '-list';
    const DELETE_PERMISSION = self::PERMISSION_NAME . '-delete';
    const ARCHIVE_PERMISSION = self::PERMISSION_NAME . '-archive';
    const NOTIFICATION_PERMISSION = self::PERMISSION_NAME . '-notification';
    const NOTIFICATION_OTHER_PERMISSION = self::PERMISSION_NAME . '-other-notification';
    const VIEW_REPORT_PERMISSION = self::PERMISSION_NAME . '-view-report';
    const APPROVE_PERMISSION = self::PERMISSION_NAME . '-approve';
    const APPROVE_OTHER_PERMISSION = self::PERMISSION_NAME . '-other-approve';
    const NOTIFICATION_AFTER_APPROVAL_PERMISSION = self::PERMISSION_NAME . '-notification-after-approval';

    /**
     * @var Incidents
     */
    protected Incidents $_dbModel;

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

    protected array $statuses = ['0' => ['warning', 'Pending'], '1' => ['success', 'Published'], '2' => ['primary', 'Archived'], '3' => ['primary', 'Closed']];
    protected array $types = [
        'Death',
        'Electrocution',
        'Fire',
        'Hazard',
        'Illness',
        'Injury',
        'Near miss',
        'Psychosocial hazard',
        'Non-conformance',
        'Property/equipment damage'
    ];

    public function __construct(
        Incidents $incident,
        EmployeeServices $employeeServices,
        PublicFunctions $publicFunctions

    ) {
        $this->_dbModel = $incident;
        $this->employeeServices = $employeeServices;
        $this->publicFunctions = $publicFunctions;
        $this->viewName = self::VIEW_NAME;
        $this->routeName = self::ROUTE_NAME;

    }


    public function getRegions(){
        // Regions
        $regions = Region::orderBy('name')->get();
        return $this->formatValuesForSelect($regions);
    }

    public function getStatuses(){
        return $this->statuses;
    }

    public function getTypes(){
        return $this->types;
    }

    public function getRowById($id, $idType = 'id'){
        return $this->_dbModel::with(['regions', 'witness'])->where($idType,trim($id))->first();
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

            $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);
            $user = auth()->user();
            $currentRegionId = $this->employeeServices->getCurrentUserRegionId();

            $hasPermission = $user->can(self::APPROVE_OTHER_PERMISSION); // or use $user->hasPermissionTo()

            $rows = $this->_dbModel::when($request->input('archived') == 1, function ($query) {
                $query->where('status', 2);
            }, function ($query) {
                $query->whereNotIn('status', [2]);
            })
                ->when(!($isAdmin || $hasPermission), function ($query) use ($currentRegionId) {
                    $query->whereHas('regions', function ($q) use ($currentRegionId) {
                        $q->where('region_id', $currentRegionId);
                    });
                })
                ->orderBy('created_at')
                ->get();



            return DataTables::of($rows)
                ->addIndexColumn() // Automatically adds a serial number column
                ->addColumn('status', function ($row) {
                    $statusVal = '';
                    $statusClass = '';
                    foreach ($this->statuses as $key => $status){
                        if($row->status == $key){
                            $statusClass = $status[0];
                            $statusVal = $status[1];
                        }
                    }

                    return "<span class='px-2 fs-12 py-1 border rounded text-{$statusClass} border-{$statusClass}'>{$statusVal}</span>";
                })
                ->addColumn('user', function ($row) {
                    return $row->user->name;
                })
                ->addColumn('employee', function ($row) {
                    return $row->employee->full_name;
                })
                ->addColumn('approver', function ($row) {
                    return $row->approver?->name;
                })
                ->addColumn('submitted_date', function ($row) {
                    return $row->created_at ? date('F d, Y', strtotime( $row->created_at )) : '';
                })
                ->addColumn('incident_date', function ($row) {
                    return $row->incident_date ? date('F d, Y', strtotime( $row->incident_date )) : '';
                })
                ->addColumn('incident_time', function ($row) {
                    return $row->incident_time ? date('h:i A', strtotime( $row->incident_time )) : '';
                })
                ->addColumn('incident_time', function ($row) {
                    return $row->incident_date ? date('h:i A', strtotime( $row->incident_to_time )) : '';
                })
                ->addColumn('region', function ($row) {
                    $names = $row->regions->pluck('name')->toArray();
                    return implode(', ', array_map('e', $names)); // Escape for HTML
                })
                ->addColumn('treatment', function ($row) {
                   return $row->treatment ? 'Yes' : 'No';
                })
                ->addColumn('description', function ($row) {
                    return strlen($row->description) > 35 ? substr($row->description, 0, 35) . '...' : $row->description;
                })
                ->addColumn('attachments', function ($row) {
                    $actions = '';
                    if($row->attachments) {
                        foreach ($row->attachments as $attachment) {
                            if ( $attachment ) {
                                $actions .= '<a href="' . storage::url($attachment->path) . '"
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
                ->addColumn('action', function ($row) use($user, $isAdmin, $currentRegionId) {
                    $actions = '';
                    $regions = '';
                    $regionIds = $row->regions->pluck('id')->toArray();
                    if(!empty($regionIds))
                        $regions = implode(',', $regionIds);

                    $witness = '';
                    $witnessIds = $row->witness->pluck('id')->toArray();
                    if( !empty( $witnessIds ) )
                        $witness = implode(',', $witnessIds);

                    $files = [];
                    if(!empty($row->attachments)){
                        foreach ($row->attachments as $file){
                            $files[] = [
                                'id' => $file->id,
                                'filename' => $file->filename,
                                'path' => $file->path,
                                'filetype' => pathinfo($file->filename, PATHINFO_EXTENSION)
                            ];
                        }
                    }

                    if ($isAdmin || (empty($row->status) && $user->can(self::EDIT_PERMISSION))) {
                        $actions .= '<a href="' . route("{$this->routeName}.edit", [$row->uuid] ) . '"
                        class="btn btn-primary-soft btn-sm me-1"
                        data-bs-toggle="modal" data-bs-target="#addEditSiFormModal"
                        data-bs-row-id="' . $row->uuid . '"
                        data-bs-incident_date="' . e($row->incident_date) . '"
                        data-bs-incident_time="' . e($row->incident_time) . '"
                        data-bs-incident_to_time="' . e($row->incident_to_time) . '"
                        data-bs-location="' . e($row->location) . '"
                        data-bs-description="' . e($row->description) . '"
                        data-bs-injured_body="' . e($row->injured_body) . '"
                        data-bs-injury_description="' . e($row->injury_description) . '"
                        data-bs-treatment="' . e($row->treatment) . '"
                        data-bs-type="' . $row->type . '"
                        data-bs-region="' . $regions .'"
                        data-bs-witness="' . $witness .'"
                        data-bs-attachments="' . e(json_encode($files)) . '"
                        data-bs-employee="' . e($row->employee_id) . '"
                        data-bs-status="' . e($row->status) . '">
                            <i class="fa fa-pencil"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Edit ' . e($row->name) . '">

                            </i>
                        </a>';
                    }

                    if ($isAdmin || $user->can(self::VIEW_REPORT_PERMISSION)) {
                        $actions .= '<a href="' . route("{$this->routeName}.view", $row->uuid) . '"
                        class="btn btn-warning-soft btn-sm me-1"
                        data-bs-toggle="tooltip"
                        data-bs-placement="top"
                        title="View incident report ">
                            <i class="fa fa-eye"></i>
                        </a>';
                    }

                    if ($isAdmin || (empty($row->approver_id) && $user->can([self::APPROVE_OTHER_PERMISSION, self::APPROVE_PERMISSION]))) {
                        $actions .= '<button data-route="' . route("{$this->routeName}.approve", $row->uuid) . '"
                        data-csrf="' . csrf_token() . '"
                        class="btn btn-primary-soft btn-sm me-1 approval-confirm"
                        data-user-name="' . $user->name .'"
                        data-bs-approved-permission="1"
                         data-bs-reject-permission="0"
                        data-bs-toggle="tooltip"
                        data-bs-placement="top"
                        title="Approve incident report ">
                            <i class="fa fa-check"></i>
                        </button>';
                    }

                    if ($isAdmin || ($user->can(self::ARCHIVE_PERMISSION) && $row->status !== 2)) {
                        $actions .= '<button data-route="' . route("{$this->routeName}.archive", $row->uuid) . '"
                        data-csrf="' . csrf_token() . '"
                        class="btn btn-warning-soft btn-sm me-1 archive-confirm"
                        data-bs-toggle="tooltip"
                        data-bs-placement="top"
                        title="Archive ' . e($row->name) . '">
                            <i class="fa fa-box-archive"></i>
                        </button>';
                    }
                    if ($isAdmin || (empty($row->approver_id) && $user->can(self::DELETE_PERMISSION))){
                        $actions .= '<button data-route="' . route("{$this->routeName}.destroy", $row->uuid) . '"
                        data-csrf="' . csrf_token() . '"
                        class="btn btn-danger-soft btn-sm me-1 delete-confirm"
                        data-bs-toggle="tooltip"
                        data-bs-placement="top"
                        title="Delete">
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
        $today = now()->toDateString();
        $status = (int)$request->input('status', 0);
        // Validation rules
        $validated = $request->validate([
            'type' => 'required|string|max:255',
            'incident_date' => 'required|date',
            'incident_time' => 'required|string',
            'location' => 'nullable|string',
            'description' => 'nullable|string',
            'injured_body' => 'nullable|string',
            'injury_description' => 'nullable|string',
            'treatment' => 'nullable|boolean',
            'is_witnesses' => 'nullable|boolean',
            'treatment_description' => 'nullable|string',
            'is_reported_supervisor' => 'nullable|boolean',
            'is_return_work' => 'nullable|boolean',
            'return_work_description' => 'nullable|string',
            'row_id' => 'nullable|exists:incidents,uuid',
            'employee_id' => 'required|exists:employees,id',

            // Attachments validation
            'attachments' => 'nullable|array', // Ensure attachments is an array
            'attachments.*' => 'file|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx,ppt,pptx|max:2048', // Each file must be a valid type and max 2MB
        ], [
            'row_id.exists' => 'The selected document ID does not exist.',
            'employee_id.exists' => 'The selected employee ID does not exist.',
        ]);

        $rowId = $validated['row_id'] ?? null;
        $data = Arr::except($validated, ['row_id']);
        $currentUser = auth()->user();
        $data['user_id'] = $currentUser->id;
        $data['status'] = $status;
        $data['last_update'] = $today;

        $sendNotification = false;

        DB::beginTransaction(); // Start the transaction
        try {

            if ($rowId) {
                // Find and update existing row if 'row_id' is provided
                $row = $this->_dbModel::where('uuid', $rowId)->first();
                $row->update($data); // Update the record with the provided data
            } else {
                // Create a new row if 'row_id' is not provided
                $row = $this->_dbModel::create($data); // Create new record
                $sendNotification = true;
            }


            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $filename = time() . '_' . $file->getClientOriginalName(); // Unique filename
                    $path = $file->storeAs('uploads/documents/attachments', $filename);

                    $files= [
                        'record_id' => $row->id,
                        'filename' => $file->getClientOriginalName(),
                        'path' => $path,
                        'type' => 'incident',
                        'filetype' => $file->getClientMimeType(),
                    ];
                    Attachments::create($files);
                }
            }


            $employee = $row->employee;
            $meta_fields = $employee->meta_fields;

            $row->regions()->sync($employee->region_id, []);
            $row->witness()->sync($request->input('witness_id', []));

            if($sendNotification) {
                $notifiers = [];

                if (!empty($meta_fields['report_to'])) {
                    $reportedEmployeeAsManager = $this->employeeServices->getEmployeeById($meta_fields['report_to']);
                    $reportedUser = $reportedEmployeeAsManager->user;
                    //if ($reportedUser->canany([self::NOTIFICATION_PERMISSION, self::NOTIFICATION_OTHER_PERMISSION])) {
                        $notifiers[$reportedUser->id] = $reportedUser;
                    //}
                }

                $allEmployees = $this->employeeServices->getEmployees();
                foreach ($allEmployees as $approver) {
                    if (!$approver->status) continue;
                    $user = $approver->user;
                    if (
                        ($user && $approver->region_id == $employee->region_id && $user->can(self::NOTIFICATION_PERMISSION)) ||
                        ($user && $user->can(self::NOTIFICATION_OTHER_PERMISSION))

                    ) {

                        $notifiers[$user->id] = $user;
                    }
                }
            }

            // Send Notification
            /**
             * send notification to Hr and Managers
             */

            if ($sendNotification && !empty($notifiers)) {
                foreach ($notifiers as $key => $receiver) {
                    if(empty($receiver)) continue;
                    $notificationData = [];
                    $notificationData[] = "<h2 class=\"card-title\">Dear {$receiver->name},</h2>";
                    $notificationData[] = "<h4 class=\"card-text card-subtitle mb-2 text-muted\">A new <span style='color: #0d6efd;'>{$row->type}</span> incident request has been reported.</h4>";
                    $notificationData[] = "<p class=\"card-text\"><strong>Submitted by:</strong> {$currentUser->name}</p>";
                    $notificationData[] = "<p class=\"card-text\"><strong>Submitted on:</strong> " . date('D, d M Y') . "</p>";
                    $notificationData[] = "<p class=\"card-text\"><strong>Submitted for:</strong> " . $employee->full_name . "</p>";

                    $this->publicFunctions->createNotification([
                        'title' => "A new {$row->type} incident request has been included within your system.",
                        'type' => 'alert',
                        'content' => implode('', $notificationData),
                        'timestamp' => now(),
                        'user' => $receiver->name,
                        'user_email' => $receiver->email,
                        'actions' => []
                    ]);

                    $this->employeeServices->createTodo([
                        'question' => "New {$row->type} incident reported from <span class='text-primary'>{$employee->full_name}</span>",
                        'user' => $receiver,
                        'display' => 'dashboard',
                    ]);


                    $notificationData = ['content' => implode('', $notificationData)];

                    $this->publicFunctions->sendNotification($receiver->email, "A new {$row->type} incident request has been reported.", $notificationData);
                }
            }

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

    /**
     *
     * @param string $uuid
     * @param Request $request
     * @return JsonResponse|RedirectResponse
     */
    public function archive($uuid, Request $request)
    {
        $row = $this->_dbModel::where('uuid', $uuid)->first();

        if($row){
            $row->status = 2; // See the statuses
            $row->save();
        }

        if ($row && $request->ajax()) {
            return response()->json(['success' => 'Record archived successfully']);
        }
        return redirect()->route("{$this->routeName}.list")
            ->with('success','Record archived successfully');
    }

    /**
     *
     * @param string $uuid
     * @param Request $request
     * @return JsonResponse|RedirectResponse
     */
    public function downloadReport($uuid, Request $request)
    {
        return 'comming soon...';
//        $row = $this->_dbModel::where('uuid', $uuid)->first();
//
//        if($row){
//            $row->status = 2; // See the statuses
//            $row->save();
//        }
//
//        if ($row && $request->ajax()) {
//            return response()->json(['success' => 'Record archived successfully']);
//        }
//        return redirect()->route("{$this->routeName}.list")
//            ->with('success','Record archived successfully');
    }

    /**
     *
     * @param string $uuid
     * @param Request $request
     * @return JsonResponse|RedirectResponse
     */
    public function viewReport($uuid, Request $request)
    {
        return 'comming soon...';
//        $row = $this->_dbModel::where('uuid', $uuid)->first();
//
//        if($row){
//            $row->status = 2; // See the statuses
//            $row->save();
//        }
//
//        if ($row && $request->ajax()) {
//            return response()->json(['success' => 'Record archived successfully']);
//        }
//        return redirect()->route("{$this->routeName}.list")
//            ->with('success','Record archived successfully');
    }

    /**
     *
     * @param string $uuid
     * @param Request $request
     * @return JsonResponse|RedirectResponse
     */
    public function approve($uuid, Request $request)
    {
        $row = $this->_dbModel::where('uuid', $uuid)->first();
        $user = auth()->user();
        $status = $request->input('status');
        if($row){
            $row->status =  $status === 'approved' ? 3 : 0; // See the statuses
            $row->approver_id = $user->id;
            $row->approved_date = now();
            $row->approver_comments = $request->input('reason'); // See the statuses
            $row->save();

            $notifiers[] =  $row->employee->user;

            // Send Notification
            /**
             * send notification to employee
             */

            if (!empty($notifiers)) {

                foreach ($notifiers as $receiver) {
                    // Stop if no permission
                    if($receiver->cant(self::NOTIFICATION_AFTER_APPROVAL_PERMISSION)) continue;

                    $approver = $user->employee?->position?->name;
                    $approver = $approver ?? 'Manager';
                    $notificationData = [];
                    $notificationData[] = "<h2 class=\"card-title\">Dear {$receiver->name},</h2>";
                    $notificationData[] = "<h4 class=\"card-text card-subtitle mb-2 text-muted\">Your incident for {$row->type} has been <span style='color: #0d6efd;'>{$status}</span> by {$approver}.</h4>";
                    if(!empty($data['reason'])) {
                        $notificationData[] = "<p class=\"card-text\"><strong>Additional comments:</strong> " . $row->approver_comments . "</p>";
                    }

                    $this->publicFunctions->createNotification([
                        'title' => "Your incident for {$row->type} has been {$status} by {$approver}",
                        'type' => 'alert',
                        'content' => implode('', $notificationData),
                        'timestamp' => now(),
                        'user' => $receiver->name,
                        'user_email' => $receiver->email,
                        'actions' => []
                    ]);

                    $notificationData = ['content' => implode('', $notificationData)];
                    $this->publicFunctions->sendNotification($receiver->email, "Your incident for {$row->type} has been {$status} by {$approver}", $notificationData);
                }
            }
        }



        if ($row && $request->ajax()) {
            return response()->json(['success' => 'Record approved successfully']);
        }
        return redirect()->back()
            ->with('success','Record approved successfully');
    }

}
