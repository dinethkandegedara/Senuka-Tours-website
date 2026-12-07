<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\BlogPost;
use App\Models\ContactInquiry;
use App\Models\Destination;
use App\Models\GalleryImage;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\Tour;
use App\Models\TourInquiry;
use App\Models\User;
use App\Rules\RecaptchaV2Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the main administrative dashboard with permission-aware live metrics & recent leads.
     */
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = Auth::user();
        $user->load('permissions');

        $isSuperAdmin = $user->isSuperAdmin();
        $canTours = $isSuperAdmin || $user->hasPermission('manage_tours');
        $canTourInquiries = $isSuperAdmin || $user->hasPermission('manage_inquiries');
        $canContactInquiries = $isSuperAdmin || $user->hasPermission('manage_contact_inquiries');
        $canBlog = $isSuperAdmin || $user->hasPermission('manage_blog');
        $canTestimonials = $isSuperAdmin || $user->hasPermission('manage_testimonials');
        $canGallery = $isSuperAdmin || $user->hasPermission('manage_gallery');

        $kpis = [];
        $accessibleModules = [];
        $recentTourInquiries = collect();
        $recentContactInquiries = collect();
        $topTours = collect();

        if ($canTourInquiries && Schema::hasTable('tour_inquiries')) {
            $newCount = TourInquiry::where('status', 'new')->count();
            $totalCount = TourInquiry::count();
            $weekCount = TourInquiry::where('created_at', '>=', now()->subDays(7))->count();

            $kpis[] = [
                'label' => 'Tour Inquiries',
                'value' => $totalCount,
                'badge' => $newCount > 0 ? "{$newCount} New" : 'All Reviewed',
                'badge_class' => $newCount > 0 ? 'bg-warning text-dark' : 'bg-success-subtle text-success',
                'subtext' => "+{$weekCount} in last 7 days",
                'icon' => 'fas fa-envelope-open-text',
                'color' => '#144230',
                'route' => route('admin.inquiries.index'),
            ];

            $recentTourInquiries = TourInquiry::with('tour')->latest()->limit(5)->get();

            $accessibleModules[] = [
                'title' => 'Tour Inquiries',
                'description' => 'Review customer tour inquiries, send direct email replies, update lead statuses, and log internal notes.',
                'slug' => 'manage_inquiries',
                'icon' => 'fas fa-envelope-open-text',
                'route' => route('admin.inquiries.index'),
                'count_label' => "{$totalCount} total · {$newCount} new",
            ];
        }

        if ($canContactInquiries && Schema::hasTable('contact_inquiries')) {
            $newCount = ContactInquiry::where('status', 'new')->count();
            $totalCount = ContactInquiry::count();
            $weekCount = ContactInquiry::where('created_at', '>=', now()->subDays(7))->count();

            $kpis[] = [
                'label' => 'Contact Enquiries',
                'value' => $totalCount,
                'badge' => $newCount > 0 ? "{$newCount} New" : 'All Reviewed',
                'badge_class' => $newCount > 0 ? 'bg-warning text-dark' : 'bg-success-subtle text-success',
                'subtext' => "+{$weekCount} in last 7 days",
                'icon' => 'fas fa-inbox',
                'color' => '#D2912A',
                'route' => route('admin.contact-inquiries.index'),
            ];

            $recentContactInquiries = ContactInquiry::latest()->limit(5)->get();

            $accessibleModules[] = [
                'title' => 'Contact Enquiries',
                'description' => 'Check website contact form submissions, reply via email or WhatsApp, and track enquiry status.',
                'slug' => 'manage_contact_inquiries',
                'icon' => 'fas fa-inbox',
                'route' => route('admin.contact-inquiries.index'),
                'count_label' => "{$totalCount} total · {$newCount} new",
            ];
        }

        if ($canTours && Schema::hasTable('tours')) {
            $publishedTours = Tour::published()->count();
            $totalTours = Tour::count();
            $featuredTours = Tour::where('is_featured', true)->count();
            $destinationsCount = Schema::hasTable('destinations') ? Destination::active()->count() : 0;
            $activitiesCount = Schema::hasTable('activities') ? Activity::active()->count() : 0;

            $kpis[] = [
                'label' => 'Published Tours',
                'value' => $publishedTours,
                'badge' => "{$featuredTours} Featured",
                'badge_class' => 'bg-primary-subtle text-primary',
                'subtext' => "{$totalTours} total · {$destinationsCount} destinations · {$activitiesCount} activities",
                'icon' => 'fas fa-map-marked-alt',
                'color' => '#1c5c43',
                'route' => route('admin.tours.index'),
            ];

            $topTours = Tour::with('category')
                ->published()
                ->orderByDesc('is_featured')
                ->orderByDesc('updated_at')
                ->limit(5)
                ->get();

            $accessibleModules[] = [
                'title' => 'Tour Management',
                'description' => 'Manage tour packages, itineraries, pricing, destinations, and activities.',
                'slug' => 'manage_tours',
                'icon' => 'fas fa-map-marked-alt',
                'route' => route('admin.tours.index'),
                'count_label' => "{$publishedTours} published / {$totalTours} total",
            ];
        }

        if ($canGallery && Schema::hasTable('gallery_images')) {
            $publishedPhotos = GalleryImage::where('status', 'published')->count();
            $totalPhotos = GalleryImage::count();

            $kpis[] = [
                'label' => 'Gallery Photos',
                'value' => $publishedPhotos,
                'badge' => $totalPhotos > $publishedPhotos ? ($totalPhotos - $publishedPhotos) . ' Drafts' : 'All Live',
                'badge_class' => 'bg-info-subtle text-info-emphasis',
                'subtext' => "{$totalPhotos} uploaded photos",
                'icon' => 'fas fa-images',
                'color' => '#0f766e',
                'route' => route('admin.gallery.index'),
            ];

            $accessibleModules[] = [
                'title' => 'Gallery',
                'description' => 'Upload, organize, feature, and publish Sri Lanka travel photography.',
                'slug' => 'manage_gallery',
                'icon' => 'fas fa-images',
                'route' => route('admin.gallery.index'),
                'count_label' => "{$publishedPhotos} live / {$totalPhotos} total",
            ];
        }

        if ($canBlog && Schema::hasTable('blog_posts')) {
            $publishedPosts = BlogPost::published()->count();
            $totalPosts = BlogPost::count();

            $kpis[] = [
                'label' => 'Blog Articles',
                'value' => $publishedPosts,
                'badge' => ($totalPosts - $publishedPosts) . ' Drafts',
                'badge_class' => 'bg-secondary-subtle text-secondary',
                'subtext' => "{$totalPosts} total articles",
                'icon' => 'fas fa-newspaper',
                'color' => '#334155',
                'route' => route('admin.blog.index'),
            ];

            $accessibleModules[] = [
                'title' => 'Blog Management',
                'description' => 'Create, edit, and publish destination and travel articles.',
                'slug' => 'manage_blog',
                'icon' => 'fas fa-newspaper',
                'route' => route('admin.blog.index'),
                'count_label' => "{$publishedPosts} published / {$totalPosts} total",
            ];
        }

        if ($canTestimonials && Schema::hasTable('testimonials')) {
            $publishedReviews = Testimonial::where('status', 'published')->count();
            $totalReviews = Testimonial::count();

            $kpis[] = [
                'label' => 'Testimonials',
                'value' => $publishedReviews,
                'badge' => 'Published',
                'badge_class' => 'bg-success-subtle text-success',
                'subtext' => "{$totalReviews} total reviews",
                'icon' => 'fas fa-comment-dots',
                'color' => '#b45309',
                'route' => route('admin.testimonials.index'),
            ];

            $accessibleModules[] = [
                'title' => 'Testimonial Management',
                'description' => 'Review and manage verified customer feedback and ratings.',
                'slug' => 'manage_testimonials',
                'icon' => 'fas fa-comment-dots',
                'route' => route('admin.testimonials.index'),
                'count_label' => "{$publishedReviews} live / {$totalReviews} total",
            ];
        }

        $data = [
            'user' => $user,
            'isSuperAdmin' => $isSuperAdmin,
            'canTours' => $canTours,
            'canTourInquiries' => $canTourInquiries,
            'canContactInquiries' => $canContactInquiries,
            'canBlog' => $canBlog,
            'canGallery' => $canGallery,
            'kpis' => $kpis,
            'accessibleModules' => $accessibleModules,
            'recentTourInquiries' => $recentTourInquiries,
            'recentContactInquiries' => $recentContactInquiries,
            'topTours' => $topTours,
        ];

        if ($isSuperAdmin) {
            $waConfig = SiteSetting::whatsappConfig();
            $data['totalAdmins'] = User::count();
            $data['activeAdmins'] = User::where('status', 'active')->count();
            $data['superAdmins'] = User::where('role', 'super_admin')->where('status', 'active')->count();
            $data['systemHealth'] = [
                'two_step' => (bool) config('services.admin_2fa.enabled', true),
                'recaptcha' => RecaptchaV2Rule::isEnabled(),
                'whatsapp_enabled' => $waConfig['enabled'],
                'whatsapp_phone' => $waConfig['phone'],
                'ga4' => filled(config('seo.ga4_measurement_id')),
                'gsc' => filled(config('seo.google_site_verification')),
                'app_debug' => (bool) config('app.debug', false),
            ];
        }

        return view('admin.dashboard', $data);
    }
}
