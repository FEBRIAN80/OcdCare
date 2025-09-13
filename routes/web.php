<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Admin routes
    Route::middleware(['role:admin'])->prefix('admin')->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');
        
        // User Management
        Route::resource('users', App\Http\Controllers\Admin\UserController::class, ['as' => 'admin']);
        
        // Exercise Management
        Route::resource('exercises', App\Http\Controllers\Admin\ExerciseController::class, ['as' => 'admin']);
        Route::post('/exercises/{exercise}/toggle-status', [App\Http\Controllers\Admin\ExerciseController::class, 'toggleStatus'])
            ->name('admin.exercises.toggle-status');
        
        // Article Management
        Route::resource('articles', App\Http\Controllers\Admin\ArticleController::class, ['as' => 'admin']);
        Route::post('/articles/{article}/publish', [App\Http\Controllers\Admin\ArticleController::class, 'togglePublish'])
            ->name('admin.articles.publish');
        
        // Quote Management
        Route::resource('quotes', App\Http\Controllers\Admin\QuoteController::class, ['as' => 'admin']);
        
        // Analytics
        Route::get('/analytics', [App\Http\Controllers\Admin\AnalyticsController::class, 'index'])->name('admin.analytics');
        Route::get('/analytics/export', [App\Http\Controllers\Admin\AnalyticsController::class, 'export'])->name('admin.analytics.export');
    });

    // User routes
    Route::middleware(['role:user'])->group(function () {
        Route::get('/dashboard', [App\Http\Controllers\User\DashboardController::class, 'index'])->name('dashboard');
        
        // Progress Tracking
        Route::get('/progress', [App\Http\Controllers\User\ProgressController::class, 'index'])->name('user.progress');
        Route::post('/progress/symptoms', [App\Http\Controllers\User\ProgressController::class, 'logSymptoms'])->name('user.symptoms.log');
        
        // Exercises
        Route::get('/exercises', [App\Http\Controllers\User\ExerciseController::class, 'index'])->name('user.exercises');
        Route::get('/exercises/{exercise}', [App\Http\Controllers\User\ExerciseController::class, 'show'])->name('user.exercises.show');
        Route::post('/exercises/{exercise}/complete', [App\Http\Controllers\User\ExerciseController::class, 'complete'])->name('user.exercises.complete');
        Route::get('/exercises/{exercise}/history', [App\Http\Controllers\User\ExerciseController::class, 'history'])->name('user.exercises.history');
        
        // Journal
        Route::resource('journal', App\Http\Controllers\User\JournalController::class, ['as' => 'user']);
        Route::get('/journal/calendar', [App\Http\Controllers\User\JournalController::class, 'calendar'])->name('user.journal.calendar');
        
        // Resources
        Route::get('/resources', [App\Http\Controllers\User\ResourceController::class, 'index'])->name('user.resources');
        Route::get('/resources/articles/{article}', [App\Http\Controllers\User\ResourceController::class, 'showArticle'])->name('user.articles.show');
        Route::get('/resources/search', [App\Http\Controllers\User\ResourceController::class, 'search'])->name('user.resources.search');
        
        // Community
        Route::get('/community', [App\Http\Controllers\User\CommunityController::class, 'index'])->name('user.community');
        Route::resource('community/topics', App\Http\Controllers\User\ForumTopicController::class, ['as' => 'user']);
        Route::resource('community/replies', App\Http\Controllers\User\ForumReplyController::class, ['as' => 'user']);
        
        // Profile & Settings
        Route::get('/profile/settings', [App\Http\Controllers\User\ProfileController::class, 'settings'])->name('user.profile.settings');
        Route::post('/profile/settings', [App\Http\Controllers\User\ProfileController::class, 'updateSettings'])->name('user.profile.update-settings');
        Route::post('/profile/notifications', [App\Http\Controllers\User\ProfileController::class, 'updateNotifications'])->name('user.profile.notifications');
    });

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
