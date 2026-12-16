<?php


use App\Http\Controllers\DataController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PartenaireController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LanguageController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
Route::get('/', function () {
    return view('welcome');
}); */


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

    
    // Cliquer sur une notification : la marque comme lue et redirige vers le transfert
    Route::get('/notifications/{id}/read', function ($id) {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->markAsRead();
        return redirect($notification->data['url'] ?? '/');
    })->name('notifications.read');

    // Tout marquer comme lu
    Route::post('/notifications/mark-all-read', function () {
        Auth::user()->unreadNotifications->markAsRead();
        return back();
    })->name('notifications.markAllRead');
    Route::view('/privacy-policy', 'pages.privacy-policy')->name('privacy.policy');
    Route::post('/lang/switch', [LanguageController::class, 'switch'])->name('lang.switch');

});




