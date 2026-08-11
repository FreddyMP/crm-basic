<?php

use App\Http\Controllers\AgentController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\AutomationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\WhatsappController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [RegisterController::class, 'register']);

// Authenticated Routes
Route::middleware(['auth'])->group(function () {
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Leads
    Route::get('/leads/kanban', [LeadController::class, 'kanban'])->name('leads.kanban');
    Route::post('/leads/{lead}/stage', [LeadController::class, 'updateStage'])->name('leads.stage.update');
    Route::post('/leads/{lead}/note', [LeadController::class, 'addNote'])->name('leads.note.store');
    Route::resource('leads', LeadController::class);

    // Properties
    Route::resource('properties', PropertyController::class);

    // Agents
    Route::post('/agents/{agent}/toggle-active', [AgentController::class, 'toggleActive'])->name('agents.toggle-active');
    Route::resource('agents', AgentController::class);

    // Tasks
    Route::post('/tasks/{task}/complete', [TaskController::class, 'markAsCompleted'])->name('tasks.complete');
    Route::resource('tasks', TaskController::class)->except(['create', 'edit']);

    // Automations
    Route::post('/automations/{automation}/toggle', [AutomationController::class, 'toggle'])->name('automations.toggle');
    Route::get('/automations', [AutomationController::class, 'index'])->name('automations.index');
    Route::get('/automations/{automation}', [AutomationController::class, 'show'])->name('automations.show');

    // WhatsApp
    Route::get('/whatsapp', [WhatsappController::class, 'index'])->name('whatsapp.index');

    // Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
});
