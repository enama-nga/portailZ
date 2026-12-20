<?php


use App\Http\Controllers\DataController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PartenaireController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;

/*
Route::get('/', function () {
    return view('welcome');
}); */

Route::post('/lang/switch', [LanguageController::class, 'switch'])->name('lang.switch');
// Public / Guest Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

// Protected Routes (Authenticated Users Only)
Route::middleware('auth')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');

    Route::get('/partenaires', [PartenaireController::class, 'index'])->name('partenaires.index');
    Route::get('/users', [UserController::class, 'index'])->name('users.index');

    Route::get('/data', [DataController::class, 'index'])->name('data.index');
    Route::get('/data/create', [DataController::class, 'create'])->name('data.create');
    Route::post('/data', [DataController::class, 'store'])->name('data.store');
    Route::get('/data/{data}', [DataController::class, 'show'])->name('data.show');
    Route::put('/data/{data}', [DataController::class, 'update'])->name('data.update');
    Route::delete('/data/{data}', [DataController::class, 'destroy'])->name('data.destroy');
    Route::get('/data/{data}/download', [DataController::class, 'download'])->name('data.download');
    Route::patch('/data/{data}/status', [DataController::class, 'updateStatus'])->name('data.status');
    Route::get('/notifications/{id}/read', [NotificationController::class, 'read'])->name('notifications.read');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.markAllRead');
    Route::view('/privacy-policy', 'pages.privacy-policy')->name('privacy.policy');
    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit.index');
    Route::get('/audit-logs/export', [AuditLogController::class, 'export'])->name('audit.export');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
    Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

    Route::get('/preferences', [ProfileController::class, 'edit'])->name('profile.preferences');
    Route::put('/preferences', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/preferences/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});
