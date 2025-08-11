<?php

namespace App\Http\Services;

class MenuService
{
    public function getMenuItems()
    {
        return [
            [
                'icon' => 'fa-house-chimney',
                'title' => 'Dashboard',
                'link_route' => 'dashboard.home',
                'dashboard' => 'manager',
            ],
            [
                'icon' => 'fa-house-chimney',
                'title' => 'Dashboard',
                'link_route' => 'dashboard.employee',
                'dashboard' => 'employee',
            ],

            [
                'icon' => 'fa-users',
                'title' => 'Employee Manager',
                'dashboard' => 'manager',
                'children' => [
                    [
                        'icon' => 'fa-heart',
                        'title' => 'People',
                        'link_route' => 'employee.list',
                        'capability' => 'employee-list',
                    ],
                    [
                        'icon' => 'fa-thumbs-up',
                        'title' => 'Engagement',
                        'link_route' => 'engagement.list',
                        'capability' => 'engagement-list',
                    ],

//                    [
//                        'icon' => 'fa-credit-card',
//                        'title' => 'Payroll',
//                        'link_route' => 'payroll.list',
//                        'capability' => 'payroll-generate-salary-list',
//                        'children' => [
//                            [
//                                'title' => 'Salary advance',
//                                'link_route' => 'payroll.salary.advance.list',
//                                'capability' => 'payroll-salary-advance-list',
//                            ],
//                            [
//                                'title' => 'Generate Salary',
//                                'link_route' => 'payroll.list',
//                                'capability' => 'payroll-generate-salary-list',
//                            ],
//                            [
//                                'title' => 'My Salaries',
//                                'link_route' => 'payroll.view.salaries',
//                                'capability' => 'payroll-employee-salary-list',
//                            ],
//                            [
//                                'title' => 'Payroll Items',
//                                'link_route' => 'payroll.items.list',
//                                'capability' => 'payroll-items-list',
//                            ],
//                            // Add other child items here...
//                        ],
//                    ],
                        [
                            'icon' => 'fa-clock',
                            'title' => 'Attendance',
                            'link_route' => 'attendance.list',
                            'capability' => 'attendance-list',
                            'children' => [
                                [
                                    'title' => 'Monthly attendance',
                                    'link_route' => 'attendances.monthly.create',
                                    'capability' => 'attendance-monthly-create',
                                ],
                                // Add other child items here...
                            ],
                        ],
                        [
                            'icon' => 'fa-paper-plane',
                            'title' => 'Leave',
                            'link_route' => 'leave.list',
                            'capability' => 'leave-list',
                            'children' => [
                                [
                                    'title' => 'Holiday',
                                    'link_route' => 'holiday.list',
                                    'capability' => 'leave-holiday-list',
                                ],
                                // Add other child items here...
                            ],
                        ],
                        [
                        'icon' => 'fa-credit-card',
                        'title' => 'Payroll',
                        'link_route' => 'payroll.home',
                        'regions' => ['AE', 'UAE'],
                        'capability' => [
                            'payroll-salary-advance-list-other',
                            'payroll-items-list',
                            'expenses-list-other',
                            'payroll-generate-salary-list'
                        ],
                        'children' => [
                            [
                                'title' => 'Salary advance',
                                'link_route' => 'payroll.salary.advance.list',
                                'capability' => 'payroll-salary-advance-list',
                            ],
                            [
                                'title' => 'Generate Salary',
                                'link_route' => 'payroll.list',
                                'capability' => 'payroll-generate-salary-list',
                            ],
                            [
                                'title' => 'Payroll Items',
                                'link_route' => 'payroll.items.list',
                                'capability' => 'payroll-items-list',
                            ],
                            [
                                'title' => 'Payroll Expenses',
                                'link_route' => 'expenses.list',
                                'capability' => 'expenses-list',
                            ],
                            // Add other child items here...
                        ],
                    ],

                    [
                        'icon' => 'fa-file-pen',
                        'title' => 'Compliance',
                        'link_route' => 'compliance.list',
                        'capability' => 'compliance-list',
                    ],
                    [
                        'icon' => 'fa-list-check',
                        'title' => 'Performance',
                        'link_route' => 'performances.home',
                        'capability' => ['performance-activity-list', 'performance-activity-rating'],
                    ],
                    [
                        'icon' => 'fa-industry',
                        'title' => 'Reports',
                        'capability' => 'reports-list',
                        'children' => [
                            [
                                'title' => 'Attendance report',
                                'link_route' => 'reports.daily.present',
                                //'capability' => '',
                            ],
                            [
                                'title' => 'Leave report',
                                'link_route' => 'reports.leave',
                                //'capability' => '',
                            ],
                            [
                                'title' => 'Employee reports',
                                'link_route' => 'reports.employee',
                                //'capability' => '',
                            ],
                            [
                                'title' => 'Payroll',
                                'link_route' => 'reports.payroll',
                                // 'capability' => '',
                            ],
                            // Add other child items here...
                        ],
                    ],
                    [
                        'icon' => 'fa-magnifying-glass',
                        'title' => 'Recruitment',
//                        'link_route' => 'employee.list',
                        'capability' => 'recruitment-list',
                    ],
                    [
                        'icon' => 'fa-user-plus',
                        'title' => 'Development',
//                        'link_route' => 'employee.list',
                        'capability' => 'development-list',
                    ],
                    [
                        'icon' => 'fa-gear',
                        'title' => 'Settings',
                        'link_route' => 'settings.home',
                        'capability' => [
                            'settings-payroll',
                            'settings-users-roles',
                            'settings-recruitment',
                            'settings-general',
                            'settings-templates',
                        ],
                        'children' => [
                            [
                                'title' => 'Banks',
                                'link_route' => 'bank.list',
                                'capability' => 'bank-list',
                            ],
                            [
                                'title' => 'Departments',
                                'link_route' => 'department.list',
                                'capability' => 'department-list',
                            ],
                            [
                                'title' => 'Designation',
                                'link_route' => 'position.list',
                                'capability' => 'position-list',
                            ],
                            [
                                'title' => 'Leave Types',
                                'link_route' => 'leave.type.list',
                                'capability' => 'leave-type-list',
                            ],
                            [
                                'title' => 'Termination Types',
                                'link_route' => 'termination.type.list',
                                'capability' => 'termination-type-list',
                            ],
                            [
                                'title' => 'Times & Shifts',
                                'link_route' => 'shift.list',
                                'capability' => 'shift-list',
                            ],
                            [
                                'title' => 'Regions',
                                'link_route' => 'region.list',
                                'capability' => 'region-list',
                            ],
                            [
                                'title' => 'Manage Users',
                                'link_route' => 'users.index',
                                'capability' => 'user-list',
                            ],
                            [
                                'title' => 'Manage Roles',
                                'link_route' => 'roles.index',
                                'capability' => 'role-list',
                            ],

                            // Add other child items here...
                        ],
                    ],

//                    [
//                        'title' => 'Promotions',
//                        'link_route' => 'employee.promotions.list',
//                        'capability' => 'promotion-list',
//                    ],
//                    [
//                        'title' => 'Demotions',
//                        'link_route' => 'employee.demotions.list',
//                        'capability' => 'demotion-list',
//                    ],
//                    [
//                        'title' => 'Terminations',
//                        'link_route' => 'employee.terminations.list',
//                        'capability' => 'termination-list',
//                    ],
//                    [
//                        'title' => 'Resignations',
//                        'link_route' => 'employee.resignation.list',
//                        'capability' => 'resignation-list-other',
//                    ],
//                    [
//                        'title' => 'Changes',
//                        'link_route' => 'employee.changes.approval.list',
//                        'capability' => 'employee-changes-approve',
//                    ],
                    // Add other child items here...
                ],
            ],
            [
                'icon' => 'fa-address-book',
                'title' => 'My HR Hub',
                'dashboard' => 'employee',
                'children' => [
                    [
                        'icon' => 'fa-hand-holding-heart',
                        'title' => 'My onboarding',
                        'link_route' => 'onboarding.home',
                    ],
                    [
                        'icon' => 'fa-user',
                        'title' => 'My profile',
                        'link_route' => 'employee.profile',
                    ],
                    [
                        'icon' => 'fa-clock',
                        'title' => 'Attendance',
                        'link_route' => 'attendance.list',
                        'capability' => 'attendance-list',
                        'children' => [
                            [
                                'title' => 'Monthly attendance',
                                'link_route' => 'attendances.monthly.create',
                                'capability' => 'attendance-monthly-create',
                            ],
                            // Add other child items here...
                        ],
                    ],

                    [
                        'icon' => 'fa-paper-plane',
                        'title' => 'Leave',
                        'link_route' => 'leave.list',
                        'capability' => 'leave-list',
                        'children' => [
                            [
                                'title' => 'Holiday',
                                'link_route' => 'holiday.list',
                                'capability' => 'leave-holiday-list',
                            ],
                            // Add other child items here...
                        ],
                    ],
                    [
                        'icon' => 'fa-money-bill',
                        'title' => 'Remuneration',
                        'link_route' => 'payroll.view.salaries',
                        'regions' => ['AE', 'UAE'],
                        'capability' => 'payroll-employee-salary-list',
                    ],
                    [
                        'icon' => 'fa-receipt',
                        'title' => 'Expenses',
                        'link_route' => 'expenses',
                        'regions' => ['AE', 'UAE'],
                        'capability' => 'expenses-list',
                    ],
                    [
                        'icon' => 'fa-list-check',
                        'title' => 'Performance',
                        'link_route' => 'performances.home',
                        'capability' => ['performance-activity-own-list', 'performance-activity-submit'],
                    ],
                    [
                        'icon' => 'fa-lightbulb',
                        'title' => 'Development',
                    ],
                ],

            ],
            [
                'icon' => 'fa-heart',
                'title' => 'Policy & Compliance',
                'dashboard' => 'employee',
                'children' => [
                    [
                        'icon' => 'fa-file',
                        'title' => 'Company documents',
                        'link_route' => 'company.document.list',
                    ],
                    [
                        'icon' => 'fa-file-alt',
                        'title' => 'Policy/SOP\'s',
                        'link_route' => 'policy.list',
                    ],
                    [
                        'icon' => 'fa-user-injured',
                        'title' => 'Safety Incidents',
                        'link_route' => 'safety.incident.list',
                    ],
                ],
            ],

            // Add other main menu items here...
        ];
    }
}
