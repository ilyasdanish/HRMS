<?php

namespace App\Http\Controllers;

use App\Http\Services\DocumentServices;
use App\Http\Services\EmployeeServices;
use App\Http\Services\IncidentServices;
use App\Http\Services\PublicFunctions;
use App\Models\Employee;
use App\Models\Region;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class CompanyDocumentsController extends Controller
{

    const ROUTE_NAME = 'company.document';
    const VIEW_NAME = 'classifications';
    const DOCUMENT_PERMISSION_NAME = 'document';
    const LIST_PERMISSION = self::DOCUMENT_PERMISSION_NAME . '-list';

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

        $pageTitle = $request['pageTitle'] ?? "Company Documents";
        $pageDescription = "Access essential company policies, procedures, and resources. Browse the employee directory and organizational chart to stay connected with your colleagues.";

        $documents = $this->documentServices->getCompanyDocuments();
        return view('pages.compliance.company-documents',
            compact(
                'pageTitle',
                'pageDescription',
                'documents'
            )
        );
    }

}
