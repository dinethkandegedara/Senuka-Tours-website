<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\BlogCategoryController as AdminBlogCategoryController;
use App\Http\Controllers\Admin\BlogPostController as AdminBlogPostController;
use App\Http\Controllers\Admin\BlogTagController as AdminBlogTagController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ModulePlaceholderController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\MediaController;
use App\Models\BlogPost;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Frontend Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return response()->file(public_path('index.html'));
})->name('home');

// Public Storage Media Delivery (Uploaded blog & category images)
Route::get('/media/{path}', [MediaController::class, 'show'])
    ->where('path', '.*')
    ->name('media.public');

// Dynamic Public Blog Routes
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/category/{slug}', [BlogController::class, 'category'])->name('blog.category');
Route::get('/blog/tag/{slug}', [BlogController::class, 'tag'])->name('blog.tag');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

// Legacy HTML template URL redirects for seamless navigation compatibility
Route::get('/blog.html', fn () => redirect()->route('blog.index', [], 301));
Route::get('/blog-details.html', function () {
    $latest = BlogPost::published()->orderByDesc('published_at')->first();
    return $latest
        ? redirect()->route('blog.show', $latest->slug)
        : redirect()->route('blog.index');
});

/*
|--------------------------------------------------------------------------
| Custom Admin Authentication Routes (Obscure URL: /control-center-login)
|--------------------------------------------------------------------------
*/
Route::prefix('control-center-login')->group(function () {
    Route::get('/', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/', [AdminAuthController::class, 'login'])->name('admin.login.submit');
});

Route::post('control-center-logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

/*
|--------------------------------------------------------------------------
| Protected Administration Panel Routes
|--------------------------------------------------------------------------
*/
Route::prefix('control-center')->middleware(['admin.auth'])->group(function () {
    // Dashboard (All active admins)
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');

    // Super Admin Only: Admin User Management
    Route::middleware(['super.admin'])->group(function () {
        Route::resource('users', AdminUserController::class)->names([
            'index' => 'admin.users.index',
            'create' => 'admin.users.create',
            'store' => 'admin.users.store',
            'edit' => 'admin.users.edit',
            'update' => 'admin.users.update',
            'destroy' => 'admin.users.destroy',
        ]);
        Route::patch('users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('admin.users.toggle-status');
    });

    // Blog Management System (Protected by manage_blog permission; Super Admin bypasses automatically)
    Route::prefix('blog')->middleware(['module.permission:manage_blog'])->group(function () {
        // Blog Dashboard & Post Listing
        Route::get('/', [AdminBlogPostController::class, 'index'])->name('admin.blog.index');
        Route::get('/slug-generate', [AdminBlogPostController::class, 'generateSlug'])->name('admin.blog.slug');
        Route::post('/upload-image', [AdminBlogPostController::class, 'uploadEditorImage'])->name('admin.blog.upload-image');
        Route::post('/preview-unsaved', [AdminBlogPostController::class, 'previewUnsaved'])->name('admin.blog.preview-unsaved');

        // Blog Categories CRUD
        Route::get('/categories', [AdminBlogCategoryController::class, 'index'])->name('admin.blog.categories.index');
        Route::get('/categories/create', [AdminBlogCategoryController::class, 'create'])->name('admin.blog.categories.create');
        Route::post('/categories', [AdminBlogCategoryController::class, 'store'])->name('admin.blog.categories.store');
        Route::get('/categories/{category}/edit', [AdminBlogCategoryController::class, 'edit'])->name('admin.blog.categories.edit');
        Route::put('/categories/{category}', [AdminBlogCategoryController::class, 'update'])->name('admin.blog.categories.update');
        Route::delete('/categories/{category}', [AdminBlogCategoryController::class, 'destroy'])->name('admin.blog.categories.destroy');

        // Blog Tags CRUD
        Route::get('/tags', [AdminBlogTagController::class, 'index'])->name('admin.blog.tags.index');
        Route::get('/tags/create', [AdminBlogTagController::class, 'create'])->name('admin.blog.tags.create');
        Route::post('/tags', [AdminBlogTagController::class, 'store'])->name('admin.blog.tags.store');
        Route::get('/tags/{tag}/edit', [AdminBlogTagController::class, 'edit'])->name('admin.blog.tags.edit');
        Route::put('/tags/{tag}', [AdminBlogTagController::class, 'update'])->name('admin.blog.tags.update');
        Route::delete('/tags/{tag}', [AdminBlogTagController::class, 'destroy'])->name('admin.blog.tags.destroy');

        // Blog Posts CRUD & Preview
        Route::get('/create', [AdminBlogPostController::class, 'create'])->name('admin.blog.create');
        Route::post('/', [AdminBlogPostController::class, 'store'])->name('admin.blog.store');
        Route::get('/posts/{post}', [AdminBlogPostController::class, 'show'])->name('admin.blog.show');
        Route::get('/posts/{post}/edit', [AdminBlogPostController::class, 'edit'])->name('admin.blog.edit');
        Route::put('/posts/{post}', [AdminBlogPostController::class, 'update'])->name('admin.blog.update');
        Route::delete('/posts/{post}', [AdminBlogPostController::class, 'destroy'])->name('admin.blog.destroy');
        Route::get('/posts/{post}/preview', [AdminBlogPostController::class, 'preview'])->name('admin.blog.preview');
    });

    // Permission-Protected Module Placeholders (Reserved for future phases)
    Route::get('tours', [ModulePlaceholderController::class, 'tours'])
        ->middleware('module.permission:manage_tours')
        ->name('admin.modules.tours');

    Route::get('testimonials', [ModulePlaceholderController::class, 'testimonials'])
        ->middleware('module.permission:manage_testimonials')
        ->name('admin.modules.testimonials');
});
