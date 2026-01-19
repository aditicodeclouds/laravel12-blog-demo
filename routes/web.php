<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\Admin\CommentController as AdminCommentController;
use App\Http\Controllers\Admin\PasswordResetController;

/*
|--------------------------------------------------------------------------
| Public Pages
|--------------------------------------------------------------------------
*/

Route::get('/', [PageController::class, 'home'])->name('home');


Route::get('/posts/load', [PostController::class, 'load'])->name('posts.load');
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');

/*
|--------------------------------------------------------------------------
| Comments (Auth Users)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::post('/posts/{post}/comments', [CommentController::class, 'store'])
        ->name('comments.store');
    Route::patch('/comments/{comment}', [CommentController::class, 'update'])
        ->name('comments.update');
});

/*
|--------------------------------------------------------------------------
| User Dashboard & Profile
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    $user = auth()->user();

    return view('dashboard', [
        'totalComments' => $user->comments()->count(),
        'rejectedComments' => $user->comments()->where('status', 'rejected')->count(),
        'totalPosts' => $user->posts()->count(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        Route::get('/profile', [AdminProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::patch('/profile', [AdminProfileController::class, 'update'])
            ->name('profile.update');

        Route::resource('/posts', AdminPostController::class);

        Route::patch('/profile/password', [AdminProfileController::class, 'updatePassword'])
            ->name('profile.password.update');

        Route::post('/comments/{comment}/reject', 
            [AdminCommentController::class, 'reject']
        )->name('comments.reject');
        Route::post('/comments/{comment}/approve', 
            [AdminCommentController::class, 'approve']
        )->name('comments.approve');
});

require __DIR__.'/auth.php';
