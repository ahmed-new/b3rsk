<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Broadcast;

use App\Http\Middleware\RoleMiddleware;

use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\FinanceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\DeletionController;
use App\Http\Controllers\Admin\UserNoteController;
use App\Http\Controllers\Admin\AdminNotificationController;
use App\Http\Controllers\Admin\AdminLoginController;
use App\Http\Controllers\Admin\SuperAdminController;
use App\Http\Controllers\Admin\MediatorAdminController;
use App\Http\Controllers\Admin\MediatorManagerController;
use App\Http\Controllers\Admin\AccountManagerController;
use App\Http\Controllers\Admin\AccountRequestController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AccountManagerUserController;
use App\Http\Controllers\Admin\FemaleProfileAdminController;
use App\Http\Controllers\Admin\AdminContactRequestController;
use App\Http\Controllers\Admin\QuestionnaireMasterQuestionController;

/* =========================================================
   Admin Panel لوحة الأدمن
========================================================= */
Route::prefix('admin')->group(function () {

    Route::get('/login', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AdminLoginController::class, 'login'])->name('admin.login.post');
    Route::post('/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');

    Route::get('/', function () {
        return redirect()->route('admin.login');
    });

    Route::middleware(['auth:admin'])->group(function () {

        Route::get('/notifications', [AdminNotificationController::class, 'index'])
            ->name('admin.notifications.index');
        Route::get('/notifications/unread', [AdminNotificationController::class, 'unread'])
            ->name('admin.notifications.unread');
        Route::post('/notifications/read/{id}', [AdminNotificationController::class, 'markAsRead'])
            ->name('admin.notifications.read');
        Route::post('/notifications/mark-all-read', [AdminNotificationController::class, 'markAllRead'])
            ->name('admin.notifications.markAllRead');

        Route::middleware([RoleMiddleware::class . ':Super Admin'])->group(function () {
            Route::get('/super-dashboard', [AdminDashboardController::class, 'superAdmin'])->name('admin.super.dashboard');
        });

        Route::middleware([RoleMiddleware::class . ':Ops Admin'])->group(function () {
            Route::get('/ops-dashboard', [AdminDashboardController::class, 'opsAdmin'])->name('admin.ops.dashboard');
        });

        Route::middleware([RoleMiddleware::class . ':Reviewer'])->group(function () {
            Route::get('/reviewer-dashboard', [AdminDashboardController::class, 'reviewer'])->name('admin.reviewer.dashboard');
        });

        Route::middleware([RoleMiddleware::class . ':Finance'])->group(function () {
            Route::get('/finance-dashboard', [AdminDashboardController::class, 'finance'])->name('admin.finance.dashboard');
        });

        Route::middleware([RoleMiddleware::class . ':Support'])->group(function () {
            Route::get('/support-dashboard', [AdminDashboardController::class, 'support'])->name('admin.support.dashboard');
        });

        Route::middleware([RoleMiddleware::class . ':Account Manager'])->group(function () {
            Route::get('/account-dashboard', [AdminDashboardController::class, 'accountManager'])->name('admin.account.dashboard');
        });

        Route::middleware([RoleMiddleware::class . ':Mediator Manager'])->group(function () {
            Route::get('/mediator-dashboard', [AdminDashboardController::class, 'mediatorManager'])->name('admin.mediator.dashboard');
        });
    });
});

/* =========================================================
   Super Admin Resources
========================================================= */
Route::middleware(['auth:admin', RoleMiddleware::class . ':Super Admin'])->group(function () {

    Route::resource('admin/users', UserController::class)->names('admin.users');
    Route::resource('admin/roles', RoleController::class)->names('admin.roles');

    Route::get('admin/settings', [SettingController::class, 'index'])->name('admin.settings.index');
    Route::post('admin/settings', [SettingController::class, 'update'])->name('admin.settings.update');

    Route::get('admin/reports', [ReportController::class, 'index'])->name('admin.reports.index');

    Route::prefix('admin')->group(function () {
        Route::resource('questionnaire/questions', QuestionnaireMasterQuestionController::class);

        Route::get('questionnaire/questions', [QuestionnaireMasterQuestionController::class, 'index'])
            ->name('admin.questionnaire.questions.index');
        Route::get('questionnaire/questions/create', [QuestionnaireMasterQuestionController::class, 'create'])
            ->name('admin.questionnaire.questions.create');
        Route::post('questionnaire/questions', [QuestionnaireMasterQuestionController::class, 'store'])
            ->name('admin.questionnaire.questions.store');
        Route::get('questionnaire/questions/{question}/edit', [QuestionnaireMasterQuestionController::class, 'edit'])
            ->name('admin.questionnaire.questions.edit');
        Route::put('questionnaire/questions/{question}', [QuestionnaireMasterQuestionController::class, 'update'])
            ->name('admin.questionnaire.questions.update');
        Route::delete('questionnaire/questions/{question}', [QuestionnaireMasterQuestionController::class, 'destroy'])
            ->name('admin.questionnaire.questions.destroy');
    });

    Route::get('admin/contact-requests', [AdminContactRequestController::class, 'index'])
        ->name('admin.contact_requests.index');
    Route::put('contact-requests/{id}/status', [AdminContactRequestController::class, 'updateStatus'])
        ->name('admin.contact_requests.updateStatus');
});

/* =========================================================
   Admin: User Notes
========================================================= */
Route::middleware(['auth:admin', RoleMiddleware::class . ':Super Admin'])->group(function () {

    Route::get('admin/users/{userId}/notes', [UserNoteController::class, 'getNotes'])
        ->name('admin.users.notes.get');
    Route::post('admin/user-notes', [UserNoteController::class, 'store'])
        ->name('admin.users.notes.store');
    Route::put('admin/user-notes/{noteId}', [UserNoteController::class, 'update'])
        ->name('admin.users.notes.update');
    Route::delete('admin/user-notes/{noteId}', [UserNoteController::class, 'destroy'])
        ->name('admin.users.notes.destroy');

    Route::post('admin/users/{userId}/toggle-block', [UserNoteController::class, 'toggleBlock'])
        ->name('admin.users.toggle-block');
});

/* =========================================================
   Admin: Deletion Requests
========================================================= */
Route::middleware(['auth:admin'])->prefix('admin')->group(function () {
    Route::get('/deletion-requests', [DeletionController::class, 'index'])
        ->name('admin.deletion.requests.index');
    Route::get('/deletion-requests/{id}', [DeletionController::class, 'show'])
        ->name('admin.deletion.requests.show');
    Route::post('/deletion-requests/{id}/approve', [DeletionController::class, 'approve'])
        ->name('admin.deletion.requests.approve');
    Route::post('/deletion-requests/{id}/reject', [DeletionController::class, 'reject'])
        ->name('admin.deletion.requests.reject');
});

/* =========================================================
   Reports
========================================================= */
Route::get('admin/reports/user-growth', [ReportController::class, 'userGrowth'])->name('admin.reports.userGrowth');
Route::get('admin/reports/user-growth/export', [ReportController::class, 'exportUserGrowth'])->name('admin.reports.exportUserGrowth');

Route::get('admin/reports/mediator-growth', [ReportController::class, 'mediatorGrowth'])->name('admin.reports.mediatorGrowth');
Route::get('admin/reports/mediator-growth/export', [ReportController::class, 'exportMediatorGrowth'])->name('admin.reports.exportMediatorGrowth');

/* =========================================================
   Mediators (Admin)
========================================================= */
Route::middleware(['auth:admin', RoleMiddleware::class . ':Super Admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('mediators', [MediatorAdminController::class, 'index'])->name('mediators.index');
        Route::get('mediators/{id}', [MediatorAdminController::class, 'show'])->name('mediators.show');
        Route::get('females/{profile_id}', [FemaleProfileAdminController::class, 'show'])->name('females.show');
    });

/* =========================================================
   Account Manager area
========================================================= */
Route::middleware(['auth:admin', RoleMiddleware::class . ':Account Manager'])
    ->prefix('admin/account-manager')
    ->name('admin.account.')
    ->group(function () {

        Route::get('/dashboard', [AccountManagerController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [AccountManagerUserController::class, 'index'])->name('users');
        Route::get('/user/{id}', [AccountManagerController::class, 'showUser'])->name('user.show');
        Route::post('/user/{id}/update-status', [AccountManagerController::class, 'updateUserStatus'])->name('user.updateStatus');
    });

Route::middleware(['auth:admin', RoleMiddleware::class . ':Account Manager'])->group(function () {
    Route::get('/admin/account/requests', [AccountRequestController::class, 'index'])
        ->name('admin.account.requests');
    Route::put('/admin/account/requests/{id}/status', [AccountRequestController::class, 'updateStatus'])
        ->name('admin.account.requests.updateStatus');
    Route::get('/admin/account/requests/{id}', [AccountRequestController::class, 'show'])
        ->name('admin.account.requests.show');

    Route::get('/users/create', [AccountManagerUserController::class, 'create'])
        ->name('admin.account_manager.users.create');
    Route::post('/users/store', [AccountManagerUserController::class, 'store'])
        ->name('admin.account_manager.users.store');

    Route::get('/admin/account/users/import/template/{role}', [AccountManagerUserController::class, 'downloadImportTemplate'])
        ->name('admin.account_manager.users.import.template');
    Route::post('/admin/account/users/import/{role}', [AccountManagerUserController::class, 'importUsers'])
        ->name('admin.account_manager.users.import');

    Route::get('/admin/account/supervised-users', [AccountManagerUserController::class, 'supervisedUsers'])
        ->name('admin.account.supervised.users');

    Route::get('/admin/account/users/{user}/edit', [AccountManagerUserController::class, 'edit'])
        ->name('admin.account.users.edit');

    Route::put('/admin/account/users/{user}', [AccountManagerUserController::class, 'update'])
        ->name('admin.account_manager.users.update');

    Route::get('/admin/account/reports', [AccountManagerController::class, 'reports'])
        ->name('admin.account.reports');
});

Route::middleware(['auth:admin', RoleMiddleware::class . ':Account Manager'])->group(function () {
    Route::get('/admin/account/assigned-users/export', [AccountManagerController::class, 'exportAssignedUsers'])
        ->name('admin.account.export.assignedUsers');
    Route::get('/admin/account/supervised-users/export', [AccountManagerController::class, 'exportSupervisedUsers'])
        ->name('admin.account.export.supervisedUsers');
});

/* =========================================================
   Super Admin - account managers assignment
========================================================= */
Route::prefix('admin/super-admin')
    ->middleware(['auth:admin', RoleMiddleware::class . ':Super Admin'])
    ->name('admin.superadmin.')
    ->group(function () {

        Route::get('/account-managers', [SuperAdminController::class, 'listAccountManagers'])->name('account-managers.list');
        Route::get('/account-manager/{id}/users', [SuperAdminController::class, 'listUsersByManager'])->name('account-manager.users');
        Route::post('/user/{userId}/assign-account-manager', [SuperAdminController::class, 'assignAccountManager'])->name('user.assign-account-manager');
    });

Route::post('/admin/user/{user}/assign-account-manager', [UserController::class, 'assignAccountManager'])
    ->name('admin.user.assign-account-manager');

/* =========================================================
   Finance
========================================================= */
Route::prefix('admin/finance')->group(function () {
    Route::get('dashboard', [FinanceController::class, 'dashboard'])->name('admin.finance.dashboard');
    Route::get('show/{id}', [FinanceController::class, 'show'])->name('admin.finance.show');
    Route::get('accept/{id}', [FinanceController::class, 'accept'])->name('admin.finance.accept');
    Route::get('reject/{id}', [FinanceController::class, 'reject'])->name('admin.finance.reject');
    Route::get('reports', [FinanceController::class, 'reports'])->name('admin.finance.reports');
    Route::get('requests', [FinanceController::class, 'requests'])->name('admin.finance.requests');
});
Route::get('admin/finance/export', [FinanceController::class, 'export'])->name('admin.finance.export');

/* =========================================================
   Mediator Manager
========================================================= */
Route::middleware(['auth:admin', RoleMiddleware::class . ':Mediator Manager'])
    ->prefix('admin/mediator-manager')
    ->name('admin.mediator_manager.')
    ->group(function () {

        Route::get('mediators', [MediatorManagerController::class, 'index'])->name('mediators.index');
        Route::get('mediators/{id}', [MediatorManagerController::class, 'show'])->name('mediators.show');

        Route::get('reports', [MediatorManagerController::class, 'reports'])->name('reports');
        Route::get('reports/export', [MediatorManagerController::class, 'export'])->name('export');
    });

/* =========================================================
   Missing Named Routes Aliases
========================================================= */
Route::middleware(['auth:admin', RoleMiddleware::class . ':Super Admin'])->group(function () {

    Route::get('admin/questionnaire-user-questions', [QuestionnaireMasterQuestionController::class, 'index'])
        ->name('admin.questionnaire_user_questions.index');

    Route::get('admin/questionnaire-user-questions/create', [QuestionnaireMasterQuestionController::class, 'create'])
        ->name('admin.questionnaire_user_questions.create');

    Route::post('admin/questionnaire-user-questions', [QuestionnaireMasterQuestionController::class, 'store'])
        ->name('admin.questionnaire_user_questions.store');

    Route::get('admin/questionnaire-user-questions/{question}/edit', [QuestionnaireMasterQuestionController::class, 'edit'])
        ->name('admin.questionnaire_user_questions.edit');

    Route::put('admin/questionnaire-user-questions/{question}', [QuestionnaireMasterQuestionController::class, 'update'])
        ->name('admin.questionnaire_user_questions.update');

    Route::delete('admin/questionnaire-user-questions/{question}', [QuestionnaireMasterQuestionController::class, 'destroy'])
        ->name('admin.questionnaire_user_questions.destroy');

    Route::post('admin/questionnaire-user-questions/reorder', [QuestionnaireMasterQuestionController::class, 'reorder'])
        ->name('admin.questionnaire_user_questions.reorder');

    Route::get('admin/questionnaire-user-questions/available-orders', [QuestionnaireMasterQuestionController::class, 'getAvailableOrders'])
        ->name('admin.questionnaire_user_questions.getAvailableOrders');
});

/* =========================================================
   Broadcasting
========================================================= */
Broadcast::routes(['middleware' => ['web', 'auth:admin']]);
require base_path('routes/channels.php');

/* =========================================================
   Extra routes
========================================================= */
Route::middleware('auth')->prefix('mediator')->group(function () {
    Route::get('/contact-requests', [MediatorDashboardController::class, 'contactRequests'])
        ->name('mediator.contactRequests');
});

Route::post('/admin/account_manager/hide-compatible-user/{userId}', [AccountManagerController::class, 'hideCompatibleUser'])
    ->middleware(['auth:admin']);

Route::prefix('admin')->name('admin.')->middleware(['auth:admin', RoleMiddleware::class . ':Super Admin'])->group(function () {
    Route::resource('admins', \App\Http\Controllers\Admin\AdminController::class);
});

Route::get('/admin/super-admin/account-managers/create', [\App\Http\Controllers\Admin\AdminController::class, 'create'])
    ->name('admin.superadmin.account-managers.create');

Route::post('/admin/super-admin/account-managers/store', [\App\Http\Controllers\Admin\AdminController::class, 'store'])
    ->name('admin.superadmin.account-managers.store');