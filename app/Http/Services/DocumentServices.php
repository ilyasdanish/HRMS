<?php

namespace App\Http\Services;



use App\Models\Attachments;
use App\Models\Documents;
use App\Models\Employee;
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

class DocumentServices
{
    const PERMISSION_NAME = 'document';

    const ROUTE_NAME = 'document';
    const VIEW_NAME = 'compliance';
    const ADD_PERMISSION = self::PERMISSION_NAME . '-create';
    const EDIT_PERMISSION = self::PERMISSION_NAME . '-edit';
    const VIEW_PERMISSION = self::PERMISSION_NAME . '-view';
    const LIST_PERMISSION = self::PERMISSION_NAME . '-list';
    const DELETE_PERMISSION = self::PERMISSION_NAME . '-delete';
    const ARCHIVE_PERMISSION = self::PERMISSION_NAME . '-archive';

    const ADD_ONBOARDING_PERMISSION = self::PERMISSION_NAME . '-onboarding-create';
    const EDIT_ONBOARDING_PERMISSION = self::PERMISSION_NAME . '-onboarding-edit';
    const VIEW_ONBOARDING_PERMISSION = self::PERMISSION_NAME . '-onboarding-view';
    const LIST_ONBOARDING_PERMISSION = self::PERMISSION_NAME . '-onboarding-list';
    const DELETE_ONBOARDING_PERMISSION = self::PERMISSION_NAME . '-onboarding-delete';
    const VIEW_SIGNED_PERMISSION = self::PERMISSION_NAME . '-signed-view';


    const NEWSLETTER_PERMISSION_NAME = 'newsletter';
    const NEWSLETTER_ADD_PERMISSION = self::NEWSLETTER_PERMISSION_NAME . '-create';
    const NEWSLETTER_EDIT_PERMISSION = self::NEWSLETTER_PERMISSION_NAME . '-edit';
    const NEWSLETTER_VIEW_PERMISSION = self::NEWSLETTER_PERMISSION_NAME . '-view';
    const NEWSLETTER_LIST_PERMISSION = self::NEWSLETTER_PERMISSION_NAME . '-list';
    const NEWSLETTER_DELETE_PERMISSION = self::NEWSLETTER_PERMISSION_NAME . '-delete';
    const NEWSLETTER_ARCHIVE_PERMISSION = self::NEWSLETTER_PERMISSION_NAME . '-archive';
    const NEWSLETTER_NOTIFICATION_PERMISSION = self::NEWSLETTER_PERMISSION_NAME . '-notification';

    const ONBOARDING_TYPE = 'onboarding-document';
    const COMPANY_TYPE = 'company-document';
    const NEWSLETTER_TYPE = 'company-newsletter';


    /**
     * @var Documents
     */
    protected Documents $_dbModel;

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

    protected array $statuses = ['0' => ['warning', 'Draft'], '1' => ['success', 'Published'], '2' => ['primary', 'Archived']];
    protected array $statusesSigned = ['0' => ['warning', 'Pending'], '1' => ['success', 'Completed'], '2' => ['danger', 'Rejected']];



    public function __construct(
        Documents $document,
        EmployeeServices $employeeServices,
        PublicFunctions $publicFunctions

    ) {
        $this->_dbModel = $document;
        $this->employeeServices = $employeeServices;
        $this->publicFunctions = $publicFunctions;
        $this->viewName = self::VIEW_NAME;
        $this->routeName = self::ROUTE_NAME;

    }


    public function getRegions(){
        // Regions
        $regions = Region::orderBy('name')->get();
        $groupedRegions = $this->formatValuesForSelect($regions);

        return $groupedRegions;
    }

    public function getStatuses(){
        return $this->statuses;
    }

    public function getSignedStatuses(){
        return $this->statusesSigned;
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
    public function getAjaxData($type, Request $request)
    {
        if ($request->ajax()) {


            $user = auth()->user();
            $rows = $this->_dbModel::where('type', $type)
                ->when($request->input('archived') == 1, function ($query) {
                    // Archived = 1 => show only status 2
                    $query->where('status', 2);
                }, function ($query) {
                    // Otherwise, exclude status 2
                    $query->whereNotIn('status', [2]);
                })
                ->orderBy('name')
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
                ->addColumn('last_update', function ($row) {
                    return $row->last_update ? date('d/m/Y', strtotime( $row->last_update )) : '';
                })
                ->addColumn('region', function ($row) {
                    $names = $row->regions->pluck('name')->toArray();
                    return implode(', ', array_map('e', $names)); // Escape for HTML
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
                ->addColumn('action', function ($row) use($type, $user) {
                    $actions = '';
                    $regions = '';
                    $regionIds = $row->regions->pluck('id')->toArray();
                    if(!empty($regionIds))
                        $regions = implode(',', $regionIds);
                    $files = [];
                    if(!empty($row->attachments)){
                        foreach ($row->attachments as $file){
                            $files[] = [
                                'id' => $file->id,
                                'filename' => $file->filename,
                                'path' => $file->path,
                                'secure_url' => URL::signedRoute('secure.image.preview.direct', [
                                    'path' => encrypt($file->path),
                                ]),
                                'filetype' => pathinfo($file->filename, PATHINFO_EXTENSION)
                            ];
                        }
                    }

                    $backgrounds = [];
                    if(!empty($row->backgrounds)){
                        foreach ($row->backgrounds as $file){
                            $backgrounds[] = [
                                'id' => $file->id,
                                'filename' => $file->filename,
                                'path' => $file->path,
                                'secure_url' => URL::signedRoute('secure.image.preview.direct', [
                                    'path' => encrypt($file->path),
                                ]),
                                'filetype' => pathinfo($file->filename, PATHINFO_EXTENSION)
                            ];
                        }
                    }

                    if (($type == self::COMPANY_TYPE && $user->can(self::EDIT_PERMISSION)) ||
                        ($type == self::ONBOARDING_TYPE && $user->can(self::EDIT_ONBOARDING_PERMISSION)) ||
                        ($type == self::NEWSLETTER_TYPE && $user->can(self::NEWSLETTER_EDIT_PERMISSION))
                    ) {
                        $actions .= '<a href="' . route("{$this->routeName}.edit", [$row->uuid, $type] ) . '"
                        class="btn btn-primary-soft btn-sm me-1"
                        data-bs-toggle="modal"
                        data-bs-target="'.($type == self::NEWSLETTER_TYPE ? '#addEditNewsletterFormModal' : '#addEditFormModal') . '"
                        data-bs-row-id="' . $row->uuid . '"
                        data-bs-name="' . e($row->name) . '"
                        data-bs-type="' . $type . '"
                        data-bs-region="' . $regions .'"
                        data-bs-attachments="' . e(json_encode($files)) . '"
                        data-bs-backgrounds="' . e(json_encode($backgrounds)) . '"
                        data-bs-status="' . e($row->status) . '">
                            <i class="fa fa-edit"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                title="Edit ' . e($row->name) . '">

                            </i>
                        </a>';
                    }
                    if ($type !== self::NEWSLETTER_TYPE && $user->can(self::VIEW_SIGNED_PERMISSION) && $row->status != 0) {
                        $actions .= '<a href="' . route("{$this->routeName}.view.signed", $row->uuid) . '"
                            class="btn btn-warning-soft btn-sm me-1 "
                            >
                                <i class="fa fa-user"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="top"
                                    title="View who signed">
                                </i>
                            </a>';
                    }
                    if ((($type == self::COMPANY_TYPE || $type == self::ONBOARDING_TYPE ) && $user->can(self::ARCHIVE_PERMISSION)) ||
                        ($type == self::NEWSLETTER_TYPE && $user->can(self::NEWSLETTER_ARCHIVE_PERMISSION))
                    ) {
                        $actions .= '<button data-route="' . route("{$this->routeName}.archive", $row->uuid) . '"
                        data-csrf="' . csrf_token() . '"
                        class="btn btn-warning-soft btn-sm me-1 archive-confirm"
                        data-bs-toggle="tooltip"
                        data-bs-placement="top"
                        title="Archive ' . e($row->name) . '">
                            <i class="fa fa-box-archive"></i>
                        </button>';
                    }
                    if (($type == self::COMPANY_TYPE && $user->can(self::DELETE_PERMISSION)) ||
                        ($type == self::ONBOARDING_TYPE && $user->can(self::DELETE_ONBOARDING_PERMISSION)) ||
                        ($type == self::NEWSLETTER_TYPE && $user->can(self::NEWSLETTER_DELETE_PERMISSION))
                    ) {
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

    public function getEmployeeDocumentsData($type, Request $request)
    {
        if ($request->ajax()) {
            $user = auth()->user();

            $documents = $this->employeeServices
                ->getDocumentsForEmployee($type)
                ->load(['attachments', 'signedDocuments.attachments']);

            return DataTables::of($documents)
                ->addIndexColumn()
                ->addColumn('status', function ($row) {
                    $signed = $row->signedDocuments->first(); // Might still be null
                    $statusVal = 'PENDING';
                    $statusClass = 'warning';

                    foreach ($this->statusesSigned as $key => $status) {
                        if ($signed && $signed->status == $key) {
                            $statusClass = $status[0];
                            $statusVal = $status[1];
                        }
                    }

                    return "<span class='px-2 fs-12 py-1 border rounded text-{$statusClass} border-{$statusClass}'>{$statusVal}</span>";
                })
                ->addColumn('signed_date', function ($row) {
                    $signed = $row->signedDocuments->first();
                    return $signed && $signed->signed_date
                        ? Carbon::parse($signed->signed_date)->format('d M Y')
                        : '-';
                })
                ->addColumn('action', function ($row) use ($type, $user) {
                    $actions = '';

                    $signed = $row->signedDocuments->first();
                    $documentAttachment = $row->attachments->first();
                    $signedDocumentAttachment = $signed?->attachments?->first();

                    $formAction = route('upload.signed.document', [$row->uuid]);

                    if ($signed && $signed->status === 1 && $signedDocumentAttachment) {
                        $actions .= '<a href="' . URL::signedRoute('secure.download', ['uuid' => $signedDocumentAttachment->uuid]) . '" class="btn btn-sm btn-primary-soft me-2" target="_blank"><i class="fas fa-eye"></i></a> ';
                        $actions .= '<a href="' . URL::signedRoute('secure.download', ['uuid' => $signedDocumentAttachment->uuid]) . '" class="btn btn-sm btn-primary-soft" target="_blank"><i class="fas fa-download"></i></a>';
                    } elseif ($documentAttachment) {
                        $actions .= '<a href="' . URL::signedRoute('secure.download', ['uuid' => $documentAttachment->uuid]) . '" class="btn btn-sm btn-primary-soft me-2" target="_blank"><i class="fas fa-download"></i></a>';
                        $actions .= '<input type="file" data-url="'.$formAction.'" name="attachment" class="sr-only uploadAttachment" id="upload_' . $row->uuid . '"><label for="upload_' . $row->uuid . '" class="btn btn-primary-soft btn-sm me-1" data-bs-toggle="tooltip" data-bs-placement="top"  title="Upload"><i class="fa fa-upload"></i></label>';
                    }

                    return $actions;
                })
                ->rawColumns(['status', 'action']) // No 'attachments' column in table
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
            'name' => 'required|string|max:255|unique:documents,name,' . $request->row_id . ',uuid',
            'type' => 'required|string|max:255',
            'row_id' => 'nullable|exists:documents,uuid',

            // Attachments validation
            'attachments' => 'nullable|array', // Ensure attachments is an array
            'attachments.*' => 'file|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx,ppt,pptx|max:2048', // Each file must be a valid type and max 2MB
        ], [
            'name.required' => 'The name field is required.',
            'name.unique' => 'The name has already been taken.',
            'row_id.exists' => 'The selected document ID does not exist.',
        ]);

        $rowId = $validated['row_id'] ?? null;
        $data = Arr::except($validated, ['row_id']);
        $data['user_id'] = auth()->id();
        $data['status'] = $status;
        $data['last_update'] = $today;

        DB::beginTransaction(); // Start the transaction
        try {

            if ($rowId) {
                // Find and update existing row if 'row_id' is provided
                $row = $this->_dbModel::where('uuid', $rowId)->first();
                $row->update($data); // Update the record with the provided data
            } else {
                // Create a new row if 'row_id' is not provided
                $row = $this->_dbModel::create($data); // Create new record
            }


            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $filename = time() . '_' . $file->getClientOriginalName(); // Unique filename
                    $path = $file->storeAs('uploads/documents/attachments', $filename);

                    $files= [
                        'record_id' => $row->id,
                        'filename' => $file->getClientOriginalName(),
                        'path' => $path,
                        'type' => 'documents',
                        'filetype' => $file->getClientMimeType(),
                    ];
                    Attachments::create($files);
                }
            }

            if ($request->hasFile('background_image')) {
                $file = $request->file('background_image');
                $filename = time() . '_' . $file->getClientOriginalName(); // Unique filename
                $path = $file->storeAs('uploads/documents/attachments', $filename);

                $files= [
                    'record_id' => $row->id,
                    'filename' => $file->getClientOriginalName(),
                    'path' => $path,
                    'type' => 'document_background',
                    'filetype' => $file->getClientMimeType(),
                ];
                Attachments::create($files);

            }

            $row->regions()->sync($request->input('region_id', []));

            DB::commit(); // Commit the transaction if everything is successful

            $returnMessage = $rowId ? "{$this->viewName} updated successfully" :  "{$this->viewName} create successfully";
            if($row->type === 'company-newsletter')  $returnMessage = $rowId ? "Newsletter updated successfully" :  "Newsletter create successfully";

            if($row->type === 'company-newsletter' && $status && auth()->user()->can(self::NEWSLETTER_NOTIFICATION_PERMISSION)){
                $allEmployees = $this->employeeServices->getAllActiveEmployees();

                foreach ($allEmployees as $employee){
                    if($employee->id == auth()->user()->employee_id) continue;

                    $receiver = $employee->user;
                    // Send Notification
                    /**
                     * send notification to employees
                     */

                    if (!empty($receiver)) {
                        $attachments = $row->attachments;
                        $attachmentsLinks = '';
                        if($attachments->isNotEmpty()) {
                            foreach ( $attachments as $attachment) {
                                if ( $attachment ) {
                                    $url = URL::signedRoute('secure.download', ['uuid' => $attachment->uuid]);

                                    $attachmentsLinks .= '<a href="' . $url . '"
                                    target="_blank"
                                    class="btn btn-success-soft btn-sm me-1"
                                    title="View attachment">' .
                                        $row->name .
                                        '</a>';

                                }
                            }
                        }
                        $notificationData = [];
                        $notificationData[] = "<h2 class=\"card-title\">Dear {$receiver->full_name},</h2>";
                        $notificationData[] = "<h4 class=\"card-text card-subtitle mb-2 text-muted\">Hope you enjoy reading our mid-year company newsletter.</h4>";
                        $notificationData[] = "<p class=\"card-text\"> A lot of useful info there!</p>";
                        $notificationData[] = "<p class=\"card-text\">If you have any questions, please feel free to reach out.</p>";
                        $notificationData[] = "<p class=\"card-text\">Please download the following newsletter.</p>";
                        $notificationData[] = "<p class=\"card-text\">{$attachmentsLinks}</p>";

                        $this->publicFunctions->createNotification([
                            'title' => "Newsletter has been published.",
                            'type' => 'alert',
                            'content' => implode('', $notificationData),
                            'timestamp' => now(),
                            'user' => $receiver->name,
                            'user_email' => $receiver->email,
                            'actions' => []
                        ]);

                        $notificationData = ['content' => implode('', $notificationData)];

                        $this->publicFunctions->sendNotification($receiver->email, "Newsletter has been published..", $notificationData);
                    }
                }
            }

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $returnMessage,
                ]);
            }else{
                return redirect()->back()
                    ->with('success', $returnMessage);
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
     * Remove the specified resource from storage.
     *
     * @param string $uuid
     * @param $employee_id
     * @param Request $request
     * @return JsonResponse|RedirectResponse
     */
    public function reminder($uuid, $employee_id, Request $request)
    {
        $row = $this->_dbModel::where('uuid', $uuid)->first();


        if($row){
            $receiver = $this->employeeServices->getUserByEmployeeId($employee_id);
            // Send Notification
            /**
             * send notification to Hr and Managers
             */

            if (!empty($receiver)) {
                $attachments = $row->attachments;
                $attachmentsLinks = '';
                if($attachments->isNotEmpty()) {
                    foreach ( $attachments as $attachment) {
                        if ( $attachment ) {
                            $url = URL::signedRoute('secure.download', ['uuid' => $attachment->uuid]);

                            $attachmentsLinks .= '<a href="' . $url . '"
                                    target="_blank"
                                    class="btn btn-success-soft btn-sm me-1"
                                    title="View attachment">' .
                                $row->name .
                                '</a>';

                        }
                    }
                }
                $notificationData = [];
                $notificationData[] = "<h2 class=\"card-title\">Dear {$receiver->name},</h2>";
                $notificationData[] = "<h4 class=\"card-text card-subtitle mb-2 text-muted\">Request for the document to be read and signed.</h4>";
                $notificationData[] = "<p class=\"card-text\">Document: {$row->name}</p>";
                $notificationData[] = "<p class=\"card-text\">Please download the following document(s), Read it and sign it and upload it back from your employee dashboard.</p>";
                $notificationData[] = "<p class=\"card-text\">{$attachmentsLinks}</p>";

                $this->publicFunctions->createNotification([
                    'title' => "Document signature request has been included within your system.",
                    'type' => 'alert',
                    'content' => implode('', $notificationData),
                    'timestamp' => now(),
                    'user' => $receiver->name,
                    'user_email' => $receiver->email,
                    'actions' => []
                ]);

                $notificationData = ['content' => implode('', $notificationData)];

                $this->publicFunctions->sendNotification($receiver->email, "Request for the document to be read and signed.", $notificationData);
            }
        }


        if ($row && $request->ajax()) {
            return response()->json(['success' => 'Reminder sent successfully']);
        }
        return redirect()->route("{$this->routeName}.view.signed", [$uuid])
            ->with('success','Reminder sent successfully');
    }

    public  function getCompanyDocuments(): \Illuminate\Database\Eloquent\Collection
    {
        return $this->_dbModel::with(['attachments' => function ($q) {
            $q->orderByDesc('created_at');
        },
        'backgrounds' => function ($q) {
            $q->orderByDesc('created_at');
        }])
            ->where('type', self:: COMPANY_TYPE)
            ->where('status', 1)
            ->orderBy('name')
            ->get();
    }

}
