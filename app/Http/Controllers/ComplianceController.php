<?php

namespace App\Http\Controllers;

use App\Http\Services\DocumentServices;
use App\Http\Services\EmployeeServices;
use App\Http\Services\PublicFunctions;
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
     * Display a listing of the resource.
     *
     * @return Response
     */
    function __construct(
        DocumentServices $documentServices,
        EmployeeServices $employeeServices,
        PublicFunctions $publicFunctions)
    {
        $this->middleware('auth');
        $this->middleware('permission:' .
            self::LIST_PERMISSION . '|' .
            self::LIST_ONBOARDING_PERMISSION . '|' .
            self::ADD_PERMISSION . '|' .
            self::ADD_ONBOARDING_PERMISSION . '|' .
            self::EDIT_PERMISSION . '|' .
            self::EDIT_ONBOARDING_PERMISSION . '|' .
            self::DELETE_ONBOARDING_PERMISSION . '|' .
            self::DELETE_PERMISSION,
            ['only' => ['index', 'show', 'getAjaxData']]);

        $this->middleware('permission:' . self::ADD_PERMISSION, ['only' => ['create', 'saveAjaxData', 'store']]);
        $this->middleware('permission:' . self::EDIT_PERMISSION, ['only' => ['edit', 'update']]);
        $this->middleware('permission:' . self::DELETE_PERMISSION, ['only' => ['destroy', 'destroySafetyIncidents']]);

        $this->employeeServices = $employeeServices;
        $this->publicFunctions = $publicFunctions;
        $this->documentServices = $documentServices;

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
        $pageDescription = "Keep onboarding documents up-to-date and monitor employee signature compliance.";
        $groupedRegions = $this->documentServices->getRegions();
        $documentStatuses = $this->documentServices->getStatuses();

        $routeDeleteAttachment = route("attachment.destroy", ["attachment_id"]);
        return view('pages.compliance.index',
            compact(
                'pageTitle',
                'pageDescription',
                'fileTypes',
                'groupedRegions',
                'documentStatuses',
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
    public function getDocumentsAjaxData($type, Request $request)
    {
        return $this->documentServices->getAjaxData($type, $request);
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
                'routeDeleteAttachment',
                'formActionType',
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
    public function archive($uuid, Request $request)
    {
        return $this->documentServices->archive($uuid, $request);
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

}
