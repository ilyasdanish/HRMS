<?php


use App\Http\Controllers\AdvanceSalaryController;
use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\BankController;
use App\Http\Controllers\ClassificationController;
use App\Http\Controllers\CompanyDocumentsController;
use App\Http\Controllers\CompanySurveyController;
use App\Http\Controllers\CompanyValuesController;
use App\Http\Controllers\CostCentersController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DemotionController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\ComplianceController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeDirectoryController;
use App\Http\Controllers\EmployeePerformanceController;
use App\Http\Controllers\EmployeePerformanceReviewController;
use App\Http\Controllers\EngagementController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\ExpensesController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\LeaveTypesController;
use App\Http\Controllers\NotificationsController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\PayrollItemsController;
use App\Http\Controllers\PolicyController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\RegionController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\ResignationController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\TemplatesController;
use App\Http\Controllers\TerminationController;
use App\Http\Controllers\TerminationTypesController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\RoleController;

Route::get('/', [IndexController::class, 'index'])->middleware('auth')->name('home');

Route::get('login', [AuthController::class, 'index'])->name('login');

Route::post('post-login', [AuthController::class, 'postLogin'])->name('login.post');

//Route::get('dashboard', [AuthController::class, 'dashboard'])->name('dashboard.home');

Route::get('logout', [AuthController::class, 'logout'])->name('logout');
//
//Route::get('/test-email', function () {
//    Mail::raw('This is a test email', function ($message) {
//        $message->to('iyaqoob@enttec.com')->subject('Test Email');
//    });
//    return 'Test email sent!';
//});

Route::group([
    'prefix' => 'attendances',
], function ($router) {
    Route::get('/', [AttendanceController::class , 'index'])->name('attendance.list');
    Route::get('/list/view/{id}', [AttendanceController::class , 'index'])->name('attendance.view');
    Route::get('/create', [AttendanceController::class , 'index'])->name('attendance.create');
    Route::post('/store', [AttendanceController::class , 'store'])->name('attendance.store');
    Route::get('/{id}/edit', [AttendanceController::class , 'index'])->name('attendance.edit');
    Route::put('/{id}', [AttendanceController::class, 'update'])->name('attendance.update');
    Route::delete('/delete/{id}', [AttendanceController::class, 'destroy'])->name('attendance.destroy');
    Route::get('/data', [AttendanceController::class , 'getAjaxData'])->name('attendance.data');
    Route::post('/save-data', [AttendanceController::class , 'saveAjaxData'])->name('attendance.save.data');
    Route::get('/clock-in-out', [AttendanceController::class , 'markClockInOut'])->name('attendance.clock.inout');
    Route::get('/daily-statistics/{employee_id}', [AttendanceController::class , 'getDailyStatistics'])->name('attendance.daily.statistics');
});

Route::group([
    'prefix' => 'attendance',
], function ($router) {
    Route::post('/generate/monthly', [AttendanceController::class , 'generateMonthly'])->name('attendance.generate.monthly');
    Route::get('/monthly/create', [AttendanceController::class , 'monthlyCreate'])->name('attendances.monthly.create');
    Route::post('/mark', [AttendanceController::class , 'markAttendance'])->name('attendance.mark');
});

Route::group([
    'prefix' => 'employees',
], function ($router) {
    Route::get('/', [EmployeeController::class , 'index'])->name('employee.list');
    Route::get('/create', [EmployeeController::class , 'create'])->name('employee.create');
    Route::post('/store', [EmployeeController::class , 'store'])->name('employee.store');
    Route::get('/{id}/edit', [EmployeeController::class , 'edit'])->name('employee.edit');
    Route::put('/{id}/update', [EmployeeController::class, 'update'])->name('employee.update');
    Route::post('/status/', [EmployeeController::class, 'changeStatus'])->name('employee.change.status');
    Route::delete('/delete/{id}', [EmployeeController::class, 'destroy'])->name('employee.destroy');
    Route::get('/data', [EmployeeController::class , 'getAjaxData'])->name('employee.data');
    // Route::post('/save-data', [EmployeeController::class , 'saveAjaxData'])->name('employee.save.data');
    //Route::get('/performance', [EmployeeController::class , 'performance'])->name('employee.performance');
    Route::get('/refresh-select2-dropdown-data', [DepartmentController::class , 'getDepartmentSelectBox'])->name('employee.select2.data');
    Route::post('/shift-data/', [EmployeeController::class , 'ajaxShiftData'])->name('employee.shift.data');
});

Route::group([
    'prefix' => 'employee',
], function ($router) {
    Route::get('/changes/approval/{id}/view', [EmployeeController::class , 'viewChanges'])->name('employee.approval.view');
    Route::get('/changes/approval', [EmployeeController::class , 'changesList'])->name('employee.changes.approval.list');
    Route::put('/changes/{id}/approve', [EmployeeController::class , 'approveChanges'])->name('employee.changes.approve');

    // Checklists
    Route::get('/checklist/', [EmployeeController::class , 'checklists'])->name('employee.checklist.list');
    Route::post('/checklist/save-data/', [EmployeeController::class , 'saveChecklistData'])->name('employee.checklist.save.data');
    Route::post('/checklist/save/', [EmployeeController::class , 'saveChecklistAjaxData'])->name('employee.checklist.save.ajax.data');
    Route::post('/checklist/{uuid}/update/', [EmployeeController::class , 'updateChecklist'])->name('employee.checklist.update.ajax.data');

    // Promotions
    Route::get('/promotions/', [PromotionController::class , 'index'])->name('employee.promotions.list');
    Route::get('/promotion/create/', [PromotionController::class , 'create'])->name('employee.promotion.create');
    Route::get('/promotion/{uuid}/edit', [PromotionController::class , 'edit'])->name('employee.promotion.edit');
    Route::get('/promotion/data/', [PromotionController::class , 'getAjaxData'])->name('employee.promotion.data');
    Route::post('/promotion/save-data/', [PromotionController::class , 'saveAjaxData'])->name('employee.promotion.save.data');
    Route::delete('/promotion/delete/{uuid}/', [PromotionController::class, 'destroy'])->name('employee.promotion.destroy');
    Route::delete('/promotion/delete/attachment/{attachment_id}', [PromotionController::class, 'attachmentDestroy'])->name('employee.promotion.attachment.destroy');

    // Demotions
    Route::get('/demotions', [DemotionController::class , 'index'])->name('employee.demotions.list');
    Route::get('/demotion/create', [DemotionController::class , 'create'])->name('employee.demotion.create');
    Route::get('/demotion/{uuid}/edit', [DemotionController::class , 'edit'])->name('employee.demotion.edit');
    Route::get('/demotion/data', [DemotionController::class , 'getAjaxData'])->name('employee.demotion.data');
    Route::post('/demotion/save-data', [DemotionController::class , 'saveAjaxData'])->name('employee.demotion.save.data');
    Route::delete('/demotion/delete/{uuid}', [DemotionController::class, 'destroy'])->name('employee.demotion.destroy');
    Route::delete('/demotion/delete/attachment/{attachment_id}', [DemotionController::class, 'attachmentDestroy'])->name('employee.demotion.attachment.destroy');

    // Terminations
    Route::get('/terminations', [TerminationController::class , 'index'])->name('employee.terminations.list');
    Route::get('/termination/create', [TerminationController::class , 'create'])->name('employee.termination.create');
    Route::post('/termination/store', [TerminationController::class , 'store'])->name('employee.termination.store');
    Route::get('/termination/{uuid}/edit', [TerminationController::class , 'edit'])->name('employee.termination.edit');
    Route::put('/termination/{uuid}/update', [TerminationController::class, 'update'])->name('employee.termination.update');
    Route::get('/termination/data', [TerminationController::class , 'getAjaxData'])->name('employee.termination.data');
    Route::post('/termination/save-data', [TerminationController::class , 'saveAjaxData'])->name('employee.termination.save.data');
    Route::delete('/termination/delete/{uuid}', [TerminationController::class, 'destroy'])->name('employee.termination.destroy');
    Route::put('/termination/request/{uuid}', [TerminationController::class, 'approvedOrReject'])->name('employee.termination.change.status');
    Route::delete('/termination/delete/attachment/{attachment_id}', [TerminationController::class, 'attachmentDestroy'])->name('employee.termination.attachment.destroy');

    // Resignations
    Route::get('/resignations', [ResignationController::class , 'index'])->name('employee.resignation.list');
    Route::get('/resignation/create', [ResignationController::class , 'create'])->name('employee.resignation.create');
    Route::post('/resignation/store', [ResignationController::class , 'store'])->name('employee.resignation.store');
    Route::get('/resignation/{uuid}/edit', [ResignationController::class , 'edit'])->name('employee.resignation.edit');
    Route::get('/resignation/{uuid}/view', [ResignationController::class , 'edit'])->name('employee.resignation.view');
    Route::put('/resignation/{uuid}/update', [ResignationController::class, 'update'])->name('employee.resignation.update');
    Route::get('/resignation/data', [ResignationController::class , 'getAjaxData'])->name('employee.resignation.data');
    Route::post('/resignation/save-data', [ResignationController::class , 'saveAjaxData'])->name('employee.resignation.save.data');
    Route::delete('/resignation/delete/{uuid}', [ResignationController::class, 'destroy'])->name('employee.resignation.destroy');
    Route::put('/resignation/request/{uuid}', [ResignationController::class, 'approvedOrReject'])->name('employee.resignation.change.status');
    Route::delete('/resignation/delete/attachment/{attachment_id}', [ResignationController::class, 'attachmentDestroy'])->name('employee.resignation.attachment.destroy');
});

Route::group([
    'prefix' => 'resignations',
], function ($router) {
    Route::get('/', [ResignationController::class , 'list'])->name('resignation.list');
    Route::get('/create', [ResignationController::class , 'createSelf'])->name('resignation.create');
    Route::get('/{uuid}/edit', [ResignationController::class , 'editSelf'])->name('resignation.edit');
    Route::get('/data', [ResignationController::class , 'getAjaxDataSelf'])->name('resignation.data');
    Route::post('/save-data', [ResignationController::class , 'saveAjaxDataSelf'])->name('resignation.save.data');
    Route::delete('/delete/{uuid}', [ResignationController::class, 'destroySelf'])->name('resignation.destroy');
});




Route::group([
    'prefix' => 'payroll',
], function ($router) {
    // Payroll Home
    Route::get('/', [PayrollController::class , 'index'])->name('payroll.home');
    // Advance
    Route::get('/salary/advance', [AdvanceSalaryController::class , 'index'])->name('payroll.salary.advance.list');
    Route::get('/salary/advance/create', [AdvanceSalaryController::class , 'create'])->name('payroll.salary.advance.create');
    Route::post('/salary/advance/store', [AdvanceSalaryController::class , 'store'])->name('payroll.salary.advance.store');
    Route::get('/salary/advance/view/{id}', [AdvanceSalaryController::class , 'index'])->name('payroll.salary.advance.view');
    Route::get('/salary/advance/{id}/edit', [AdvanceSalaryController::class , 'edit'])->name('payroll.salary.advance.edit');
    Route::put('/salary/advance/{id}', [AdvanceSalaryController::class, 'update'])->name('payroll.salary.advance.update');
    Route::delete('/salary/advance/delete/{id}', [AdvanceSalaryController::class, 'destroy'])->name('payroll.salary.advance.destroy');
    Route::put('/salary/advance/request/{id}', [AdvanceSalaryController::class, 'approvedOrReject'])->name('payroll.salary.advance.change.status');
    Route::post('/salary/advance/request/{id}/cancel', [AdvanceSalaryController::class, 'cancel'])->name('payroll.salary.advance.cancel');

    Route::get('/salary/advance/data', [AdvanceSalaryController::class , 'getAjaxData'])->name('payroll.salary.advance.data');
    Route::post('/salary/advance/save-data', [AdvanceSalaryController::class , 'saveAjaxData'])->name('payroll.salary.advance.save.data');

    Route::delete('/salary/advance/delete/attachment/{attachment_id}', [AdvanceSalaryController::class, 'attachmentDestroy'])->name('payroll.salary.advance.attachment.destroy');

   // Generate
    Route::get('/salary/generate', [PayrollController::class , 'index'])->name('payroll.list');
    Route::get('/salary/create', [PayrollController::class , 'create'])->name('payroll.create');
    Route::post('/salary/store', [PayrollController::class , 'store'])->name('payroll.store');
   // Route::get('/salary/{id}/edit', [PayrollController::class , 'edit'])->name('payroll.edit');
    Route::get('/salary/{id}/approval', [PayrollController::class , 'approve'])->name('payroll.details');
    Route::get('/salary/{id}/approve', [PayrollController::class , 'approve'])->name('payroll.approve');
    Route::put('/salary/{id}', [PayrollController::class, 'update'])->name('payroll.update');
    Route::delete('/salary/delete/{uuid}', [PayrollController::class, 'destroy'])->name('payroll.destroy');
    Route::get('/salary/data', [PayrollController::class , 'getAjaxData'])->name('payroll.data');
    Route::post('/salary/save-data', [PayrollController::class , 'saveAjaxData'])->name('payroll.save.data');

    // Salary chart
    Route::get('/salary/{uuid}/chart', [PayrollController::class , 'salaryChart'])->name('payroll.salary.chart.list');
    Route::get('/salary/{uuid}/chart/data', [PayrollController::class , 'getChartAjaxData'])->name('payroll.chart.data');
    Route::get('/wps/{uuid}/sheet', [PayrollController::class , 'wpsSheet'])->name('payroll.salary.wps.sheet');
    Route::get('/wps/{uuid}/export', [PayrollController::class , 'exportWpsSheet'])->name('payroll.salary.wps.sheet.export');

    // Payslip
    Route::get('/manage/salaries', [PayrollController::class , 'salaries'])->name('payroll.manage.salaries');
    Route::get('/payslip/{uuid}/view', [PayrollController::class , 'payslip'])->name('payroll.salary.payslip');
    Route::get('/view/salaries', [PayrollController::class , 'mySalaries'])->name('payroll.view.salaries');

    // Items
    Route::get('/items', [PayrollItemsController::class , 'index'])->name('payroll.items.list');
    Route::get('/item/create', [PayrollItemsController::class , 'create'])->name('payroll.items.create');
    Route::post('/item/store', [PayrollItemsController::class , 'store'])->name('payroll.items.store');
    Route::get('/item/{id}/edit', [PayrollItemsController::class , 'edit'])->name('payroll.items.edit');
    Route::put('/item/{id}', [PayrollItemsController::class, 'update'])->name('payroll.items.update');
    Route::delete('/item/delete/{id}', [PayrollItemsController::class, 'destroy'])->name('payroll.items.destroy');
    Route::put('/archive/{id}', [PayrollItemsController::class, 'archive'])->name('payroll.items.archive');
    Route::get('/items/data', [PayrollItemsController::class , 'getAjaxData'])->name('payroll.items.data');
    Route::post('/item/save-data', [PayrollItemsController::class , 'saveAjaxData'])->name('payroll.items.save.data');

    Route::delete('/item/delete/attachment/{attachment_id}', [PayrollItemsController::class, 'attachmentDestroy'])->name('payroll.items.attachment.destroy');

    Route::group([
        'prefix' => 'expenses',
    ], function ($router) {
        Route::get('/', [ExpensesController::class , 'index'])->name('expenses');
        Route::get('/list', [ExpensesController::class , 'index'])->name('expenses.list');
        Route::get('/list/view/{id}', [ExpensesController::class , 'index'])->name('expenses.view');
        Route::get('/types', [ExpensesController::class , 'types'])->name('expenses.type');
        Route::get('/create', [ExpensesController::class , 'create'])->name('expenses.create');
        Route::post('/store', [ExpensesController::class , 'store'])->name('expenses.store');
        Route::get('/{id}/edit', [ExpensesController::class , 'edit'])->name('expenses.edit');
        Route::put('/{id}', [ExpensesController::class, 'update'])->name('expenses.update');
        Route::put('/request/{id}', [ExpensesController::class, 'approvedOrReject'])->name('expenses.change.status');
        Route::post('/request/{id}/cancel', [ExpensesController::class, 'cancel'])->name('expenses.cancel');
        Route::delete('/delete/{id}', [ExpensesController::class, 'destroy'])->name('expenses.destroy');
        Route::get('/data', [ExpensesController::class , 'getAjaxData'])->name('expenses.data');
        Route::post('/save-data', [ExpensesController::class , 'saveAjaxData'])->name('expenses.save.data');
        Route::put('/archive/{id}', [ExpensesController::class, 'archive'])->name('expenses.archive');
    });

    Route::group([
        'prefix' => 'gratuity',
    ], function ($router) {
        Route::get('/data', [PayrollController::class , 'getGratuityAjaxData'])->name('gratuity.data');
    });
});

Route::group([
    'prefix' => 'leave',
], function ($router) {
    Route::get('/', [LeaveController::class , 'index'])->name('leaves');
    Route::get('/list', [LeaveController::class , 'index'])->name('leave.list');
    Route::get('/list/view/{id}', [LeaveController::class , 'index'])->name('leave.view');
    Route::get('/types', [LeaveController::class , 'types'])->name('leave.type');
    Route::get('/create', [LeaveController::class , 'create'])->name('leave.create');
    Route::post('/store', [LeaveController::class , 'store'])->name('leave.store');
    Route::get('/{id}/edit', [LeaveController::class , 'edit'])->name('leave.edit');
    Route::put('/{id}', [LeaveController::class, 'update'])->name('leave.update');
    Route::put('/request/{id}', [LeaveController::class, 'approvedOrReject'])->name('leave.change.status');
    Route::post('/request/{id}/cancel', [LeaveController::class, 'cancel'])->name('leave.cancel');
    Route::delete('/delete/{id}', [LeaveController::class, 'destroy'])->name('leave.destroy');
    Route::delete('/delete/attachment/{attachment_id}', [LeaveController::class, 'attachmentDestroy'])->name('leave.attachment.destroy');
    Route::get('/data', [LeaveController::class , 'getAjaxData'])->name('leave.data');
    Route::post('/save-data', [LeaveController::class , 'saveAjaxData'])->name('leave.save.data');
    Route::post('/check/balance', [LeaveController::class , 'checkBalance'])->name('leave.check.balance');
});

Route::group([
    'prefix' => 'reports',
], function ($router) {
    Route::get('/daily/present', [ReportsController::class , 'dailyPresent'])->name('reports.daily.present');
    Route::get('/leave', [ReportsController::class , 'leave'])->name('reports.leave');
    Route::get('/employee', [ReportsController::class , 'employee'])->name('reports.employee');
    Route::get('/payroll', [ReportsController::class , 'payroll'])->name('reports.payroll');
});

Route::group([
    'prefix' => 'settings',
    'middleware' => 'auth',
], function ($router) {
    Route::get('/', [SettingsController::class , 'index'])->name('settings.home');
    Route::get('/users-roles', [SettingsController::class , 'usersAndRoles'])->name('settings.users.roles');
    Route::get('/general', [SettingsController::class , 'general'])->name('settings.general');
    Route::get('/payroll', [SettingsController::class , 'payroll'])->name('settings.payroll');
});

Route::group([
    'prefix' => 'settings/regions',
    'middleware' => 'auth',
], function ($router) {
    Route::get('/', [RegionController::class , 'index'])->name('region.list');
    Route::get('/create', [RegionController::class , 'create'])->name('region.create');
    Route::post('/store', [RegionController::class , 'store'])->name('region.store');
    Route::get('/{id}/edit', [RegionController::class , 'edit'])->name('region.edit');
    Route::put('/{id}', [RegionController::class, 'update'])->name('region.update');
    Route::delete('/delete/{id}', [RegionController::class, 'destroy'])->name('region.destroy');

    Route::get('/region-data', [RegionController::class , 'getAjaxData'])->name('region.data');
    Route::post('/save-data', [RegionController::class , 'saveAjaxData'])->name('region.save.data');
});

Route::group([
    'prefix' => 'settings/departments',
    'middleware' => 'auth',
], function ($router) {
    Route::get('/', [DepartmentController::class , 'index'])->name('department.list');
    Route::get('/create', [DepartmentController::class , 'create'])->name('department.create');
    Route::post('/store', [DepartmentController::class , 'store'])->name('department.store');
    Route::get('/{id}/edit', [DepartmentController::class , 'edit'])->name('department.edit');
    Route::put('/{id}', [DepartmentController::class, 'update'])->name('department.update');
    Route::delete('/delete/{id}', [DepartmentController::class, 'destroy'])->name('department.destroy');
    Route::get('/department-data', [DepartmentController::class , 'getAjaxData'])->name('department.data');
    Route::get('/refresh-select2-dropdown-data', [DepartmentController::class , 'getDepartmentSelectBox'])->name('department.select2.data');
    Route::post('/save-data', [DepartmentController::class , 'saveAjaxData'])->name('department.save.data');
});


Route::group([
    'prefix' => 'settings/positions',
    'middleware' => 'auth',
], function ($router) {
    Route::get('/', [PositionController::class , 'index'])->name('position.list');
    Route::get('/create', [PositionController::class , 'create'])->name('position.create');
    Route::post('/store', [PositionController::class , 'store'])->name('position.store');
    Route::get('/{id}/edit', [PositionController::class , 'edit'])->name('position.edit');
    Route::put('/{id}', [PositionController::class, 'update'])->name('position.update');
    Route::delete('/delete/{id}', [PositionController::class, 'destroy'])->name('position.destroy');
    Route::get('/position-data', [PositionController::class , 'getAjaxData'])->name('position.data');
    Route::post('/save-data', [PositionController::class , 'saveAjaxData'])->name('position.save.data');
});

Route::group([
    'prefix' => 'settings/holiday',
], function ($router) {
    Route::get('/', [HolidayController::class , 'index'])->name('holidays');
    Route::get('/list', [HolidayController::class , 'index'])->name('holiday.list');
    Route::get('/latest', [HolidayController::class , 'getLatest'])->name('holiday.latest');
    Route::get('/list/view/{id}', [HolidayController::class , 'index'])->name('holiday.view');
    Route::get('/create', [HolidayController::class , 'create'])->name('holiday.create');
    Route::post('/store', [HolidayController::class , 'store'])->name('holiday.store');
    Route::get('/{id}/edit', [HolidayController::class , 'edit'])->name('holiday.edit');
    Route::put('/{id}', [HolidayController::class, 'update'])->name('holiday.update');
    Route::delete('/delete/{id}', [HolidayController::class, 'destroy'])->name('holiday.destroy');
    Route::get('/data', [HolidayController::class , 'getAjaxData'])->name('holiday.data');
    Route::post('/save-data', [HolidayController::class , 'saveAjaxData'])->name('holiday.save.data');
});

Route::group([
    'prefix' => 'holidays',
], function ($router) {
    Route::get('/{type}/', [HolidayController::class , 'index'])->name('holidays.employee');
});

Route::group([
    'prefix' => 'settings/classifications',
    'middleware' => 'auth',
], function ($router) {
    Route::get('/', [ClassificationController::class , 'index'])->name('classification.list');
    Route::get('/create', [ClassificationController::class , 'create'])->name('classification.create');
    Route::post('/store', [ClassificationController::class , 'store'])->name('classification.store');
    Route::get('/{id}/edit', [ClassificationController::class , 'edit'])->name('classification.edit');
    Route::put('/{id}', [ClassificationController::class, 'update'])->name('classification.update');
    Route::delete('/delete/{id}', [ClassificationController::class, 'destroy'])->name('classification.destroy');

    Route::get('/data', [ClassificationController::class , 'getAjaxData'])->name('classification.data');
    Route::post('/save-data', [ClassificationController::class , 'saveAjaxData'])->name('classification.save.data');
});

Route::group([
    'prefix' => 'settings/cost-center',
    'middleware' => 'auth',
], function ($router) {
    Route::get('/', [CostCentersController::class , 'index'])->name('cost.center.list');
    Route::get('/create', [CostCentersController::class , 'create'])->name('cost.center.create');
    Route::post('/store', [CostCentersController::class , 'store'])->name('cost.center.store');
    Route::get('/{id}/edit', [CostCentersController::class , 'edit'])->name('cost.center.edit');
    Route::put('/{id}', [CostCentersController::class, 'update'])->name('cost.center.update');
    Route::delete('/delete/{id}', [CostCentersController::class, 'destroy'])->name('cost.center.destroy');

    Route::get('/data', [CostCentersController::class , 'getAjaxData'])->name('cost.center.data');
    Route::post('/save-data', [CostCentersController::class , 'saveAjaxData'])->name('cost.center.save.data');
});

Route::group([
    'prefix' => 'settings/expense-category',
    'middleware' => 'auth',
], function ($router) {
    Route::get('/', [ExpenseCategoryController::class , 'index'])->name('expense.category.list');
    Route::get('/create', [ExpenseCategoryController::class , 'create'])->name('expense.category.create');
    Route::post('/store', [ExpenseCategoryController::class , 'store'])->name('expense.category.store');
    Route::get('/{id}/edit', [ExpenseCategoryController::class , 'edit'])->name('expense.category.edit');
    Route::put('/{id}', [ExpenseCategoryController::class, 'update'])->name('expense.category.update');
    Route::delete('/delete/{id}', [ExpenseCategoryController::class, 'destroy'])->name('expense.category.destroy');

    Route::get('/data', [ExpenseCategoryController::class , 'getAjaxData'])->name('expense.category.data');
    Route::post('/save-data', [ExpenseCategoryController::class , 'saveAjaxData'])->name('expense.category.save.data');
});

Route::group([
    'prefix' => 'settings/banks',
    'middleware' => 'auth',
], function ($router) {
    Route::get('/', [BankController::class , 'index'])->name('bank.list');
    Route::get('/create', [BankController::class , 'create'])->name('bank.create');
    Route::post('/store', [BankController::class , 'store'])->name('bank.store');
    Route::get('/{id}/edit', [BankController::class , 'edit'])->name('bank.edit');
    Route::put('/{id}', [BankController::class, 'update'])->name('bank.update');
    Route::delete('/delete/{id}', [BankController::class, 'destroy'])->name('bank.destroy');
    Route::get('/bank-data', [BankController::class , 'getAjaxData'])->name('bank.data');
    Route::post('/save-data', [BankController::class , 'saveAjaxData'])->name('bank.save.data');
});

Route::group([
    'prefix' => 'settings/shifts',
    'middleware' => 'auth',
], function ($router) {
    Route::get('/', [ShiftController::class , 'index'])->name('shift.list');
    Route::get('/create', [ShiftController::class , 'create'])->name('shift.create');
    Route::post('/store', [ShiftController::class , 'store'])->name('shift.store');
    Route::get('/{id}/edit', [ShiftController::class , 'edit'])->name('shift.edit');
    Route::put('/{id}', [ShiftController::class, 'update'])->name('shift.update');
    Route::delete('/delete/{id}', [ShiftController::class, 'destroy'])->name('shift.destroy');
    Route::get('/data', [ShiftController::class , 'getAjaxData'])->name('shift.data');
    Route::post('/save-data', [ShiftController::class , 'saveAjaxData'])->name('shift.save.data');
});

Route::group([
    'prefix' => 'settings/leaves/type',
    'middleware' => 'auth',
], function ($router) {
    Route::get('/', [LeaveTypesController::class , 'index'])->name('leave.type.list');
    Route::get('/create', [LeaveTypesController::class , 'create'])->name('leave.type.create');
    Route::post('/store', [LeaveTypesController::class , 'store'])->name('leave.type.store');
    Route::post('/status/', [LeaveTypesController::class, 'changeStatus'])->name('leave.type.change.status');
    Route::get('/{id}/edit', [LeaveTypesController::class , 'edit'])->name('leave.type.edit');
    Route::put('/{id}', [LeaveTypesController::class, 'update'])->name('leave.type.update');
    Route::delete('/delete/{id}', [LeaveTypesController::class, 'destroy'])->name('leave.type.destroy');
    Route::get('/data', [LeaveTypesController::class , 'getAjaxData'])->name('leave.type.data');
    Route::post('/save-data', [LeaveTypesController::class , 'saveAjaxData'])->name('leave.type.save.data');
});

Route::group([
    'prefix' => 'settings/termination/type',
    'middleware' => 'auth',
], function ($router) {
    Route::get('/', [TerminationTypesController::class , 'index'])->name('termination.type.list');
    Route::get('/create', [TerminationTypesController::class , 'create'])->name('termination.type.create');
    Route::post('/store', [TerminationTypesController::class , 'store'])->name('termination.type.store');
    Route::post('/status/', [TerminationTypesController::class, 'changeStatus'])->name('termination.type.change.status');
    Route::get('/{id}/edit', [TerminationTypesController::class , 'edit'])->name('termination.type.edit');
    Route::put('/{id}', [TerminationTypesController::class, 'update'])->name('termination.type.update');
    Route::delete('/delete/{id}', [TerminationTypesController::class, 'destroy'])->name('termination.type.destroy');
    Route::get('/data', [TerminationTypesController::class , 'getAjaxData'])->name('termination.type.data');
    Route::post('/save-data', [TerminationTypesController::class , 'saveAjaxData'])->name('termination.type.save.data');
});

Route::group([
    'prefix' => 'settings/templates',
    'middleware' => 'auth',
], function ($router) {
    Route::get('/', [TemplatesController::class , 'index'])->name('template.list');
    Route::get('/create', [TemplatesController::class , 'create'])->name('template.create');
    Route::post('/store', [TemplatesController::class , 'store'])->name('template.store');
    Route::get('/{id}/edit', [TemplatesController::class , 'edit'])->name('template.edit');
    Route::put('/{id}', [TemplatesController::class, 'update'])->name('template.update');
    Route::delete('/delete/{id}', [TemplatesController::class, 'destroy'])->name('template.destroy');
    Route::get('/data', [TemplatesController::class , 'getAjaxData'])->name('template.data');
    Route::post('/save-data', [TemplatesController::class , 'saveAjaxData'])->name('template.save.data');
    Route::get('/duplicate/{id}', [TemplatesController::class , 'duplicate'])->name('template.duplicate');
    Route::get('/fields/data', [TemplatesController::class , 'getFieldsData'])->name('fields.data');
    Route::get('/fields/create', [TemplatesController::class , 'index'])->name('fields.create');
    Route::post('/fields/save-data', [TemplatesController::class , 'saveFieldsAjaxData'])->name('fields.save.data');
    Route::post('/fields/update', [TemplatesController::class , 'updateFieldsAjaxData'])->name('fields.update.data');
});

Route::group([
    'prefix' => 'settings/users',
    'middleware' => 'auth',
], function ($router) {
    Route::get('/', [UsersController::class , 'index'])->name('users.list');
    Route::get('/index', [UsersController::class , 'index'])->name('users.index');
    Route::get('/create', [UsersController::class , 'create'])->name('users.create');
    Route::post('/store', [UsersController::class , 'store'])->name('users.store');
    Route::get('/{uuid}/edit', [UsersController::class , 'edit'])->name('users.edit');
    Route::put('/{uuid}', [UsersController::class, 'update'])->name('users.update');
    Route::post('/status/', [UsersController::class, 'changeStatus'])->name('users.change.status');
    Route::delete('/delete/{uuid}', [UsersController::class, 'destroy'])->name('users.destroy');
    Route::get('/user-data', [UsersController::class, 'getAjaxData'])->name('users.data');
});

Route::group([
    'prefix' => 'settings/roles',
    'middleware' => 'auth',
], function ($router) {
    Route::get('/', [RoleController::class , 'index'])->name('roles.list');
    Route::get('/index', [RoleController::class , 'index'])->name('roles.index');
    Route::get('/create', [RoleController::class , 'create'])->name('roles.create');
    Route::post('/store', [RoleController::class , 'store'])->name('roles.store');
    Route::get('/{id}/edit', [RoleController::class , 'edit'])->name('roles.edit');
    Route::put('/update/{id}', [RoleController::class, 'update'])->name('roles.update');
    Route::delete('/{id}', [RoleController::class, 'destroy'])->name('roles.destroy');
    Route::get('/role-data', [RoleController::class, 'getAjaxData'])->name('roles.data');
});

Route::group([
    'prefix' => 'notifications',
], function ($router) {
    Route::get('/', [NotificationsController::class , 'index'])->name('notifications');
    Route::get('/latest', [NotificationsController::class , 'getUnreadNotificationsWithCount'])->name('notifications.latest');
    Route::get('/{id}', [NotificationsController::class , 'show'])->name('notifications.view');
});

//Route::group([
//    'prefix' => 'policy',
//    'middleware' => 'auth',
//], function ($router) {
//    Route::get('/', [PolicyController::class , 'index'])->name('policy.list');
//    Route::get('/create', [PolicyController::class , 'create'])->name('policy.create');
//    Route::post('/store', [PolicyController::class , 'store'])->name('policy.store');
//    Route::get('/{id}/edit', [PolicyController::class , 'edit'])->name('policy.edit');
//    Route::put('/{id}', [PolicyController::class, 'update'])->name('policy.update');
//    Route::delete('/delete/{id}', [PolicyController::class, 'destroy'])->name('policy.destroy');
//
//    Route::get('/data', [PolicyController::class , 'getAjaxData'])->name('policy.data');
//    Route::post('/save-data', [PolicyController::class , 'saveAjaxData'])->name('policy.save.data');
//
//    Route::delete('/policy/delete/attachment/{attachment_id}', [PolicyController::class, 'attachmentDestroy'])->name('policy.attachment.destroy');
//});


Route::group([
    'prefix' => 'company-values',
    'middleware' => 'auth',
], function ($router) {
    Route::get('/', [CompanyValuesController::class , 'index'])->name('company.values.list');
    Route::get('/create', [CompanyValuesController::class , 'create'])->name('company.values.create');
    Route::post('/store', [CompanyValuesController::class , 'store'])->name('company.values.store');
    Route::get('/{id}/edit', [CompanyValuesController::class , 'edit'])->name('company.values.edit');
    Route::put('/{id}', [CompanyValuesController::class, 'update'])->name('company.values.update');
    Route::delete('/delete/{id}', [CompanyValuesController::class, 'destroy'])->name('company.values.destroy');

    Route::get('/data', [CompanyValuesController::class , 'getAjaxData'])->name('company.values.data');
    Route::post('/save-data', [CompanyValuesController::class , 'saveAjaxData'])->name('company.values.save.data');

    Route::delete('/value/delete/attachment/{attachment_id}', [CompanyValuesController::class, 'attachmentDestroy'])->name('company.values.attachment.destroy');
});

Route::group([
    'prefix' => 'company-survey',
    'middleware' => 'auth',
], function ($router) {
    Route::get('/', [CompanySurveyController::class , 'index'])->name('survey.list');
    Route::get('/create', [CompanySurveyController::class , 'create'])->name('survey.create');
    Route::post('/store', [CompanySurveyController::class , 'store'])->name('survey.store');
    Route::get('/{id}/edit', [CompanySurveyController::class , 'edit'])->name('survey.edit');
    Route::put('/{id}', [CompanySurveyController::class, 'update'])->name('survey.update');
    Route::delete('/delete/{id}', [CompanySurveyController::class, 'destroy'])->name('survey.destroy');

    Route::get('/data', [CompanySurveyController::class , 'getAjaxData'])->name('survey.data');
    Route::post('/save-data', [CompanySurveyController::class , 'saveAjaxData'])->name('survey.save.data');
    Route::put('/archive/{id}', [CompanySurveyController::class, 'archive'])->name('survey.archive');
    Route::delete('/value/delete/attachment/{attachment_id}', [CompanySurveyController::class, 'attachmentDestroy'])->name('survey.attachment.destroy');
    Route::get('/responses/{id}/view', [CompanySurveyController::class , 'viewResponses'])->name('survey.responses');

});


Route::group([
    'prefix' => 'engagement',
    'middleware' => 'auth',
], function ($router) {
    Route::get('/', [EngagementController::class , 'index'])->name('engagement.list');
});



Route::group([
    'prefix' => 'compliance',
    'middleware' => 'auth',
], function ($router) {
    Route::get('/', [ComplianceController::class, 'index'])->name('compliance.list');
    Route::group([
        'prefix' => 'documents',
        'middleware' => 'auth',
    ], function ($router) {
        Route::get('/', [ComplianceController::class, 'index'])->name('document.list');
        Route::get('/create/{type}', [ComplianceController::class, 'create'])->name('document.create');
        Route::get('/{id}/{type}/edit', [ComplianceController::class, 'edit'])->name('document.edit');
        Route::delete('/delete/{id}', [ComplianceController::class, 'destroy'])->name('document.destroy');
        Route::put('/archive/{id}', [ComplianceController::class, 'archive'])->name('document.archive');

        Route::get('/data/{type}', [ComplianceController::class, 'getDocumentsAjaxData'])->name('document.data');
        Route::post('/save-data', [ComplianceController::class, 'saveDocumentsAjaxData'])->name('document.save.data');

        Route::get('/view/{uuid}/signed', [ComplianceController::class, 'viewSigned'])->name('document.view.signed');
        Route::get('/signed/data/{uuid}', [ComplianceController::class, 'getSignedDocumentsAjaxData'])->name('document.signed.data');
        Route::get('/reminder/{uuid}/{employee_id}', [ComplianceController::class, 'reminder'])->name('document.send.reminder');

    });
    Route::group([
        'prefix' => 'safety-incidents',
        'middleware' => 'auth',
    ], function ($router) {
        Route::get('/', [ComplianceController::class, 'safetyIncidentList'])->name('safety.incident.list');
        Route::get('/create/', [ComplianceController::class, 'safetyIncidentCreate'])->name('safety.incident.create');
        Route::get('/{id}/edit', [ComplianceController::class, 'safetyIncidentEdit'])->name('safety.incident.edit');
        Route::delete('/delete/{id}', [ComplianceController::class, 'safetyIncidentDestroy'])->name('safety.incident.destroy');

        Route::get('/data', [ComplianceController::class, 'getSafetyIncidentAjaxData'])->name('safety.incident.data');
        Route::post('/save-data', [ComplianceController::class, 'saveSafetyIncidentAjaxData'])->name('safety.incident.save.data');
        Route::put('/archive/{id}', [ComplianceController::class, 'saveSafetyIncidentArchive'])->name('safety.incident.archive');
        Route::put('/approve/{id}', [ComplianceController::class, 'saveSafetyIncidentApprove'])->name('safety.incident.approve');
        Route::get('/download/{id}/report', [ComplianceController::class, 'downloadReport'])->name('safety.incident.download');
        Route::get('/view/{id}/report', [ComplianceController::class, 'viewReport'])->name('safety.incident.view');

    });

    Route::group([
        'prefix' => 'policy',
        'middleware' => 'auth',
    ], function ($router) {
        Route::get('/', [ComplianceController::class, 'policyList'])->name('policy.list');
        Route::get('/create/', [ComplianceController::class, 'policyCreate'])->name('policy.create');
        Route::get('/{id}/edit', [ComplianceController::class, 'policyEdit'])->name('policy.edit');
        Route::delete('/delete/{id}', [ComplianceController::class, 'policyDestroy'])->name('policy.destroy');

        Route::get('/data', [ComplianceController::class, 'getPolicyAjaxData'])->name('policy.data');
        Route::post('/save-data', [ComplianceController::class, 'savePolicyAjaxData'])->name('policy.save.data');
        //Route::put('/archive/{id}', [ComplianceController::class, 'policyArchive'])->name('policy.archive');

    });
});

Route::group([
    'prefix' => 'attachments',
    'middleware' => 'auth',
], function ($router) {
    Route::delete('/delete/{attachment_id}', [AttachmentController::class, 'destroy'])->name('attachment.destroy');
});

Route::group([
    'prefix' => 'dashboard',
], function ($router) {
    Route::get('/', [DashboardController::class , 'index'])->name('dashboard');
    Route::get('/', [DashboardController::class , 'index'])->name('dashboard.home');
    Route::get('/manager', [DashboardController::class , 'managerDashboard'])->name('dashboard.manager');
    Route::get('/employee', [DashboardController::class , 'employeeDashboard'])->name('dashboard.employee');
    Route::get('/upcoming-birthdays', [DashboardController::class , 'getUpcomingBirthdays'])->name('dashboard.birthdays');
    Route::get('/team-members', [DashboardController::class , 'getTeamMembers'])->name('dashboard.teams');
    Route::get('/profile', [EmployeeController::class , 'profile'])->name('employee.profile');
    Route::get('/profile/{id}', [EmployeeController::class , 'profile'])->name('employee.profile.view');
    Route::put('/profile/update/bank/{id}', [EmployeeController::class, 'updateBank'])->name('employee.update.bank');
    Route::put('/profile/update/emergency/contact/{id}', [EmployeeController::class, 'updateOtherInfo'])->name('employee.update.emergency.contact');
    Route::put('/profile/update/info/{id}', [EmployeeController::class, 'updateOtherInfo'])->name('employee.update.info');
    Route::post('/profile/image/upload/{id}', [EmployeeController::class, 'uploadProfileImage'])->name('employee.update.profile.image');
    Route::get('/department-leaves', [DashboardController::class, 'getLeaves'])->name('calendar.leaves');
    Route::get('/surveys/{assignment}/fill', [CompanySurveyController::class, 'fill'])->name('surveys.fill');
    Route::post('/surveys/{assignment}/submit', [CompanySurveyController::class, 'submit'])->name('surveys.submit');
});

Route::group([
    'prefix' => 'onboarding',
], function ($router) {
    Route::get('/', [OnboardingController::class , 'index'])->name('onboarding.home');
    Route::get('/documents/{type}', [OnboardingController::class , 'getSignedDocuments'])->name('onboarding.documents');
    Route::post('/upload/document/{id}', [OnboardingController::class , 'uploadSignedDocuments'])->name('upload.signed.document');

});

Route::group([
    'prefix' => 'documents',
], function ($router) {
    Route::get('/', [CompanyDocumentsController::class , 'index'])->name('company.document.list');
});

Route::group([
    'prefix' => 'employee',
], function ($router) {
    Route::get('/directory', [EmployeeDirectoryController::class , 'index'])->name('employee.directory');
});

Route::group([
    'prefix' => 'performances',
], function ($router) {
    Route::get('/', [EmployeePerformanceController::class , 'index'])->name('performances.home');
    Route::post('/activity', [EmployeePerformanceController::class , 'submitReport'])->name('performance.activity.submit');
    Route::post('/activity/section', [EmployeePerformanceController::class , 'saveSectionData'])->name('performance.activity.section.save.data');
    Route::post('/activity/section/{id}/update', [EmployeePerformanceController::class , 'updateSectionData'])->name('performance.activity.section.update');
    Route::get('/activity/data', [EmployeePerformanceController::class , 'getActivities'])->name('performance.activity.data');
    Route::get('/activities/data', [EmployeePerformanceController::class , 'getManagerActivities'])->name('performance.activity.manager.data');
    Route::get('/activity/{id}/edit', [EmployeePerformanceController::class , 'edit'])->name('performance.activity.edit');
    Route::get('/activity/{activity_id}/details', [EmployeePerformanceController::class , 'viewActivityDetails'])->name('performance.activity.details');
    Route::get('/activity/assignment/data', [EmployeePerformanceController::class , 'getActivityAssignments'])->name('performance.activity.assignments.data');
    Route::get('/activity/{id}/view/report', [EmployeePerformanceController::class , 'viewReport'])->name('performance.activity.view.report');
    Route::post('/activity/store', [EmployeePerformanceController::class , 'store'])->name('performance.activity.store');
    Route::delete('/activity/section/{id}/delete', [EmployeePerformanceController::class, 'destroySection'])->name('performance.activity.section.destroy');
    Route::post('/activity/{assignment_id}/rate/report', [EmployeePerformanceController::class , 'rateReport'])->name('performance.activity.rate.report');
    Route::get('/activity/reminder/{activity_id}/{employee_id}/', [EmployeePerformanceController::class , 'reminder'])->name('performance.activity.send.reminder');


    Route::group([
        'prefix' => 'reviews',
    ], function ($router) {
        Route::get('/', [EmployeePerformanceReviewController::class , 'index'])->name('performances.review.home');
        Route::group([
            'prefix' => 'review',
        ], function ($router) {
            Route::post('/', [EmployeePerformanceReviewController::class , 'submitCycle'])->name('performance.review.submit');
            Route::get('/data', [EmployeePerformanceReviewController::class , 'getMyReviews'])->name('performance.review.my.reviews');
            Route::get('/feedbacks', [EmployeePerformanceReviewController::class , 'getFeedbacks'])->name('performance.review.feedbacks');
            Route::get('/create', [EmployeePerformanceReviewController::class , 'create'])->name('performance.review.create');
            Route::get('/{id}/edit', [EmployeePerformanceReviewController::class , 'edit'])->name('performance.review.edit');
            Route::get('/manager/data', [EmployeePerformanceReviewController::class , 'getManagerReviews'])->name('performance.review.manager.data');
            Route::get('/reminder/{activity_id}/{employee_id}/', [EmployeePerformanceReviewController::class , 'reminder'])->name('performance.review.send.reminder');
            Route::delete('/delete/{id}', [EmployeePerformanceReviewController::class, 'destroy'])->name('performance.review.destroy');

            // Goals
            Route::post('/goals', [EmployeePerformanceReviewController::class , 'submitGoals'])->name('performance.review.goals.submit');

            // Assessment
            Route::get('/assessment/{review_id}/type/{type}', [EmployeePerformanceReviewController::class , 'viewAssessment'])->name('performance.review.assessment');
            Route::get('/assessment/{review_id}/report', [EmployeePerformanceReviewController::class , 'viewAssessmentReport'])->name('performance.review.assessment.report');

            Route::post('/assessment/{review_id}/type/{type}', [EmployeePerformanceReviewController::class , 'submitAssessment'])->name('performance.review.assessment.submit');
            Route::post('/change-status', [EmployeePerformanceReviewController::class , 'changePhase'])->name('performance.review.change.phase');
            Route::post('/schedule/meeting', [EmployeePerformanceReviewController::class , 'scheduleMeeting'])->name('performance.review.schedule.meeting');

        });

    });
});


Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/secure-download/{uuid}', [AttachmentController::class, 'download'])
    ->name('secure.download')
    ->middleware('signed');

Route::get('/secure-download-direct', [AttachmentController::class, 'downloadDirect'])
    ->name('secure.download.direct')
    ->middleware('signed');

Route::get('/secure-image/{uuid}', [AttachmentController::class, 'preview'])
    ->name('secure.image.preview')
    ->middleware('signed');

Route::get('/secure-preview-direct', [AttachmentController::class, 'previewDirect'])
    ->name('secure.image.preview.direct')
    ->middleware('signed');


