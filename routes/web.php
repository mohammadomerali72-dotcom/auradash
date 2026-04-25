<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AIController;
use Illuminate\Support\Facades\Route;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;

/* --- PUBLIC --- */
Route::get('/', function () { return view('welcome'); });
Route::get('/features', function () { return view('features'); })->name('features');

/* --- PROTECTED CORE --- */
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', function () {
        $stats = [
            'total_chats' => Message::where('user_id', Auth::id())->count(),
            'last_chat' => Message::where('user_id', Auth::id())->latest()->first(),
        ];
        return view('dashboard', compact('stats'));
    })->name('dashboard');

    // AI Chat
    Route::get('/ai-chat', function () {
        $messages = Message::where('user_id', Auth::id())->latest()->take(20)->get()->reverse();
        return view('ai-chat', compact('messages'));
    })->name('ai-chat');

    // Analytics
    Route::get('/analytics', function () {
        $data = Message::where('user_id', Auth::id())->selectRaw('DATE(created_at) as date, COUNT(*) as count')->groupBy('date')->orderBy('date', 'ASC')->get();
        $totalExecutions = Message::where('user_id', Auth::id())->count();
        return view('analytics', ['labels' => $data->pluck('date'), 'counts' => $data->pluck('count'), 'totalExecutions' => $totalExecutions]);
    })->name('analytics');

    // Actions
    Route::post('/ai/chat', [AIController::class, 'chat'])->name('ai.chat');
    Route::post('/ai/clear-history', [AIController::class, 'clearHistory'])->name('ai.clear');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';