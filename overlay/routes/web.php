<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ConversationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KnowledgeController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('landing');

// Public customer chat (no login). The message endpoint is excluded from CSRF in
// bootstrap/app.php so the chat also works inside an embedded iframe where browsers
// block cookies; conversations are protected by an unguessable token and requests
// are rate limited per IP.
Route::get('/a/{slug}', [ChatController::class, 'show'])->name('chat.show');
Route::post('/a/{slug}/message', [ChatController::class, 'send'])
    ->middleware('throttle:20,1')
    ->name('chat.send');
Route::get('/a/{slug}/poll', [ChatController::class, 'poll'])
    ->middleware('throttle:60,1')
    ->name('chat.poll');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:8,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:6,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/knowledge', [KnowledgeController::class, 'index'])->name('knowledge.index');
    Route::get('/knowledge/new', [KnowledgeController::class, 'create'])->name('knowledge.create');
    Route::post('/knowledge', [KnowledgeController::class, 'store'])->name('knowledge.store');
    Route::post('/knowledge/import', [KnowledgeController::class, 'import'])->name('knowledge.import');
    Route::get('/knowledge/{id}/edit', [KnowledgeController::class, 'edit'])->name('knowledge.edit');
    Route::put('/knowledge/{id}', [KnowledgeController::class, 'update'])->name('knowledge.update');
    Route::delete('/knowledge/{id}', [KnowledgeController::class, 'destroy'])->name('knowledge.destroy');

    Route::get('/inbox', [ConversationController::class, 'index'])->name('conversations.index');
    Route::get('/inbox/{id}', [ConversationController::class, 'show'])->name('conversations.show');
    Route::post('/inbox/{id}/reply', [ConversationController::class, 'reply'])->name('conversations.reply');
    Route::post('/inbox/{id}/status', [ConversationController::class, 'status'])->name('conversations.status');
    Route::post('/inbox/{id}/resolve', [ConversationController::class, 'resolve'])->name('conversations.resolve');

    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::put('/tickets/{id}', [TicketController::class, 'update'])->name('tickets.update');

    Route::get('/leads', [LeadController::class, 'index'])->name('leads.index');
    Route::get('/leads/export', [LeadController::class, 'export'])->name('leads.export');

    Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
});
