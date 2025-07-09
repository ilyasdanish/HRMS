<?php

namespace App\Http\Controllers;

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

    function __construct()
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
    }

    protected function settingNav($activeNav = ''){
        $nav = [];
        $user = auth()->user();
        if($user->can(self::PAYROLL_PERMISSION)){
            $nav[] = ['link' => route('payroll.list'), 'name' => 'Payroll', 'icon' => 'money-bill', 'active' => $activeNav == 'payroll'];
        }
        if($user->can(self::RECRUITMENT_PERMISSION)){
            $nav[] = ['link' => '#', 'name' => 'Recruitment', 'icon' => 'search', 'active' => $activeNav == 'recruitment'];
        }

        if($user->can(self::GENERAL_PERMISSION)){
            $nav[] = ['link' => '#', 'name' => 'General', 'icon' => 'gear', 'active' => $activeNav == 'general'];
        }

        if($user->can(self::TEMPLATES_PERMISSION)){
            $nav[] = ['link' => route('template.list'), 'name' => 'Templates', 'icon' => 'folder-plus', 'active' => $activeNav == 'templates'];
        }

        if($user->can(self::NOTIFICATION_PERMISSION)){
            $nav[] = ['link' => '#', 'name' => 'Notifications', 'icon' => 'bell', 'active' => $activeNav == 'notifications'];
        }

        if($user->can(self::USERS_PERMISSION)){
            $nav[] = ['link' => route('settings.users.roles'), 'name' => 'Users and roles', 'icon' => 'users-gear', 'active' => $activeNav == 'users'];
        }

        return $nav;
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
        $nav = $this->settingNav('users');
        return view("pages.settings.user-roles",
            compact(

                'pageTitle',
                'pageDescription',
                'regions',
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
