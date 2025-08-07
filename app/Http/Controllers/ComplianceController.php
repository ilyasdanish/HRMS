<?php

namespace App\Http\Controllers;

use App\Http\Services\DocumentServices;
use App\Http\Services\EmployeeServices;
use App\Http\Services\IncidentServices;
use App\Http\Services\PolicyServices;
use App\Http\Services\PublicFunctions;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Models\Region;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ComplianceController extends Controller
{
    const PERMISSION_NAME = 'compliance';
    const ROUTE_NAME = 'compliance';
    const VIEW_NAME = 'compliance';


    const DOCUMENT_PERMISSION_NAME = 'document';
    const ADD_PERMISSION = self::DOCUMENT_PERMISSION_NAME . '-create';
    const EDIT_PERMISSION = self::DOCUMENT_PERMISSION_NAME . '-edit';
    const VIEW_PERMISSION = self::DOCUMENT_PERMISSION_NAME . '-view';
    const LIST_PERMISSION = self::DOCUMENT_PERMISSION_NAME . '-list';
    const DELETE_PERMISSION = self::DOCUMENT_PERMISSION_NAME . '-delete';
    const ARCHIVE_PERMISSION = self::DOCUMENT_PERMISSION_NAME . '-archive';

    const ADD_ONBOARDING_PERMISSION = self::DOCUMENT_PERMISSION_NAME . '-onboarding-create';
    const EDIT_ONBOARDING_PERMISSION = self::DOCUMENT_PERMISSION_NAME . '-onboarding-edit';
    const LIST_ONBOARDING_PERMISSION = self::DOCUMENT_PERMISSION_NAME . '-onboarding-list';
    const DELETE_ONBOARDING_PERMISSION = self::DOCUMENT_PERMISSION_NAME . '-onboarding-delete';
    const VIEW_SIGNED_PERMISSION = self::DOCUMENT_PERMISSION_NAME . '-signed-view';

    const SAFETY_INCIDENT_PERMISSION_NAME = 'safety-incident';
    const ADD_SI_PERMISSION = self::SAFETY_INCIDENT_PERMISSION_NAME . '-create';
    const EDIT_SI_PERMISSION = self::SAFETY_INCIDENT_PERMISSION_NAME . '-edit';
    const LIST_SI_PERMISSION = self::SAFETY_INCIDENT_PERMISSION_NAME . '-list';
    const DELETE_SI_PERMISSION = self::SAFETY_INCIDENT_PERMISSION_NAME . '-delete';


    const POLICY_PERMISSION_NAME = 'policy';
    const ADD_POLICY_PERMISSION = self::POLICY_PERMISSION_NAME . '-create';
    const EDIT_POLICY_PERMISSION = self::POLICY_PERMISSION_NAME . '-edit';
    const LIST_POLICY_PERMISSION = self::POLICY_PERMISSION_NAME . '-list';
    const DELETE_POLICY_PERMISSION = self::POLICY_PERMISSION_NAME . '-delete';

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
     * @var DocumentServices
     */
    protected DocumentServices $documentServices;

    /**
     * @var IncidentServices
     */
    protected IncidentServices  $incidentServices;

    /**
     * @var PolicyServices
     */

    protected PolicyServices $policyServices;


    /**
     * Display a listing of the resource.
     *
     * @param DocumentServices $documentServices
     * @param EmployeeServices $employeeServices
     * @param IncidentServices $incidentServices
     * @param PublicFunctions $publicFunctions
     * @param PolicyServices $policyServices
     */
    function __construct(
        DocumentServices $documentServices,
        EmployeeServices $employeeServices,
        IncidentServices $incidentServices,
        PublicFunctions $publicFunctions,
        PolicyServices $policyServices)
    {
        $this->middleware('auth');
        $this->middleware('permission:' .
            self::LIST_PERMISSION . '|' .
            self::LIST_ONBOARDING_PERMISSION . '|' .
            self::LIST_SI_PERMISSION . '|' .
            self::LIST_POLICY_PERMISSION . '|' .
            self::ADD_PERMISSION . '|' .
            self::ADD_ONBOARDING_PERMISSION . '|' .
            self::ADD_SI_PERMISSION . '|' .
            self::ADD_POLICY_PERMISSION . '|' .
            self::EDIT_PERMISSION . '|' .
            self::EDIT_ONBOARDING_PERMISSION . '|' .
            self::EDIT_SI_PERMISSION . '|' .
            self::EDIT_POLICY_PERMISSION . '|' .
            self::DELETE_ONBOARDING_PERMISSION . '|' .
            self::DELETE_SI_PERMISSION . '|' .
            self::DELETE_POLICY_PERMISSION . '|' .
            self::DELETE_PERMISSION,
            ['only' => ['index', 'show', 'getAjaxData']]);

        $this->middleware('permission:' . self::ADD_PERMISSION, ['only' => ['create', 'saveAjaxData', 'store']]);
        $this->middleware('permission:' . self::EDIT_PERMISSION, ['only' => ['edit', 'update']]);
        $this->middleware('permission:' . self::DELETE_PERMISSION, ['only' => ['destroy', 'destroySafetyIncidents']]);

        $this->middleware('permission:' . self::ADD_SI_PERMISSION, ['only' => ['createSafetyIncidents', 'storeSafetyIncidents', 'saveSafetyIncidentsAjaxData']]);
        $this->middleware('permission:' . self::EDIT_SI_PERMISSION, ['only' => ['editSafetyIncidents', 'updateSafetyIncidents']]);
        $this->middleware('permission:' . self::DELETE_SI_PERMISSION, ['only' => ['destroySafetyIncidents']]);

        $this->middleware('permission:' . self::ADD_POLICY_PERMISSION, ['only' => ['createPolicy', 'storePolicy', 'savePolicyAjaxData']]);
        $this->middleware('permission:' . self::EDIT_POLICY_PERMISSION, ['only' => ['editPolicy', 'updatePolicy']]);
        $this->middleware('permission:' . self::DELETE_POLICY_PERMISSION, ['only' => ['destroyPolicy']]);


        $this->employeeServices = $employeeServices;
        $this->publicFunctions = $publicFunctions;
        $this->documentServices = $documentServices;
        $this->incidentServices = $incidentServices;
        $this->policyServices = $policyServices;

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

        $fileTypes = $this->publicFunctions->getFileTypes();

        $pageTitle = $request['pageTitle'] ?? "Compliance";
        $pageDescription = "Upload onboarding documents, add company documents, manage SOPs, and track safety incidents.";

        // Departments
        $departments = Department::orderBy('name')->get();
        $groupedDepartments = $this->formatValuesForSelect($departments);

        // Positions
        $positions = Position::orderBy('name')->get();
        $groupedPositions = $this->formatValuesForSelect($positions);

        // Regions
        $regions = Region::orderBy('name')->get();
        $groupedRegions = $this->formatValuesForSelect($regions);


        $documentStatuses = $this->documentServices->getStatuses();
        $incidentStatuses = $this->incidentServices->getStatuses();
        $incidentTypes = $this->incidentServices->getTypes();

        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);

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

        $routeDeleteAttachment = route("attachment.destroy", ["attachment_id"]);
        return view('pages.compliance.index',
            compact(
                'pageTitle',
                'pageDescription',
                'fileTypes',
                'groupedRegions',
                'groupedDepartments',
                'groupedPositions',
                'documentStatuses',
                'incidentStatuses',
                'incidentTypes',
                'employees',
                'isAdmin',
                'routeDeleteAttachment',
            )
        );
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

    public function policyList(){
        $pageTitle = "SOP's";
        $pageDescription = "Review and acknowledge department-specific Standard Operating Procedures. Stay compliant with required process documentation and signatures.";
        return view('pages.policy.index',
            compact('pageTitle', 'pageDescription',

            )
        );
    }

    /**
     * Fetch users data for DataTable.
     *
     * @param Request $request
     * @return mixed
     */
    public function getDocumentsAjaxData($type, Request $request)
    {
        return $this->documentServices->getAjaxData($type, $request);
    }

    public function safetyIncidentList(Request $request){

        $fileTypes = $this->publicFunctions->getFileTypes();

        $pageTitle = $request['pageTitle'] ?? "Safety Incidents";
        $pageDescription = "View your  safety incident reports";

        // Departments
        $departments = Department::orderBy('name')->get();
        $groupedDepartments = $this->formatValuesForSelect($departments);

        // Positions
        $positions = Position::orderBy('name')->get();
        $groupedPositions = $this->formatValuesForSelect($positions);

        // Regions
        $regions = Region::orderBy('name')->get();
        $groupedRegions = $this->formatValuesForSelect($regions);


        //$documentStatuses = $this->documentServices->getStatuses();
        $incidentStatuses = $this->incidentServices->getStatuses();
        $incidentTypes = $this->incidentServices->getTypes();

        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);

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

        $routeDeleteAttachment = route("attachment.destroy", ["attachment_id"]);
        return view('pages.compliance.safety-incidents.index',
            compact(
                'pageTitle',
                'pageDescription',
                'fileTypes',
                'groupedRegions',
                'groupedDepartments',
                'groupedPositions',
                'incidentStatuses',
                'incidentTypes',
                'employees',
                'isAdmin',
                'routeDeleteAttachment',
            )
        );
    }

    /**
     * Fetch users data for DataTable.
     *
     * @param Request $request
     * @return mixed
     */
    public function getSafetyIncidentAjaxData(Request $request)
    {
        return $this->incidentServices->getAjaxData($request);
    }

    /**
     * Fetch users data for DataTable.
     *
     * @param Request $request
     * @return mixed
     */
    public function getPolicyAjaxData(Request $request)
    {
        return $this->policyServices->getAjaxData($request);
    }

    /**
     * Save or update region data for DataTable via AJAX.
     *
     * @param Request $request
     * @return mixed
     */
    public function saveSafetyIncidentAjaxData(Request $request): mixed
    {
        return $this->incidentServices->saveAjaxData($request);
    }

    /**
     * Save or update region data for DataTable via AJAX.
     *
     * @param Request $request
     * @return mixed
     */
    public function savePolicyAjaxData(Request $request): mixed
    {
        return $this->policyServices->saveAjaxData($request);
    }

    /**
     * Save or update region data for DataTable via AJAX.
     *
     * @param Request $request
     * @return mixed
     */
    public function saveDocumentsAjaxData(Request $request): mixed
    {
        return $this->documentServices->saveAjaxData($request);
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create($type, Request $request): View
    {
        $routeBackToList = route($this->routeName . '.list');
        $fileTypes = $this->publicFunctions->getFileTypes();

        $pageTitle = $request['pageTitle'] ?? "Create new Document";
        $groupedRegions = $this->documentServices->getRegions();
        $documentStatuses = $this->documentServices->getStatuses();

        $routeDeleteAttachment = route("attachment.destroy", ["attachment_id"]);


        $formAction = $request['formAction'];
        $formActionType = $type;
        $isUpdate = false;
        $row = null;
        if($formAction == 'edit' && $request['row_id']){
            $isUpdate = true;
            $row = $this->documentServices->getRowById($request['row_id'], 'uuid');
        }


        return view('pages.compliance.documents.create',
            compact(
                'pageTitle',
                'row',
                'fileTypes',
                'groupedRegions',
                'documentStatuses',
                'routeBackToList',
                'routeDeleteAttachment',
                'formActionType',
                'isUpdate',
            )
        );
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function safetyIncidentCreate(Request $request): View
    {
        $routeBackToList = route($this->routeName . '.list');
        $fileTypes = $this->publicFunctions->getFileTypes();

        $pageTitle = $request['pageTitle'] ?? "Report an incident";
        $groupedRegions = $this->incidentServices->getRegions();
        $incidentsStatuses = $this->incidentServices->getStatuses();
        $incidentTypes = $this->incidentServices->getTypes();
        $routeDeleteAttachment = route("attachment.destroy", ["attachment_id"]);


        $formAction = $request['formAction'];
        $isUpdate = false;
        $row = null;
        if($formAction == 'edit' && $request['row_id']){
            $isUpdate = true;
            $row = $this->incidentServices->getRowById($request['row_id'], 'uuid');
        }

        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);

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


        return view('pages.compliance.safety-incidents.create',
            compact(
                'pageTitle',
                'row',
                'fileTypes',
                'groupedRegions',
                'incidentsStatuses',
                'employees',
                'routeDeleteAttachment',
                'incidentTypes',
                'routeBackToList',
                'isUpdate',
            )
        );
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function policyCreate(Request $request): View
    {
        $routeBackToList = route($this->routeName . '.list');
        $fileTypes = $this->publicFunctions->getFileTypes();

        $pageTitle = $request['pageTitle'] ?? "Upload New";
        // Departments
        $departments = Department::orderBy('name')->get();
        $groupedDepartments = $this->formatValuesForSelect($departments);

        // Positions
        $positions = Position::orderBy('name')->get();
        $groupedPositions = $this->formatValuesForSelect($positions);

        // Regions
        $regions = Region::orderBy('name')->get();
        $groupedRegions = $this->formatValuesForSelect($regions);

        $routeDeleteAttachment = route("attachment.destroy", ["attachment_id"]);

        $formAction = $request['formAction'];
        $isUpdate = false;
        $row = null;
        if($formAction == 'edit' && $request['row_id']){
            $isUpdate = true;
            $row = $this->policyServices->getRowById($request['row_id']);
        }

        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);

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


        return view('pages.compliance.policy.create',
            compact(
                'pageTitle',
                'row',
                'fileTypes',
                'groupedDepartments',
                'groupedPositions',
                'groupedRegions',
                'employees',
                'routeDeleteAttachment',
                'routeBackToList',
                'isUpdate',
            )
        );
    }



    /**
     * Show the form for editing the specified resource.
     *
     * @param $uuid
     * @return View
     */
    public function edit($uuid, $type, Request $request): View
    {

        $request['formAction'] = 'edit';
        $request['pageTitle'] = 'Edit document';
        $request['row_id'] = $uuid;
        return $this->create($type, $request);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param $uuid
     * @return View
     */
    public function safetyIncidentEdit($uuid, Request $request): View
    {

        $request['formAction'] = 'edit';
        $request['pageTitle'] = 'Edit document';
        $request['row_id'] = $uuid;
        return $this->safetyIncidentCreate($request);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param $uuid
     * @return View
     */
    public function policyEdit($uuid, Request $request): View
    {

        $request['formAction'] = 'edit';
        $request['pageTitle'] = 'Edit Policy';
        $request['row_id'] = $uuid;
        return $this->policyCreate($request);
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
        return $this->documentServices->destroy($uuid, $request);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param string $uuid
     * @param Request $request
     * @return JsonResponse|RedirectResponse
     */
    public function safetyIncidentDestroy($uuid, Request $request)
    {
        return $this->incidentServices->destroy($uuid, $request);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param string $uuid
     * @param Request $request
     * @return JsonResponse|RedirectResponse
     */
    public function policyDestroy($uuid, Request $request)
    {
        return $this->policyServices->destroy($uuid, $request);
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
        return $this->documentServices->archive($uuid, $request);
    }

    /**
     * archive the specified resource from storage.
     *
     * @param string $uuid
     * @param Request $request
     * @return JsonResponse|RedirectResponse
     */
    public function saveSafetyIncidentArchive($uuid, Request $request)
    {
        return $this->incidentServices->archive($uuid, $request);
    }


    /**
     * approve the specified resource.
     *
     * @param string $uuid
     * @param Request $request
     * @return JsonResponse|RedirectResponse
     */
    public function saveSafetyIncidentApprove($uuid, Request $request)
    {
        return $this->incidentServices->approve($uuid, $request);
    }

    public function viewSigned($uuid, Request $request){
        $viewPage = "pages.{$this->viewName}.documents.signed-list";
        $goBackPage = route("{$this->routeName}.list");
        $statuses = $this->documentServices->getSignedStatuses();
        $documentStatuses = $this->documentServices->getStatuses();
        $row = $this->documentServices->getRowById($uuid, 'uuid');
        // The getEmployeesByDocument() method already loads user + signedDocuments for the given document
        $employees = $this->employeeServices
            ->getEmployeesByDocument($row->id)
            ->whereIn('status', [1,2])
            ->orderBy('employment_id')
            ->get();

        $regions = $row->regions ?? collect([]);  // Using collect([]) instead of compact([]) for an empty collection
        $filterRegions = $regions && $regions->count() > 1
            ? $regions
            : ($regions->count() == 1 ? collect([]) : Region::orderBy('name')->get());


        return view($viewPage,
            compact(
                'statuses',
                'documentStatuses',
                'row',
                'employees',
                'goBackPage',
                'regions',
                'filterRegions',
            )
        );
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
        return $this->documentServices->reminder($uuid, $employee_id, $request);
    }

    public function viewReport($uuid, Request $request){
        $viewPage = "pages.{$this->viewName}.safety-incidents.view-report";
        $goBackPage = route("{$this->routeName}.list");
        $statuses = $this->incidentServices->getStatuses();
        $row = $this->incidentServices->getRowById($request['row_id'], 'uuid');


        return view($viewPage,
            compact(
                'row',
                'statuses',
                'goBackPage',
            )
        );
    }

}
