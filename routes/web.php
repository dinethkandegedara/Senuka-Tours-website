<?php

use App\Http\Controllers\Admin\AccountPasswordController;
use App\Http\Controllers\Admin\ActivityController as AdminActivityController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminPasswordResetController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\BlogCategoryController as AdminBlogCategoryController;
use App\Http\Controllers\Admin\BlogPostController as AdminBlogPostController;
use App\Http\Controllers\Admin\BlogTagController as AdminBlogTagController;
use App\Http\Controllers\Admin\ContactInquiryController as AdminContactInquiryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DestinationController as AdminDestinationController;
use App\Http\Controllers\Admin\GalleryCategoryController as AdminGalleryCategoryController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\ModulePlaceholderController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\Admin\TourCategoryController as AdminTourCategoryController;
use App\Http\Controllers\Admin\TourController as AdminTourController;
use App\Http\Controllers\Admin\TourInquiryController as AdminTourInquiryController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\TourController;
use App\Http\Controllers\TourInquiryController;
use App\Models\BlogPost;
use App\Models\Destination;
use App\Models\SiteSetting;
use App\Models\Tour;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Frontend Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/index.html', fn () => redirect()->route('home', [], 301));
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/about.html', [HomeController::class, 'about'])->name('about.html');
Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/gallery/feed', [GalleryController::class, 'feed'])->name('gallery.feed');
Route::get('/faq', [HomeController::class, 'faq'])->name('faq');
Route::get('/faq.html', [HomeController::class, 'faq'])->name('faq.html');
Route::get('/privacy-policy', [HomeController::class, 'privacyPolicy'])->name('privacy-policy');
Route::get('/privacy-policy.html', [HomeController::class, 'privacyPolicy'])->name('privacy-policy.html');

// Technical SEO Endpoints (Dynamic XML Sitemap & robots.txt)
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('seo.sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('seo.robots');
Route::get('/contact', [ContactController::class, 'show'])->name('contact.index');
Route::get('/contact.html', [ContactController::class, 'show'])->name('contact.html');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

// Lightweight public config endpoint for static HTML pages (contact, faq, privacy-policy)
Route::get('/whatsapp-widget-config', function () {
    return response()->json(
        Arr::only(SiteSetting::whatsappConfig(), ['enabled', 'label', 'url'])
    );
})->name('whatsapp.config');

// Public Storage Media Delivery (Uploaded blog & category images)
Route::get('/media/{path}', [MediaController::class, 'show'])
    ->where('path', '.*')
    ->name('media.public');

// Dynamic Public Blog Routes
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/category/{slug}', [BlogController::class, 'category'])->name('blog.category');
Route::get('/blog/tag/{slug}', [BlogController::class, 'tag'])->name('blog.tag');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

// Dynamic Public Tour & Destination Routes (ordered before {slug} to prevent conflicts)
Route::get('/tours', [TourController::class, 'index'])->name('tours.index');
Route::get('/tours/category/{slug}', [TourController::class, 'category'])->name('tours.category');
Route::get('/tours/destination/{slug}', [TourController::class, 'destination'])->name('tours.destination');
Route::get('/tours/activity/{slug}', [TourController::class, 'activity'])->name('tours.activity');
Route::post('/tours/{slug}/inquire', [TourInquiryController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('tours.inquire');
Route::get('/tours/{slug}', [TourController::class, 'show'])->name('tours.show');
Route::get('/destinations', [TourController::class, 'destinationsIndex'])->name('destinations.index');
Route::get('/destination.html', [TourController::class, 'destinationsIndex'])->name('destinations.html');
Route::get('/destinations/{slug}', [TourController::class, 'destinationDetails'])->name('destinations.show');
Route::get('/activities', [TourController::class, 'activitiesIndex'])->name('activities.index');
Route::get('/activities.html', [TourController::class, 'activitiesIndex'])->name('activities.html');

// Legacy HTML template URL redirects for seamless navigation compatibility
Route::get('/blog.html', fn () => redirect()->route('blog.index', [], 301));
Route::get('/blog-details.html', function () {
    $latest = BlogPost::published()->orderByDesc('published_at')->first();
    return $latest
        ? redirect()->route('blog.show', $latest->slug)
        : redirect()->route('blog.index');
});
Route::get('/tour-grid-sidebar.html', fn () => redirect()->route('tours.index', [], 301));
Route::get('/tour-details-2.html', function () {
    $latest = Tour::published()->orderByDesc('published_at')->first();
    return $latest
        ? redirect()->route('tours.show', $latest->slug)
        : redirect()->route('tours.index');
});
Route::get('/city-details.html', fn () => redirect()->route('destinations.html', [], 301));

/*
|--------------------------------------------------------------------------
| Custom Admin Authentication Routes (Obscure URL: /control-center-login)
|--------------------------------------------------------------------------
*/
Route::prefix('control-center-login')->group(function () {
    Route::get('/', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/', [AdminAuthController::class, 'login'])->name('admin.login.submit');

    // 2-Step Email OTP Verification for Admin Login
    Route::get('/verify', [AdminAuthController::class, 'showVerifyForm'])->name('admin.login.verify');
    Route::post('/verify', [AdminAuthController::class, 'verifyCode'])->middleware('throttle:10,1')->name('admin.login.verify.submit');
    Route::post('/verify/resend', [AdminAuthController::class, 'resendCode'])->middleware('throttle:5,1')->name('admin.login.verify.resend');

    // 2-Step Email OTP Password Reset (Before Login)
    Route::get('/forgot-password', [AdminPasswordResetController::class, 'showForgotForm'])->name('admin.password.forgot');
    Route::post('/forgot-password', [AdminPasswordResetController::class, 'sendResetCode'])->middleware('throttle:5,1')->name('admin.password.forgot.submit');
    Route::get('/reset-password', [AdminPasswordResetController::class, 'showResetForm'])->name('admin.password.reset.form');
    Route::post('/reset-password', [AdminPasswordResetController::class, 'resetPassword'])->middleware('throttle:10,1')->name('admin.password.reset.submit');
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

    // Logged-In 2-Step Email Password Change (All active admins)
    Route::get('/account/password', [AccountPasswordController::class, 'edit'])->name('admin.account.password');
    Route::post('/account/password/send-code', [AccountPasswordController::class, 'sendCode'])->middleware('throttle:5,1')->name('admin.account.password.send-code');
    Route::put('/account/password', [AccountPasswordController::class, 'update'])->middleware('throttle:10,1')->name('admin.account.password.update');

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

        // Site Settings: Floating WhatsApp Button & Static Page SEO
        Route::get('settings/whatsapp', [SiteSettingController::class, 'editWhatsApp'])->name('admin.settings.whatsapp');
        Route::put('settings/whatsapp', [SiteSettingController::class, 'updateWhatsApp'])->name('admin.settings.whatsapp.update');
        Route::get('settings/seo', [SiteSettingController::class, 'editSeo'])->name('admin.settings.seo');
        Route::put('settings/seo', [SiteSettingController::class, 'updateSeo'])->name('admin.settings.seo.update');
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

    // Tour Management System (Protected by manage_tours permission; Super Admin bypasses automatically)
    Route::middleware(['module.permission:manage_tours'])->group(function () {
        Route::prefix('tours')->group(function () {
            Route::get('/', [AdminTourController::class, 'index'])->name('admin.tours.index');
            Route::get('/slug-generate', [AdminTourController::class, 'generateSlug'])->name('admin.tours.slug');
            Route::post('/upload-image', [AdminTourController::class, 'uploadEditorImage'])->name('admin.tours.upload-image');
            Route::get('/create', [AdminTourController::class, 'create'])->name('admin.tours.create');
            Route::post('/', [AdminTourController::class, 'store'])->name('admin.tours.store');
            Route::get('/{tour}', [AdminTourController::class, 'show'])->name('admin.tours.show');
            Route::get('/{tour}/edit', [AdminTourController::class, 'edit'])->name('admin.tours.edit');
            Route::put('/{tour}', [AdminTourController::class, 'update'])->name('admin.tours.update');
            Route::patch('/{tour}/toggle-publish', [AdminTourController::class, 'togglePublish'])->name('admin.tours.toggle-publish');
            Route::delete('/{tour}', [AdminTourController::class, 'destroy'])->name('admin.tours.destroy');
            Route::get('/{tour}/preview', [AdminTourController::class, 'preview'])->name('admin.tours.preview');
        });

        Route::prefix('tour-categories')->group(function () {
            Route::get('/', [AdminTourCategoryController::class, 'index'])->name('admin.tour-categories.index');
            Route::get('/create', [AdminTourCategoryController::class, 'create'])->name('admin.tour-categories.create');
            Route::post('/', [AdminTourCategoryController::class, 'store'])->name('admin.tour-categories.store');
            Route::get('/{category}/edit', [AdminTourCategoryController::class, 'edit'])->name('admin.tour-categories.edit');
            Route::put('/{category}', [AdminTourCategoryController::class, 'update'])->name('admin.tour-categories.update');
            Route::delete('/{category}', [AdminTourCategoryController::class, 'destroy'])->name('admin.tour-categories.destroy');
        });

        Route::prefix('tour-destinations')->group(function () {
            Route::get('/', [AdminDestinationController::class, 'index'])->name('admin.tour-destinations.index');
            Route::post('/', [AdminDestinationController::class, 'store'])->name('admin.tour-destinations.store');
            Route::get('/{destination}/edit', [AdminDestinationController::class, 'edit'])->name('admin.tour-destinations.edit');
            Route::put('/{destination}', [AdminDestinationController::class, 'update'])->name('admin.tour-destinations.update');
            Route::delete('/{destination}', [AdminDestinationController::class, 'destroy'])->name('admin.tour-destinations.destroy');
        });

        Route::prefix('tour-activities')->group(function () {
            Route::get('/', [AdminActivityController::class, 'index'])->name('admin.tour-activities.index');
            Route::post('/', [AdminActivityController::class, 'store'])->name('admin.tour-activities.store');
            Route::get('/{activity}/edit', [AdminActivityController::class, 'edit'])->name('admin.tour-activities.edit');
            Route::put('/{activity}', [AdminActivityController::class, 'update'])->name('admin.tour-activities.update');
            Route::delete('/{activity}', [AdminActivityController::class, 'destroy'])->name('admin.tour-activities.destroy');
        });
    });

    // Tour Inquiries Management (Protected strictly by manage_inquiries permission; Super Admin bypasses automatically)
    Route::prefix('inquiries')->middleware(['module.permission:manage_inquiries'])->group(function () {
        Route::get('/', [AdminTourInquiryController::class, 'index'])->name('admin.inquiries.index');
        Route::get('/{inquiry}', [AdminTourInquiryController::class, 'show'])->name('admin.inquiries.show');
        Route::put('/{inquiry}', [AdminTourInquiryController::class, 'update'])->name('admin.inquiries.update');
        Route::post('/{inquiry}/reply', [AdminTourInquiryController::class, 'reply'])->name('admin.inquiries.reply');
        Route::delete('/{inquiry}', [AdminTourInquiryController::class, 'destroy'])->name('admin.inquiries.destroy');
    });

    // Contact Enquiries Management (Protected strictly by manage_contact_inquiries permission; Super Admin bypasses automatically)
    Route::prefix('contact-inquiries')->middleware(['module.permission:manage_contact_inquiries'])->group(function () {
        Route::get('/', [AdminContactInquiryController::class, 'index'])->name('admin.contact-inquiries.index');
        Route::get('/{contactInquiry}', [AdminContactInquiryController::class, 'show'])->name('admin.contact-inquiries.show');
        Route::put('/{contactInquiry}', [AdminContactInquiryController::class, 'update'])->name('admin.contact-inquiries.update');
        Route::post('/{contactInquiry}/reply', [AdminContactInquiryController::class, 'reply'])->name('admin.contact-inquiries.reply');
        Route::delete('/{contactInquiry}', [AdminContactInquiryController::class, 'destroy'])->name('admin.contact-inquiries.destroy');
    });

    // Testimonial Management System (Protected by manage_testimonials permission; Super Admin bypasses automatically)
    Route::prefix('testimonials')->middleware(['module.permission:manage_testimonials'])->group(function () {
        Route::get('/', [AdminTestimonialController::class, 'index'])->name('admin.testimonials.index');
        Route::get('/create', [AdminTestimonialController::class, 'create'])->name('admin.testimonials.create');
        Route::post('/', [AdminTestimonialController::class, 'store'])->name('admin.testimonials.store');
        Route::get('/{testimonial}/edit', [AdminTestimonialController::class, 'edit'])->name('admin.testimonials.edit');
        Route::put('/{testimonial}', [AdminTestimonialController::class, 'update'])->name('admin.testimonials.update');
        Route::patch('/{testimonial}/toggle-status', [AdminTestimonialController::class, 'toggleStatus'])->name('admin.testimonials.toggle-status');
        Route::delete('/{testimonial}', [AdminTestimonialController::class, 'destroy'])->name('admin.testimonials.destroy');
    });

    // Gallery Management System (Protected by manage_gallery permission; Super Admin bypasses automatically)
    Route::prefix('gallery')->middleware(['module.permission:manage_gallery'])->group(function () {
        Route::get('/', [AdminGalleryController::class, 'index'])->name('admin.gallery.index');
        Route::get('/upload', [AdminGalleryController::class, 'create'])->name('admin.gallery.create');
        Route::post('/upload', [AdminGalleryController::class, 'store'])->name('admin.gallery.store');
        Route::post('/bulk', [AdminGalleryController::class, 'bulkAction'])->name('admin.gallery.bulk');

        Route::get('/categories', [AdminGalleryCategoryController::class, 'index'])->name('admin.gallery.categories.index');
        Route::post('/categories', [AdminGalleryCategoryController::class, 'store'])->name('admin.gallery.categories.store');
        Route::get('/categories/{category}/edit', [AdminGalleryCategoryController::class, 'edit'])->name('admin.gallery.categories.edit');
        Route::put('/categories/{category}', [AdminGalleryCategoryController::class, 'update'])->name('admin.gallery.categories.update');
        Route::delete('/categories/{category}', [AdminGalleryCategoryController::class, 'destroy'])->name('admin.gallery.categories.destroy');

        Route::get('/{galleryImage}/edit', [AdminGalleryController::class, 'edit'])->name('admin.gallery.edit');
        Route::put('/{galleryImage}', [AdminGalleryController::class, 'update'])->name('admin.gallery.update');
        Route::patch('/{galleryImage}/toggle-publish', [AdminGalleryController::class, 'togglePublish'])->name('admin.gallery.toggle-publish');
        Route::delete('/{galleryImage}', [AdminGalleryController::class, 'destroy'])->name('admin.gallery.destroy');
    });
});
