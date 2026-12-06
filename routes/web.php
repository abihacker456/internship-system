<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\CompanyInternshipController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SupervisorController;
use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    return response()->json(['status' => 'ok', 'time' => now()->toISOString()]);
})->name('health');

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route(auth()->user()->role . '.dashboard');
    }
    return view('welcome');
})->name('home');

// Interface language (available to guests and authenticated users)
Route::get('/language/{locale}', [LanguageController::class, 'switch'])->name('language.switch');

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated routes
Route::middleware(['auth', 'nocache'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Shared notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');

    // Shared announcements (read-only)
    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements');

    // Student routes
    Route::middleware('role:student')->prefix('student')->name('student.')->group(function () {
        Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
        Route::get('/profile', [StudentController::class, 'profile'])->name('profile');
        Route::put('/profile', [StudentController::class, 'updateProfile'])->name('profile.update');
        Route::get('/cv', [StudentController::class, 'downloadCv'])->name('cv.download');
        Route::get('/internships', [StudentController::class, 'internships'])->name('internships');
        Route::get('/internships/{internship}', [StudentController::class, 'internshipDetail'])->name('internship.detail');
        Route::post('/internships/{internship}/apply', [StudentController::class, 'apply'])->name('internship.apply');
        Route::delete('/applications/{application}/withdraw', [StudentController::class, 'withdraw'])->name('application.withdraw');
        Route::get('/applications', [StudentController::class, 'applications'])->name('applications');
        Route::get('/logbook', [StudentController::class, 'logbook'])->name('logbook');
        Route::post('/logbook', [StudentController::class, 'storeLogbookEntry'])->name('logbook.store');
    });

    // Company routes
    Route::middleware('role:company')->prefix('company')->name('company.')->group(function () {
        Route::get('/dashboard', [CompanyController::class, 'dashboard'])->name('dashboard');
        Route::get('/profile', fn() => view('company.profile'))->name('profile');
        Route::put('/profile', [CompanyController::class, 'updateProfile'])->name('profile.update');
        Route::resource('internships', CompanyInternshipController::class)->except(['show']);
        Route::get('/internships/{internship}/applicants', [CompanyInternshipController::class, 'applicants'])->name('internships.applicants');
        Route::post('/applications/{application}/status', [CompanyInternshipController::class, 'updateApplicationStatus'])->name('applications.status');
        Route::get('/applications/{application}/cv', [CompanyInternshipController::class, 'downloadApplicantCv'])->name('applications.cv');
        Route::get('/placements/{placement}/evaluate', [EvaluationController::class, 'companyForm'])->name('placements.evaluate');
        Route::post('/placements/{placement}/evaluate', [EvaluationController::class, 'companyStore'])->name('placements.evaluate.store');
    });

    // Admin routes
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        // Companies
        Route::get('/companies', [AdminController::class, 'companies'])->name('companies');
        Route::post('/companies/{company}/approve', [AdminController::class, 'approveCompany'])->name('company.approve');
        Route::post('/companies/{company}/reject', [AdminController::class, 'rejectCompany'])->name('company.reject');

        // Users
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::post('/users/{user}/status', [AdminController::class, 'updateUserStatus'])->name('user.status');
        Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('user.delete');

        // Skills
        Route::get('/skills', [AdminController::class, 'skills'])->name('skills');
        Route::post('/skills', [AdminController::class, 'storeSkill'])->name('skills.store');
        Route::put('/skills/{skill}', [AdminController::class, 'updateSkill'])->name('skills.update');
        Route::delete('/skills/{skill}', [AdminController::class, 'deleteSkill'])->name('skills.delete');

        // Placements
        Route::get('/placements', [AdminController::class, 'placements'])->name('placements');
        Route::post('/placements', [AdminController::class, 'createPlacement'])->name('placements.store');
        Route::put('/placements/{placement}', [AdminController::class, 'updatePlacement'])->name('placements.update');
        Route::delete('/placements/{placement}', [AdminController::class, 'deletePlacement'])->name('placements.delete');
        Route::post('/placements/auto', [AdminController::class, 'autoPlacement'])->name('placements.auto');
        Route::get('/placements/export/pdf', [AdminController::class, 'exportPlacementsPdf'])->name('placements.export.pdf');
        Route::get('/placements/export/excel', [AdminController::class, 'exportPlacementsExcel'])->name('placements.export.excel');

        // Evaluations
        Route::get('/evaluations', [AdminController::class, 'evaluations'])->name('evaluations');

        // Announcements
        Route::get('/announcements', [AdminController::class, 'announcements'])->name('announcements');
        Route::post('/announcements', [AdminController::class, 'storeAnnouncement'])->name('announcements.store');
        Route::delete('/announcements/{announcement}', [AdminController::class, 'deleteAnnouncement'])->name('announcements.delete');

        // Reports
        Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
    });

    // Supervisor routes
    Route::middleware('role:supervisor')->prefix('supervisor')->name('supervisor.')->group(function () {
        Route::get('/dashboard', [SupervisorController::class, 'dashboard'])->name('dashboard');
        Route::get('/students', [SupervisorController::class, 'students'])->name('students');
        Route::get('/logbook/{placement}', [SupervisorController::class, 'logbook'])->name('logbook');
        Route::post('/logbook/{entry}/comment', [SupervisorController::class, 'addComment'])->name('logbook.comment');
        Route::get('/placements/{placement}/evaluate', [EvaluationController::class, 'supervisorForm'])->name('placements.evaluate');
        Route::post('/placements/{placement}/evaluate', [EvaluationController::class, 'supervisorStore'])->name('placements.evaluate.store');
    });
});
