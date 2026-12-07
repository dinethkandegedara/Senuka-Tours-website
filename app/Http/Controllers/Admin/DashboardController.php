<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the main administrative dashboard.
     */
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = Auth::user();
        $user->load('permissions');

        $data = [
            'user' => $user,
            'isSuperAdmin' => $user->isSuperAdmin(),
            'accessibleModules' => [],
        ];

        if ($user->isSuperAdmin() || $user->hasPermission('manage_blog')) {
            $data['accessibleModules'][] = [
                'title' => 'Blog Management',
                'description' => 'Create, edit, and publish destination and travel articles.',
                'slug' => 'manage_blog',
                'icon' => 'fas fa-newspaper',
                'route' => route('admin.blog.index'),
            ];
        }

        if ($user->isSuperAdmin() || $user->hasPermission('manage_tours')) {
            $data['accessibleModules'][] = [
                'title' => 'Tour Management',
                'description' => 'Manage tour packages, itineraries, pricing, and locations.',
                'slug' => 'manage_tours',
                'icon' => 'fas fa-map-marked-alt',
                'route' => route('admin.tours.index'),
            ];
        }

        if ($user->isSuperAdmin() || $user->hasPermission('manage_inquiries')) {
            $data['accessibleModules'][] = [
                'title' => 'Tour Inquiries',
                'description' => 'Review customer tour inquiries, send direct email replies, update lead statuses, and log internal notes.',
                'slug' => 'manage_inquiries',
                'icon' => 'fas fa-envelope-open-text',
                'route' => route('admin.inquiries.index'),
            ];
        }

        if ($user->isSuperAdmin() || $user->hasPermission('manage_contact_inquiries')) {
            $data['accessibleModules'][] = [
                'title' => 'Contact Enquiries',
                'description' => 'Check website contact form submissions, reply via email or WhatsApp, and track enquiry status.',
                'slug' => 'manage_contact_inquiries',
                'icon' => 'fas fa-inbox',
                'route' => route('admin.contact-inquiries.index'),
            ];
        }

        if ($user->isSuperAdmin() || $user->hasPermission('manage_testimonials')) {
            $data['accessibleModules'][] = [
                'title' => 'Testimonial Management',
                'description' => 'Review and manage verified customer feedback and ratings.',
                'slug' => 'manage_testimonials',
                'icon' => 'fas fa-comment-dots',
                'route' => route('admin.testimonials.index'),
            ];
        }

        if ($user->isSuperAdmin() || $user->hasPermission('manage_gallery')) {
            $data['accessibleModules'][] = [
                'title' => 'Gallery',
                'description' => 'Upload, organize, feature, and publish Sri Lanka travel photography.',
                'slug' => 'manage_gallery',
                'icon' => 'fas fa-images',
                'route' => route('admin.gallery.index'),
            ];
        }

        if ($user->isSuperAdmin()) {
            $data['totalAdmins'] = User::count();
            $data['activeAdmins'] = User::where('status', 'active')->count();
            $data['superAdmins'] = User::where('role', 'super_admin')->where('status', 'active')->count();
        }

        return view('admin.dashboard', $data);
    }
}
