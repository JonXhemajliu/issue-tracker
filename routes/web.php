<?php

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\IssueController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('projects.index');
});

Route::get('/dashboard', function () {
    return redirect()->route('projects.index');
})->middleware(['auth', 'verified'])->name('dashboard');

// Public routes
Route::get('projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('issues', [IssueController::class, 'index'])->name('issues.index');

// Auth required
Route::middleware('auth')->group(function () {
    Route::resource('projects', ProjectController::class)->except(['index']);
    Route::resource('issues', IssueController::class)->except(['index']);
    Route::get('tags', [TagController::class, 'index'])->name('tags.index');
    Route::post('tags', [TagController::class, 'store'])->name('tags.store');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// AJAX routes
Route::post('issues/{issue}/tags/attach', [TagController::class, 'attach'])->name('tags.attach');
Route::delete('issues/{issue}/tags/{tag}/detach', [TagController::class, 'detach'])->name('tags.detach');
Route::get('issues/{issue}/comments', [CommentController::class, 'index'])->name('comments.index');
Route::post('issues/{issue}/comments', [CommentController::class, 'store'])->name('comments.store');
Route::post('issues/{issue}/users/attach', [IssueController::class, 'attachUser'])->name('issues.attach-user');
Route::delete('issues/{issue}/users/{user}/detach', [IssueController::class, 'detachUser'])->name('issues.detach-user');

require __DIR__.'/auth.php';