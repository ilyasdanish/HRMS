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

class EmployeeDirectoryController extends Controller
{


    /**
     * @var EmployeeServices
     */
    protected EmployeeServices $employeeServices;

    /**
     * @var PublicFunctions
     */
    protected PublicFunctions $publicFunctions;



    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    function __construct(
        EmployeeServices $employeeServices,
        PublicFunctions $publicFunctions)
    {
        $this->middleware('auth');

        $this->employeeServices = $employeeServices;
        $this->publicFunctions = $publicFunctions;
    }


    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request): View
    {
        $pageTitle = $request['pageTitle'] ?? "Company Documents";
        $pageDescription = "Access essential company policies, procedures, and resources. Browse the employee directory and organizational chart to stay connected with your colleagues.";

        $employees = $this->employeeServices->getAllActiveEmployees();
        $chartNodes = '';//$this->employeeServices->buildOrgChartData();
        //$orgChartData  = $this->employeeServices->buildGoogleChartOrgChartData();
        $orgChartData  = ''; //$this->employeeServices->buildOrgTreantChartData();
        return view('pages.employees.directory.index',
            compact(
                'pageTitle',
                'pageDescription',
                'employees',
                'chartNodes',
                'orgChartData'
            )
        );
    }

}
