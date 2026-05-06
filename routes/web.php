<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PostController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;

/*
|--------------------------------------------------------------------------
| Auth
|--------------------------------------------------------------------------
*/
Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

Route::get('/forgot-password', fn() => view('admin.password'))->name('password.request');

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| صفحات الخطأ
|--------------------------------------------------------------------------
*/
Route::get('/404', fn() => view('admin.404'));
Route::get('/401', fn() => view('admin.401'));
Route::get('/500', fn() => view('admin.500'));

/*
|--------------------------------------------------------------------------
| Dashboard (بدل /admin)
|--------------------------------------------------------------------------
*/
// Route::get('/admin/users', [UserController::class, 'index'])
//     ->name('admin.users.create');
// Route::get('/admin', [UserController::class, 'index'])->name('admin.index');
/*
|--------------------------------------------------------------------------
| Admin (بدون prefix)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->group(function () {

    // المستخدمين
    Route::get('/', [UserController::class, 'index'])->name('index');

    Route::get('/admin/create', [UserController::class, 'create'])->name('admin.create_user');
    // Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::post('admin/users', [UserController::class, 'store'])
    ->name('admin.users.store');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('admin.users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('admin.posts.destroy');

    // بوستات مستخدم
    Route::get('/users/{userId}/posts', [AdminPostController::class, 'userPosts'])->name('users.posts');
    Route::get('/users/{userId}/posts/create', [AdminPostController::class, 'createForUser'])->name('users.posts.create');
    Route::post('/users/{userId}/posts', [AdminPostController::class, 'storeForUser'])->name('users.posts.store');

    // البوستات
    Route::put('/posts/{id}', [AdminPostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{id}', [AdminPostController::class, 'destroy'])->name('posts.destroy');

    // صفحات إضافية
    Route::get('/layout-sidenav-light', fn() => view('admin.layout-sidenav-light'));
    Route::get('/layout-static', fn() => view('admin.layout-static'));
    Route::get('/charts', fn() => view('admin.charts'));
    Route::get('/tables', fn() => view('admin.tables'));
    Route::get('/posts/{id}/edit', [AdminPostController::class, 'edit'])->name('admin.post_edit');
    Route::get('/posts', [AdminPostController::class, 'index'])->name('admin.posts_all');
        Route::put('/posts/{id}', [AdminPostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{id}', [AdminPostController::class, 'destroy'])->name('posts.destroy');
    Route::get('/posts/create', [AdminPostController::class, 'create_add_post'])->name('admin.add_post_view');
Route::post('/posts', [AdminPostController::class, 'store_add_post'])->name('admin.add_post');
Route::get('/admin/users/{user}/edit', [UserController::class, 'edit'])
    ->name('admin.users.edit');
    Route::delete('/admin/users/{user}', [UserController::class, 'destroy'])
    ->name('admin.users.destroy');
});


Route::middleware(['auth'])->group(function () {
    Route::get('user/dashboard', [PostController::class, 'dashboard'])->name('user.dashboard');
    Route::get('user/my_posts', [PostController::class, 'myPosts'])->name('my_posts');
    Route::get('user/create_post', [PostController::class, 'create'])->name('create_post_user');
    Route::post('user/posts', [PostController::class, 'store'])->name('store_post_user');
    Route::get('user/posts/{id}/edit', [PostController::class, 'edit'])->name('edit_post_user');
    Route::put('user/posts/{id}', [PostController::class, 'update'])->name('update_post_user');
    Route::delete('user/posts/{id}', [PostController::class, 'destroy'])->name('destroy_post_user');
});
