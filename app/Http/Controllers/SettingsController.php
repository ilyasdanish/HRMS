<?php

namespace App\Http\Controllers;

use App\Http\Services\PublicFunctions;
use App\Http\Services\SettingServices;
use App\Models\Department;
use App\Models\Region;
use Auth;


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

    public function index()
    {
        $pageTitle = "Settings";
        $pageDescription = "Page description...";
        return view("pages.settings.index",
            compact(

                'pageTitle',
                'pageDescription',
            )
        );
    }

    public function usersAndRoles()
    {
        $pageTitle = "Users & Roles";
        $pageDescription = "Page description...";
        $regions = Region::all();
        $nav = $this->settingServices->settingNav('users');
        return view("pages.settings.user-roles",
            compact(

                'pageTitle',
                'pageDescription',
                'regions',
                'nav'
            )
        );
    }

    public function general()
    {
        $pageTitle = "General";
        $pageDescription = "Page description...";
        $regions = Region::all();
        $nav = $this->settingServices->settingNav('general');
        $timezones = $this->publicFunctions->getTimeZones();

        $departments = Department::orderBy('name')->get();
        $groupedDepartments = $this->publicFunctions->formatValuesForSelect($departments);

        return view("pages.settings.general",
            compact(

                'pageTitle',
                'pageDescription',
                'regions',
                'timezones',
                'groupedDepartments',
                'nav'
            )
        );
    }

    public function payroll()
    {
        $pageTitle = "Payroll";
        $pageDescription = "Page description...";
        $regions = Region::all();
        $nav = $this->settingServices->settingNav('payroll');

        $departments = Department::orderBy('name')->get();
        $groupedDepartments = $this->publicFunctions->formatValuesForSelect($departments);

        return view("pages.settings.payroll",
            compact(
                'pageTitle',
                'pageDescription',
                'regions',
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
