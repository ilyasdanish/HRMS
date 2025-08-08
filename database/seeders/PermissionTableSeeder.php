<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            // Role
            ['name' => 'role-list', 'title' => 'View Roles ', 'group_name' => 'Role'],
            ['name' => 'role-create', 'title' => 'Create Role', 'group_name' => 'Role'],
            ['name' => 'role-edit', 'title' => 'Edit Role', 'group_name' => 'Role'],
            ['name' => 'role-delete', 'title' => 'Delete Role', 'group_name' => 'Role'],
            // Users
            ['name' => 'user-list', 'title' => 'View Users', 'group_name' => 'Users'],
            ['name' => 'user-create', 'title' => 'Create User', 'group_name' => 'Users'],
            ['name' => 'user-edit', 'title' => 'Edit User', 'group_name' => 'Users'],
            ['name' => 'user-delete', 'title' => 'Delete User', 'group_name' => 'Users'],
            // Templates
            ['name' => 'template-list', 'title' => 'View Templates', 'group_name' => 'Templates'],
            ['name' => 'template-create', 'title' => 'Create Template', 'group_name' => 'Templates'],
            ['name' => 'template-edit', 'title' => 'Edit Template', 'group_name' => 'Templates'],
            ['name' => 'template-delete', 'title' => 'Delete Template', 'group_name' => 'Templates'],
            // Regions
            ['name' => 'region-list', 'title' => 'View Regions', 'group_name' => 'Regions'],
            ['name' => 'region-create', 'title' => 'Create Region', 'group_name' => 'Regions'],
            ['name' => 'region-edit', 'title' => 'Edit Region', 'group_name' => 'Regions'],
            ['name' => 'region-delete', 'title' => 'Delete Region', 'group_name' => 'Regions'],
            // Departments
            ['name' => 'department-list', 'title' => 'View Departments', 'group_name' => 'departments'],
            ['name' => 'department-create', 'title' => 'Create Department', 'group_name' => 'departments'],
            ['name' => 'department-edit', 'title' => 'Edit Department', 'group_name' => 'departments'],
            ['name' => 'department-delete', 'title' => 'Delete Department', 'group_name' => 'departments'],
            // Banks
            ['name' => 'bank-list', 'title' => 'View Banks', 'group_name' => 'Banks'],
            ['name' => 'bank-create', 'title' => 'Create Bank', 'group_name' => 'Banks'],
            ['name' => 'bank-edit', 'title' => 'Edit Bank', 'group_name' => 'Banks'],
            ['name' => 'bank-delete', 'title' => 'Delete Bank', 'group_name' => 'Banks'],
            // Shifts
            ['name' => 'shift-list', 'title' => 'View Shifts', 'group_name' => 'Shifts'],
            ['name' => 'shift-create', 'title' => 'Create Shift', 'group_name' => 'Shifts'],
            ['name' => 'shift-edit', 'title' => 'Edit Shift', 'group_name' => 'Shifts'],
            ['name' => 'shift-delete', 'title' => 'Delete Shift', 'group_name' => 'Shifts'],
            // Attendance
            ['name' => 'attendance-list', 'title' => 'View Own Attendance', 'group_name' => 'Attendance'],
            ['name' => 'attendance-list-other', 'title' => 'View Attendance for Others', 'group_name' => 'Attendance'],
            ['name' => 'attendance-create', 'title' => 'Create Attendance', 'group_name' => 'Attendance'],
            ['name' => 'attendance-create-other', 'title' => 'Create Attendance for Others', 'group_name' => 'Attendance'],
            ['name' => 'attendance-edit', 'title' => 'Edit Attendance', 'group_name' => 'Attendance'],
            ['name' => 'attendance-edit-other', 'title' => 'Edit Attendance for Others', 'group_name' => 'Attendance'],
            ['name' => 'attendance-delete', 'title' => 'Delete Attendance', 'group_name' => 'Attendance'],
            ['name' => 'attendance-delete-other', 'title' => 'Delete Attendance for Others', 'group_name' => 'Attendance'],
            ['name' => 'attendance-bulk-insert', 'title' => 'Bulk Insert Attendance', 'group_name' => 'Attendance'],
            ['name' => 'attendance-monthly-create', 'title' => 'Create Monthly Attendance', 'group_name' => 'Attendance'],
            // Employee
            ['name' => 'employee-list', 'title' => 'View Employees', 'group_name' => 'Employee'],
            ['name' => 'employee-create', 'title' => 'Create Employee', 'group_name' => 'Employee'],
            ['name' => 'employee-edit', 'title' => 'Edit Employee', 'group_name' => 'Employee'],
            ['name' => 'employee-delete', 'title' => 'Delete Employee', 'group_name' => 'Employee'],
            ['name' => 'employee-changes-approve', 'title' => 'Approve Request Changes', 'group_name' => 'Employee'],
            ['name' => 'employee-changes-notification', 'title' => 'Get notification for changes', 'group_name' => 'Employee'],
            ['name' => 'employee-document-notification', 'title' => 'Get expiry notification for official document?', 'group_name' => 'Employee'],
            ['name' => 'position-list', 'title' => 'View Positions', 'group_name' => 'Employee'],
            ['name' => 'position-create', 'title' => 'Create Position', 'group_name' => 'Employee'],
            ['name' => 'position-edit', 'title' => 'Edit Position', 'group_name' => 'Employee'],
            ['name' => 'position-delete', 'title' => 'Delete Position', 'group_name' => 'Employee'],
            ['name' => 'employee-performance-list', 'title' => 'View Performance List', 'group_name' => 'Employee'],
            ['name' => 'employee-performance-view', 'title' => 'View Performance', 'group_name' => 'Employee'],
            ['name' => 'employee-performance-create', 'title' => 'Create Performance', 'group_name' => 'Employee'],
            ['name' => 'employee-performance-edit', 'title' => 'Edit Performance', 'group_name' => 'Employee'],
            ['name' => 'employee-performance-delete', 'title' => 'Delete Performance', 'group_name' => 'Employee'],
            // Promotions
            ['name' => 'promotion-list', 'title' => 'View Promotions', 'group_name' => 'Promotion'],
            ['name' => 'promotion-create', 'title' => 'Create Promotion', 'group_name' => 'Promotion'],
            ['name' => 'promotion-edit', 'title' => 'Edit Promotion', 'group_name' => 'Promotion'],
            ['name' => 'promotion-delete', 'title' => 'Delete Promotion', 'group_name' => 'Promotion'],
            ['name' => 'promotion-approve', 'title' => 'Approve Promotion', 'group_name' => 'Promotion'],
            ['name' => 'promotion-reject', 'title' => 'Reject Promotion', 'group_name' => 'Promotion'],
            // Demotions
            ['name' => 'demotion-list', 'title' => 'View Demotions', 'group_name' => 'Demotion'],
            ['name' => 'demotion-create', 'title' => 'Create Demotion', 'group_name' => 'Demotion'],
            ['name' => 'demotion-edit', 'title' => 'Edit Demotion', 'group_name' => 'Demotion'],
            ['name' => 'demotion-delete', 'title' => 'Delete Demotion', 'group_name' => 'Demotion'],
            ['name' => 'demotion-approve', 'title' => 'Approve Demotion', 'group_name' => 'Demotion'],
            ['name' => 'demotion-reject', 'title' => 'Reject Demotion', 'group_name' => 'Demotion'],
            // Terminations
            ['name' => 'termination-list', 'title' => 'View Terminations', 'group_name' => 'Termination'],
            ['name' => 'termination-create', 'title' => 'Create Termination', 'group_name' => 'Termination'],
            ['name' => 'termination-edit', 'title' => 'Edit Termination', 'group_name' => 'Termination'],
            ['name' => 'termination-delete', 'title' => 'Delete Termination', 'group_name' => 'Termination'],
            ['name' => 'termination-approve', 'title' => 'Approve Termination', 'group_name' => 'Termination'],
            ['name' => 'termination-reject', 'title' => 'Reject Termination', 'group_name' => 'Termination'],
            ['name' => 'termination-type-list', 'title' => 'View Termination Types', 'group_name' => 'Termination'],
            ['name' => 'termination-type-create', 'title' => 'Create Termination Type', 'group_name' => 'Termination'],
            ['name' => 'termination-type-edit', 'title' => 'Edit Termination Type', 'group_name' => 'Termination'],
            ['name' => 'termination-type-delete', 'title' => 'Delete Termination Type', 'group_name' => 'Termination'],
            // Resignations
            ['name' => 'resignation-list', 'title' => 'View Resignations', 'group_name' => 'Resignation'],
            ['name' => 'resignation-list-other', 'title' => 'View Resignations for Others', 'group_name' => 'Resignation'],
            ['name' => 'resignation-create', 'title' => 'Create Resignation', 'group_name' => 'Resignation'],
            ['name' => 'resignation-create-other', 'title' => 'Create Resignation for Others', 'group_name' => 'Resignation'],
            ['name' => 'resignation-edit', 'title' => 'Edit Resignation', 'group_name' => 'Resignation'],
            ['name' => 'resignation-edit-other', 'title' => 'Edit Resignation for Others', 'group_name' => 'Resignation'],
            ['name' => 'resignation-delete', 'title' => 'Delete Resignation', 'group_name' => 'Resignation'],
            ['name' => 'resignation-delete-other', 'title' => 'Delete Resignation for Others', 'group_name' => 'Resignation'],
            ['name' => 'resignation-approve', 'title' => 'Approve Resignation', 'group_name' => 'Resignation'],
            ['name' => 'resignation-reject', 'title' => 'Reject Resignation', 'group_name' => 'Resignation'],
            // Leave
            ['name' => 'leave-list', 'title' => 'View Own Applications', 'group_name' => 'Leave'],
            ['name' => 'leave-list-other', 'title' => 'View Applications for Others', 'group_name' => 'Leave'],
            ['name' => 'leave-create', 'title' => 'Create Application', 'group_name' => 'Leave'],
            ['name' => 'leave-create-other', 'title' => 'Create Application for Others', 'group_name' => 'Leave'],
            ['name' => 'leave-edit', 'title' => 'Edit Application', 'group_name' => 'Leave'],
            ['name' => 'leave-edit-other', 'title' => 'Edit Application for Others', 'group_name' => 'Leave'],
            ['name' => 'leave-delete', 'title' => 'Delete Application', 'group_name' => 'Leave'],
            ['name' => 'leave-delete-other', 'title' => 'Delete Application for Others', 'group_name' => 'Leave'],
            ['name' => 'leave-cancel', 'title' => 'Cancel Pending Application', 'group_name' => 'Leave'],
            ['name' => 'leave-approve', 'title' => 'Approve Application', 'group_name' => 'Leave'],
            ['name' => 'leave-reject', 'title' => 'Reject Application', 'group_name' => 'Leave'],
            ['name' => 'leave-notification-after-approval', 'title' => 'Can get notification after approved/rejected', 'group_name' => 'Leave'],
            ['name' => 'leave-notification-first-approval', 'title' => 'Notify after Employee Request?', 'group_name' => 'Leave'],
            ['name' => 'leave-notification-after-first-approval', 'title' => 'Notify after first approval?', 'group_name' => 'Leave'],
            // Leave Categories
            ['name' => 'leave-type-list', 'title' => 'View Leave Categories', 'group_name' => 'Leave -> Categories'],
            ['name' => 'leave-type-create', 'title' => 'Create Category', 'group_name' => 'Leave -> Categories'],
            ['name' => 'leave-type-edit', 'title' => 'Edit Category', 'group_name' => 'Leave -> Categories'],
            ['name' => 'leave-type-delete', 'title' => 'Delete Category', 'group_name' => 'Leave -> Categories'],
            // Holidays
            ['name' => 'leave-holiday-list', 'title' => 'View Holidays List', 'group_name' => 'Leave -> Holidays'],
            ['name' => 'leave-holiday-create', 'title' => 'Create Holiday', 'group_name' => 'Leave -> Holidays'],
            ['name' => 'leave-holiday-edit', 'title' => 'Edit Holiday', 'group_name' => 'Leave -> Holidays'],
            ['name' => 'leave-holiday-delete', 'title' => 'Delete Holiday', 'group_name' => 'Leave -> Holidays'],
            // Payroll
            // Advance
            ['name' => 'payroll-salary-advance-list', 'title' => 'View Own Advance Salaries', 'group_name' => 'Payroll -> Advance'],
            ['name' => 'payroll-salary-advance-list-other', 'title' => 'View Advance Salaries for Others', 'group_name' => 'Payroll -> Advance'],
            ['name' => 'payroll-salary-advance-create', 'title' => 'Apply for Advance Salary', 'group_name' => 'Payroll -> Advance'],
            ['name' => 'payroll-salary-advance-create-other', 'title' => 'Create Advance Salary for Others', 'group_name' => 'Payroll -> Advance'],
            ['name' => 'payroll-salary-advance-edit', 'title' => 'Edit Advance Salary', 'group_name' => 'Payroll -> Advance'],
            ['name' => 'payroll-salary-advance-edit-other', 'title' => 'Edit Advance Salary for Others', 'group_name' => 'Payroll -> Advance'],
            ['name' => 'payroll-salary-advance-delete', 'title' => 'Delete Advance Salary', 'group_name' => 'Payroll -> Advance'],
            ['name' => 'payroll-salary-advance-delete-other', 'title' => 'Delete Advance Salary for Others', 'group_name' => 'Payroll -> Advance'],
            ['name' => 'payroll-salary-advance-notification', 'title' => 'Receive Notification? (HR/Managers)', 'group_name' => 'Payroll -> Advance'],
            ['name' => 'payroll-salary-advance-approval', 'title' => 'Approve Application?', 'group_name' => 'Payroll -> Advance'],
            ['name' => 'payroll-salary-advance-reject', 'title' => 'Reject Application?', 'group_name' => 'Payroll -> Advance'],
            ['name' => 'payroll-salary-advance-cancel', 'title' => 'Cancel Pending Application', 'group_name' => 'Payroll -> Advance'],
            // Generate
            ['name' => 'payroll-generate-salary-list', 'title' => 'Payroll History', 'group_name' => 'Payroll'],
            ['name' => 'payroll-generate-salary-create', 'title' => 'Generate Payroll', 'group_name' => 'Payroll'],
            ['name' => 'payroll-generate-salary-approval', 'title' => 'Can Approved?', 'group_name' => 'Payroll'],
            ['name' => 'payroll-generate-salary-delete', 'title' => 'Delete Payroll', 'group_name' => 'Payroll'],
            // Slips
            ['name' => 'payroll-salary-chart', 'title' => 'View Payroll Details', 'group_name' => 'Payroll'],
            ['name' => 'payroll-employee-salary-list', 'title' => 'View Own Salaries', 'group_name' => 'Payroll'],
            ['name' => 'payroll-employee-payslip', 'title' => 'View Payslip', 'group_name' => 'Payroll'],
            ['name' => 'payroll-employee-payslip-download', 'title' => 'Download Payslip', 'group_name' => 'Payroll'],
            // Items
            ['name' => 'payroll-items-list', 'title' => 'View Payroll Items', 'group_name' => 'Payroll -> Items'],
            ['name' => 'payroll-items-create', 'title' => 'Create Item', 'group_name' => 'Payroll -> Items'],
            ['name' => 'payroll-items-edit', 'title' => 'Edit Item', 'group_name' => 'Payroll -> Items'],
            ['name' => 'payroll-items-delete', 'title' => 'Delete Item', 'group_name' => 'Payroll -> Items'],
            ['name' => 'payroll-items-archive', 'title' => 'Can Archive Item', 'group_name' => 'Payroll -> Items'],
            // Payroll Expenses
            ['name' => 'expenses-list', 'title' => 'View Own Expenses', 'group_name' => 'Payroll -> Expenses'],
            ['name' => 'expenses-list-other', 'title' => 'View Expenses for Others', 'group_name' => 'Payroll -> Expenses'],
            ['name' => 'expenses-create', 'title' => 'Apply for Expense', 'group_name' => 'Payroll -> Expenses'],
            ['name' => 'expenses-create-other', 'title' => 'Can Apply for Others?', 'group_name' => 'Payroll -> Expenses'],
            ['name' => 'expenses-edit', 'title' => 'Edit Own Pending Expenses', 'group_name' => 'Payroll -> Expenses'],
            ['name' => 'expenses-edit-other', 'title' => 'Can Edit for Others', 'group_name' => 'Payroll -> Expenses'],
            ['name' => 'expenses-delete', 'title' => 'Delete Own Expense', 'group_name' => 'Payroll -> Expenses'],
            ['name' => 'expenses-delete-other', 'title' => 'Can Delete for Others', 'group_name' => 'Payroll -> Expenses'],
            ['name' => 'expenses-cancel', 'title' => 'Cancel Own Pending Requests', 'group_name' => 'Payroll -> Expenses'],
            ['name' => 'expenses-archive', 'title' => 'Can Archive?', 'group_name' => 'Payroll -> Expenses'],
            ['name' => 'expenses-approve', 'title' => 'Can Approve Request', 'group_name' => 'Payroll -> Expenses'],
            ['name' => 'expenses-reject', 'title' => 'Can Reject Request', 'group_name' => 'Payroll -> Expenses'],
            ['name' => 'expenses-notification', 'title' => 'Get Approval Notification', 'group_name' => 'Payroll -> Expenses'],
            // Gratuity Funds
            ['name' => 'gratuity-list', 'title' => 'View Gratuities List', 'group_name' => 'Payroll -> Gratuity Funds'],
            // Reports
            ['name' => 'report-attendance-list', 'title' => 'View Attendance Report', 'group_name' => 'Reports'],
            ['name' => 'report-leave-list', 'title' => 'View Leave Report', 'group_name' => 'Reports'],
            ['name' => 'report-employee-list', 'title' => 'View Employee Report', 'group_name' => 'Reports'],
            ['name' => 'report-payroll-list', 'title' => 'View Payroll Report', 'group_name' => 'Reports'],
            // Notifications
            ['name' => 'notifications-list', 'title' => 'View Notifications', 'group_name' => 'Notifications'],
            ['name' => 'notifications-latest', 'title' => 'View Latest Notifications', 'group_name' => 'Notifications'],
            ['name' => 'notifications-view', 'title' => 'View Notification Details', 'group_name' => 'Notifications'],
            ['name' => 'notifications-create', 'title' => 'Create notification', 'group_name' => 'Notifications'],
            ['name' => 'notifications-edit', 'title' => 'Edit notification', 'group_name' => 'Notifications'],
            ['name' => 'notifications-delete', 'title' => 'Delete notification', 'group_name' => 'Notifications'],
            // Policies
            ['name' => 'policy-list', 'title' => 'View Policies', 'group_name' => 'Policies'],
            ['name' => 'policy-create', 'title' => 'Create Policy', 'group_name' => 'Policies'],
            ['name' => 'policy-edit', 'title' => 'Edit Policy', 'group_name' => 'Policies'],
            ['name' => 'policy-delete', 'title' => 'Delete Policy', 'group_name' => 'Policies'],
            // Engagement
            ['name' => 'engagement-list', 'title' => 'Manage Engagements', 'group_name' => 'Engagements'],
            // Company Values
            ['name' => 'company-values-list', 'title' => 'View Company Values', 'group_name' => 'Company Values'],
            ['name' => 'company-values-create', 'title' => 'Create Company Value', 'group_name' => 'Company Values'],
            ['name' => 'company-values-edit', 'title' => 'Edit Company Value', 'group_name' => 'Company Values'],
            ['name' => 'company-values-delete', 'title' => 'Delete Company Value', 'group_name' => 'Company Values'],
            // Company Survey
            ['name' => 'survey-list', 'title' => 'View Surveys', 'group_name' => 'Survey'],
            ['name' => 'survey-create', 'title' => 'Create Survey', 'group_name' => 'Survey'],
            ['name' => 'survey-edit', 'title' => 'Edit Survey', 'group_name' => 'Survey'],
            ['name' => 'survey-delete', 'title' => 'Delete Survey', 'group_name' => 'Survey'],
            ['name' => 'survey-view-responses', 'title' => 'Can view Responses?', 'group_name' => 'Survey'],
            ['name' => 'survey-archive', 'title' => 'Can Archive?', 'group_name' => 'Survey'],
            // Company Newsletter
            ['name' => 'newsletter-list', 'title' => 'View Newsletters', 'group_name' => 'Newsletter'],
            ['name' => 'newsletter-create', 'title' => 'Create Newsletter', 'group_name' => 'Newsletter'],
            ['name' => 'newsletter-edit', 'title' => 'Edit Newsletter', 'group_name' => 'Newsletter'],
            ['name' => 'newsletter-delete', 'title' => 'Delete Newsletter', 'group_name' => 'Newsletter'],
            ['name' => 'newsletter-archive', 'title' => 'Can Archive Newsletter', 'group_name' => 'Newsletter'],
            ['name' => 'newsletter-notification', 'title' => 'Employee Can Get Email Notification After Published?', 'group_name' => 'Newsletter'],
            // On Boarding Process Checklist
            ['name' => 'onboarding-process-checklist-list', 'title' => 'View Onboarding Checklist', 'group_name' => 'Onboarding'],
            ['name' => 'onboarding-process-checklist-create', 'title' => 'Create Onboarding Checklist', 'group_name' => 'Onboarding'],
            ['name' => 'onboarding-process-checklist-edit', 'title' => 'Edit Onboarding Checklist', 'group_name' => 'Onboarding'],
            ['name' => 'onboarding-process-checklist-delete', 'title' => 'Delete Onboarding Checklist', 'group_name' => 'Onboarding'],
            // Checklists
            ['name' => 'checklist-list', 'title' => 'View Checklists', 'group_name' => 'Checklists'],
            ['name' => 'checklist-create', 'title' => 'Create Checklist', 'group_name' => 'Checklists'],
            ['name' => 'checklist-edit', 'title' => 'Edit Checklist', 'group_name' => 'Checklists'],
            ['name' => 'checklist-delete', 'title' => 'Delete Checklist', 'group_name' => 'Checklists'],
            // Compliance
            ['name' => 'compliance-list', 'title' => 'Manage Compliance', 'group_name' => 'Compliance'],
            // Documents
            ['name' => 'document-list', 'title' => 'View Company Documents', 'group_name' => 'Compliance -> Company Documents'],
            ['name' => 'document-create', 'title' => 'Create Company Document', 'group_name' => 'Compliance -> Company Documents'],
            ['name' => 'document-edit', 'title' => 'Edit Company Document', 'group_name' => 'Compliance -> Company Documents'],
            ['name' => 'document-delete', 'title' => 'Delete Company Document', 'group_name' => 'Compliance -> Company Documents'],
            ['name' => 'document-onboarding-list', 'title' => 'View Onboarding Documents', 'group_name' => 'Compliance -> Onboarding Documents'],
            ['name' => 'document-onboarding-create', 'title' => 'Create Onboarding Document', 'group_name' => 'Compliance -> Onboarding Documents'],
            ['name' => 'document-onboarding-edit', 'title' => 'Edit Onboarding Document', 'group_name' => 'Compliance -> Onboarding Documents'],
            ['name' => 'document-onboarding-delete', 'title' => 'Delete Onboarding Document', 'group_name' => 'Compliance -> Onboarding Documents'],
            ['name' => 'document-signed-view', 'title' => 'Can View Signed Documents', 'group_name' => 'Compliance -> Documents'],
            ['name' => 'document-archive', 'title' => 'Can Archive Documents', 'group_name' => 'Compliance -> Documents'],
            // Safety Incidents
            ['name' => 'safety-incident-list', 'title' => 'View Safety Incidents', 'group_name' => 'Compliance -> Safety Incidents'],
            ['name' => 'safety-incident-create', 'title' => 'Report Incident', 'group_name' => 'Compliance -> Safety Incidents'],
            ['name' => 'safety-incident-edit', 'title' => 'Edit Incident', 'group_name' => 'Compliance -> Safety Incidents'],
            ['name' => 'safety-incident-delete', 'title' => 'Delete Incident', 'group_name' => 'Compliance -> Safety Incidents'],
            ['name' => 'safety-incident-view-report', 'title' => 'Can View/Download Report?', 'group_name' => 'Compliance -> Safety Incidents'],
            ['name' => 'safety-incident-archive', 'title' => 'Can Archive Incident', 'group_name' => 'Compliance -> Safety Incidents'],
            ['name' => 'safety-incident-approve', 'title' => 'Can Approve Incident?', 'group_name' => 'Compliance -> Safety Incidents'],
            ['name' => 'safety-incident-other-approve', 'title' => 'Can Approve for Other Offices', 'group_name' => 'Compliance -> Safety Incidents'],
            ['name' => 'safety-incident-notification', 'title' => 'Can Receive Notification', 'group_name' => 'Compliance -> Safety Incidents'],
            ['name' => 'safety-incident-other-notification', 'title' => 'Can Receive Notification for Other Offices', 'group_name' => 'Compliance -> Safety Incidents'],
            ['name' => 'safety-incident-notification-after-approval', 'title' => 'Can get notification after approved', 'group_name' => 'Compliance -> Safety Incidents'],
            // Settings
            ['name' => 'settings-payroll', 'title' => 'Payroll', 'group_name' => 'Settings'],
            ['name' => 'settings-recruitment', 'title' => 'Recruitment', 'group_name' => 'Settings'],
            ['name' => 'settings-general', 'title' => 'General', 'group_name' => 'Settings'],
            ['name' => 'settings-templates', 'title' => 'Templates', 'group_name' => 'Settings'],
            ['name' => 'settings-notifications', 'title' => 'Notifications', 'group_name' => 'Settings'],
            ['name' => 'settings-users-roles', 'title' => 'Users & Roles', 'group_name' => 'Settings'],
            // Classifications
            ['name' => 'classification-list', 'title' => 'View Classifications ', 'group_name' => 'Classifications'],
            ['name' => 'classification-create', 'title' => 'Create Classification', 'group_name' => 'Classifications'],
            ['name' => 'classification-edit', 'title' => 'Edit Classification', 'group_name' => 'Classifications'],
            ['name' => 'classification-delete', 'title' => 'Delete Classification', 'group_name' => 'Classifications'],
            // Cost centers
            ['name' => 'cost-center-list', 'title' => 'View List ', 'group_name' => 'Cost centers'],
            ['name' => 'cost-center-create', 'title' => 'Create', 'group_name' => 'Cost centers'],
            ['name' => 'cost-center-edit', 'title' => 'Edit', 'group_name' => 'Cost centers'],
            ['name' => 'cost-center-delete', 'title' => 'Delete', 'group_name' => 'Cost centers'],
            // Expense Category
            ['name' => 'expense-category-list', 'title' => 'View List ', 'group_name' => 'Expense category'],
            ['name' => 'expense-category-create', 'title' => 'Create', 'group_name' => 'Expense category'],
            ['name' => 'expense-category-edit', 'title' => 'Edit', 'group_name' => 'Expense category'],
            ['name' => 'expense-category-delete', 'title' => 'Delete', 'group_name' => 'Expense category'],
            // Performance Activity Report
            ['name' => 'performance-activity-list', 'title' => 'View Performance Activities', 'group_name' => 'Performance -> Activity Report'],
            ['name' => 'performance-activity-own-list', 'title' => 'View Own Performance Activities', 'group_name' => 'Performance -> Activity Report'],
            ['name' => 'performance-activity-create', 'title' => 'Create Activity', 'group_name' => 'Performance -> Activity Report'],
            ['name' => 'performance-activity-submit', 'title' => 'Submit Activity Report', 'group_name' => 'Performance -> Activity Report'],
            ['name' => 'performance-activity-edit', 'title' => 'Edit Pending Activity Report', 'group_name' => 'Performance -> Activity Report'],
            ['name' => 'performance-activity-rating', 'title' => 'Rate Activity Report?', 'group_name' => 'Performance -> Activity Report'],
            ['name' => 'performance-activity-remind', 'title' => 'Send Reminder Notification?', 'group_name' => 'Performance -> Activity Report'],
            ['name' => 'performance-activity-notification-after-rating', 'title' => 'Receive notification after rating?', 'group_name' => 'Performance -> Activity Report'],
            // Performance Review
            ['name' => 'performance-review-list', 'title' => 'View Reviews', 'group_name' => 'Performance -> Review'],
            ['name' => 'performance-review-create', 'title' => 'Create Review Cycle', 'group_name' => 'Performance -> Review'],
            ['name' => 'performance-review-edit', 'title' => 'Edit Cycle?', 'group_name' => 'Performance -> Review'],
            ['name' => 'performance-review-delete', 'title' => 'Delete Cycle?', 'group_name' => 'Performance -> Review'],
            ['name' => 'performance-review-archive', 'title' => 'Can Archive Review?', 'group_name' => 'Performance -> Review'],
            ['name' => 'performance-review-change-phase', 'title' => 'Can Change Phase Manually?', 'group_name' => 'Performance -> Review'],
            ['name' => 'performance-review-own-list', 'title' => 'View Own Reviews', 'group_name' => 'Performance -> Review'],
            ['name' => 'performance-review-create-goals', 'title' => 'Create Review Goals', 'group_name' => 'Performance -> Review'],
            ['name' => 'performance-review-preparation-notification', 'title' => 'Get Email Notification for Preparation?', 'group_name' => 'Performance -> Review'],
            ['name' => 'performance-review-process-notification', 'title' => 'Get Email Notification for Process Start?', 'group_name' => 'Performance -> Review'],
            ['name' => 'performance-review-assessment-notification', 'title' => 'Get Email Notification for Assessment?', 'group_name' => 'Performance -> Review'],
            ['name' => 'performance-review-reminder-notification', 'title' => 'Get Reminder Email Notification?', 'group_name' => 'Performance -> Review'],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                ['name' => $permission['name']], // Search criteria
                $permission,
            );
        }
    }
}
