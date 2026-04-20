<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AlsintanController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\IncidentController;
use App\Models\Alsintan;
use App\Models\Transaction;
use App\Models\Incident;
use App\Models\User;

// ==========================================
// 1. PINTU GERBANG UTAMA
// ==========================================
Route::get('/', function () {
    if (Auth::check()) {
        $role = strtolower((string) Auth::user()->role);

        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($role === 'operator') {
            return redirect()->route('operator.chat.index');
        }

        return redirect()->route('chat.index');
    }

    return view('landing');
})->name('home');

// Kalau settings ada, load
if (file_exists(__DIR__ . '/settings.php')) {
    require __DIR__ . '/settings.php';
}

// ==========================================
// 2. ROUTE GUEST
// ==========================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// ==========================================
// 3. ROUTE TERPROTEKSI
// ==========================================
Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // =========================
    // AREA ADMIN
    // =========================
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard', [
                'totalAlat' => Alsintan::sum('total_stock'),
                'pinjamAktif' => Transaction::whereIn('status', ['approved', 'active'])->count(),
                'laporanPending' => Incident::where('status', 'pending')->count(),
                'totalUser' => User::where('role', 'user')->count(),
                'recentTransactions' => Transaction::with(['user', 'alsintan'])->latest()->take(5)->get(),
            ]);
        })->name('dashboard');

        Route::resource('alsintan', AlsintanController::class);
        Route::resource('transaction', TransactionController::class)->only(['index', 'show', 'update']);
        Route::resource('incident', IncidentController::class)->only(['index', 'show', 'update']);
    });

    // =========================
    // AREA OPERATOR (CHAT)
    // =========================
    Route::prefix('operator')->name('operator.')->group(function () {
        Route::get('/chat', [ChatController::class, 'operatorIndex'])->name('chat.index');
        Route::get('/chat/{chat_id}', [ChatController::class, 'operatorShow'])->name('chat.show');
    });

    // =========================
    // AREA CHAT USER / PETANI
    // =========================
    Route::prefix('chat')->name('chat.')->group(function () {
        Route::get('/', [ChatController::class, 'index'])->name('index');
        Route::post('/start', [ChatController::class, 'startChat'])->name('start');
        Route::get('/{chat_id}', [ChatController::class, 'show'])->name('show');

        // fitur batch chat lengkap
        Route::get('/{chat_id}/messages/older', [ChatController::class, 'olderMessages'])->name('messages.older');
        Route::post('/{chat_id}/read', [ChatController::class, 'markAsRead'])->name('read');
        Route::post('/{chat_id}/send', [ChatController::class, 'sendMessage'])->name('send');
        Route::delete('/message/{mid}', [ChatController::class, 'deleteMessage'])->name('message.delete');
    });
});