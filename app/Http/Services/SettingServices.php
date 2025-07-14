<?php

namespace App\Http\Services;



use App\Models\Attachments;
use App\Models\Documents;
use App\Models\Region;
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

class SettingServices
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

    public function settingNav($activeNav = ''){
        $nav = [];
        $user = auth()->user();
        if($user->can(self::PAYROLL_PERMISSION)){
            $nav[] = ['link' => route('settings.payroll'), 'name' => 'Payroll', 'icon' => 'money-bill', 'active' => $activeNav == 'payroll'];
        }
        if($user->can(self::RECRUITMENT_PERMISSION)){
            $nav[] = ['link' => '#', 'name' => 'Recruitment', 'icon' => 'search', 'active' => $activeNav == 'recruitment'];
        }

        if($user->can(self::GENERAL_PERMISSION)){
            $nav[] = ['link' => route('settings.general'), 'name' => 'General', 'icon' => 'gear', 'active' => $activeNav == 'general'];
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

}
