<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ModulePlaceholderController extends Controller
{
    public function blog(): View
    {
        return view('admin.modules.placeholder', [
            'moduleName' => 'Blog Management',
            'moduleSlug' => 'manage_blog',
            'icon' => 'fas fa-newspaper',
            'description' => 'This module is reserved for Phase 3: Blog Posts CRUD and Media integration.',
        ]);
    }

    public function tours(): View
    {
        return view('admin.modules.placeholder', [
            'moduleName' => 'Tour Management',
            'moduleSlug' => 'manage_tours',
            'icon' => 'fas fa-map-marked-alt',
            'description' => 'This module is reserved for Phase 3: Tour Packages, Itineraries, and Destinations CRUD.',
        ]);
    }

    public function testimonials(): View
    {
        return view('admin.modules.placeholder', [
            'moduleName' => 'Testimonial Management',
            'moduleSlug' => 'manage_testimonials',
            'icon' => 'fas fa-comment-dots',
            'description' => 'This module is reserved for Phase 3: Verified Client Reviews and Ratings CRUD.',
        ]);
    }
}
