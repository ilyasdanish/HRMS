<?php

namespace App\Http\Controllers;

use App\Http\Services\PublicFunctions;
use App\Http\Services\SettingServices;
use App\Models\Department;
use App\Models\Region;
use Auth;
use Illuminate\Http\Request;


class SettingsController extends Controller
{
    const PERMISSION_NAME = 'settings';
    const ROUTE_NAME = 'settings';
    const VIEW_NAME = 'settings';
    const PAYROLL_PERMISSION = self::PERMISSION_NAME . '-payroll';
    const RECRUITMENT_PERMISSION = self::PERMISSION_NAME . '-recruitment';
    const GENERAL_PERMISSION = self::PERMISSION_NAME . '-general';
    const TEMPLATES_PERMISSION = self::PERMISSION_NAME . '-templates';
    const NOTIFICATION_PERMISSION = self::PERMISSION_NAME . '-notifications';
    const USERS_PERMISSION = self::PERMISSION_NAME . '-users-roles';

    /**
     * @var SettingServices
     */
    protected SettingServices $settingServices;

    protected PublicFunctions $publicFunctions;

    function __construct(SettingServices $settingServices, PublicFunctions $publicFunctions)
    {
       $this->middleware('auth');
       $this->middleware('permission:' .
           self::PAYROLL_PERMISSION . '|' .
           self::RECRUITMENT_PERMISSION . '|' .
           self::GENERAL_PERMISSION . '|' .
           self::TEMPLATES_PERMISSION . '|' .
           self::NOTIFICATION_PERMISSION . '|' .
           self::USERS_PERMISSION,
           ['only' => ['index']]);

        $this->middleware('permission:' . self::USERS_PERMISSION, ['only' => ['usersAndRoles']]);

        $this->settingServices = $settingServices;
        $this->publicFunctions = $publicFunctions;
    }

    public function index(Request $request)
    {
        $pageTitle = "Settings";
        $pageDescription = "Control all HR portal variables. For custom updates or technical tweaks, contact Ilyas (our wizard developer at iyaqoob@enttec.com) directly.";
        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);
        return view("pages.settings.index",
            compact(

                'pageTitle',
                'isAdmin',
                'pageDescription',
            )
        );
    }

    public function usersAndRoles(Request $request)
    {
        $pageTitle = "Users & Roles";
        $pageDescription = "Control all HR portal variables. For custom updates or technical tweaks, contact Ilyas (our wizard developer at iyaqoob@enttec.com) directly.";
        $regions = Region::all();
        $nav = $this->settingServices->settingNav('users');
        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);
        return view("pages.settings.user-roles",
            compact(

                'pageTitle',
                'pageDescription',
                'regions',
                'isAdmin',
                'nav'
            )
        );
    }

    public function general(Request $request)
    {
        $pageTitle = "General";
        $pageDescription = "Control all HR portal variables. For custom updates or technical tweaks, contact Ilyas (our wizard developer at iyaqoob@enttec.com) directly..";
        $regions = Region::all();
        $nav = $this->settingServices->settingNav('general');
        $timezones = $this->publicFunctions->getTimeZones();

        $departments = Department::orderBy('name')->get();
        $groupedDepartments = $this->publicFunctions->formatValuesForSelect($departments);
        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);
        $type= '';
        return view("pages.settings.general",
            compact(

                'pageTitle',
                'pageDescription',
                'regions',
                'timezones',
                'isAdmin',
                'groupedDepartments',
                'nav',
                'type'
            )
        );
    }
    public function payroll(Request $request)
    {
        $pageTitle = "Payroll";
        $pageDescription = "Control all HR portal variables. For custom updates or technical tweaks, contact Ilyas (our wizard developer at iyaqoob@enttec.com) directly.";
        $regions = Region::all();
        $nav = $this->settingServices->settingNav('payroll');

        $departments = Department::orderBy('name')->get();
        $groupedDepartments = $this->publicFunctions->formatValuesForSelect($departments);
        $isAdmin = $this->publicFunctions->isSuperAdminAuthentic($request);
        return view("pages.settings.payroll",
            compact(
                'pageTitle',
                'pageDescription',
                'regions',
                'isAdmin',
                'groupedDepartments',
                'nav'
            )
        );
    }

    public function templates()
    {
       return view('pages.settings.templates');
    }

    public function regions()
    {
        return view('pages.settings.index');
    }
}
