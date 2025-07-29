@extends('layouts.app')
@section('main-content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fs-17 fw-semi-bold">{{ $pageTitle }}</h2>
            <h3 class="fs-14 fw-normal mb-0">{{ $pageDescription ?? 'Page description goes here...' }}</h3>
        </div>
    </div>
    @php
        $settings = [
            'payroll' => [
                'permission' => 'settings-payroll',
                'route' => 'settings.payroll',
                'title' => 'Payroll',
                'icon' => 'fa-money-bill',
                'tabs' => [
                    [
                        'permission' => 'classification-list',
                        'tab' => 'classifications',
                        'title' => 'Classifications',
                        'description' => 'Employee contract types (permanent, temporary, contractor, etc.)',
                    ],
                    [
                        'permission' => 'cost-center-list',
                        'tab' => 'cost-center',
                        'title' => 'Cost centers',
                        'description' => 'Departments/units for allocating payroll expenses',
                    ],
                    [
                        'permission' => 'leave-type-list',
                        'tab' => 'leave',
                        'title' => 'Leave Categories',
                        'description' => 'Types of time off (annual, sick, parental, etc.)',
                    ],
                    [
                        'permission' => 'expense-category-list',
                        'tab' => 'expense-category',
                        'title' => 'Expense categories',
                        'description' => 'Reimbursable expense types (travel, meals, equipment)',
                    ],
                    [
                        'permission' => 'bank-list',
                        'tab' => 'banks',
                        'title' => 'Bank/other institutions name',
                        'description' => 'Financial institutions for salary payments and deductions',
                    ],
                    [
                        'permission' => 'termination-type-list',
                        'tab' => 'termination-type',
                        'title' => 'Termination Categories',
                        'description' => 'Reasons for employment ending (resignation, retirement, etc.)',
                    ],
                ],
            ],
            'general' => [
                'permission' => 'settings-general',
                'route' => 'settings.general',
                'title' => 'General',
                'icon' => 'fa-gear',
                'tabs' => [
                    [
                        'permission' => 'region-list',
                        'tab' => 'region',
                        'title' => 'Region/Offices',
                        'description' => 'Physical locations or geographic areas where ENTTEC operates',
                    ],
                    [
                        'permission' => 'department-list',
                        'tab' => 'department',
                        'title' => 'Departments',
                        'description' => 'Organizational divisions or teams (HR, Finance, Marketing, etc.)',
                    ],
                    [
                        'permission' => 'position-list',
                        'tab' => 'position',
                        'title' => 'Positions/Designations',
                        'description' => 'Job titles and roles within the organization',
                    ],
                    [
                        'permission' => 'shift-list',
                        'tab' => 'shift',
                        'title' => 'Time & Shifts',
                        'description' => 'Work schedules, shift patterns, and standard working hours',
                    ],
                    [
                        'permission' => 'leave-holiday-list',
                        'tab' => 'holiday',
                        'title' => 'Public holidays',
                        'description' => 'Official holidays when the company is closed for all regions',
                    ],
                ],
            ],
             'template' => [
                'permission' => 'settings-templates',
                'route' => 'template.list',
                'title' => 'Templates',
                'icon' => 'fa-folder-plus',
                'tabs' => [
                    [
                        'permission' => 'template-list',
                        'tab' => 'overview',
                        'title' => 'Surveys',
                        'description' => 'Pre-built templates for surveys, newsletters, and others',
                    ],
                    [
                        'permission' => 'template-list',
                        'tab' => 'employee',
                        'title' => 'Create employee settings',
                        'description' => 'Customize employee form fields (required, optional, hidden)',
                    ],
                ],
             ],
             'users-roles' => [
                'permission' => 'settings-users-roles',
                'route' => 'settings.users.roles',
                'title' => 'Users & Roles',
                'icon' => 'fa-users-gear',
                'tabs' => [
                    [
                        'permission' => 'user-list',
                        'tab' => 'user',
                        'title' => 'User management',
                        'description' => 'Add, edit, or remove system users and their access permissions',
                    ],
                    [
                        'permission' => 'role-list',
                        'tab' => 'role',
                        'title' => 'Role management',
                        'description' => 'Define permission groups and access levels for different user types',
                    ],
                ],
             ],
        ];
    @endphp

    @foreach ($settings as $setting)
        @can($setting['permission'])
            <a href="{{ route($setting['route']) }}">
                <div class="d-flex align-items-center gap-2">
                    <span class="fa {{ $setting['icon'] }} fs-20 text-primary"></span>
                    <h5 class="card-title">{{ $setting['title'] }}</h5>
                </div>
            </a>

            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 mt-0 mb-5">
                @foreach ($setting['tabs'] as $tab)
                    @can($tab['permission'])
                        <a href="{{ route($tab['route'] ?? $setting['route']) }}" data-tab="#{{ $tab['tab'] }}" class="col">
                            <div class="card shadow h-100">
                                <div class="card-body">
                                    <h5 class="card-title">{{ $tab['title'] }}</h5>
                                    <p class="card-text text-muted">{{ $tab['description'] }}</p>
                                </div>
                            </div>
                        </a>
                    @endcan
                @endforeach
            </div>
        @endcan
    @endforeach

@endsection
@section('custom-scripts-tail')
    <script>

        document.addEventListener('DOMContentLoaded', function () {
            jQuery(document).ready(function ($) {
                $(document).on('click', '.col[data-tab]', function (){
                    setCookie('lastActiveTab', $(this).data('tab'), 1);
                });
            });
        });
    </script>
@endsection
