<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title ?? 'Administration' }} - Senuka Tours Control Center</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome-pro.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}">
    
    <style>
        :root {
            --primary: #144230;
            --primary-light: #1c5c43;
            --primary-subtle: #ebf5f0;
            --accent-gold: #D2912A;
            --accent-terra: #B65920;
            --sidebar-bg: #0c2b1f;
            --surface: #ffffff;
            --bg-body: #edf1f5;
            --text-main: #1f2937;
            --text-muted: #6b7280;
            --border: #cbd5e1;
            --danger: #dc2626;
            --success: #16a34a;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }

        /* Layout */
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .admin-sidebar {
            width: 260px;
            background-color: var(--sidebar-bg);
            color: #ffffff;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
            position: sticky;
            top: 0;
            height: 100vh;
            z-index: 1000;
        }

        .sidebar-brand {
            padding: 24px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-brand img {
            width: 42px;
            height: 42px;
            object-fit: contain;
            background: #ffffff;
            padding: 4px;
            border-radius: 10px;
            flex-shrink: 0;
        }

        .sidebar-brand .brand-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: -0.02em;
            margin: 0;
        }

        .sidebar-brand .badge-tag {
            font-size: 0.65rem;
            padding: 2px 6px;
            border-radius: 4px;
            background-color: var(--accent-gold);
            color: #ffffff;
            font-weight: 600;
            text-transform: uppercase;
        }

        .sidebar-menu {
            padding: 20px 12px;
            flex-grow: 1;
            overflow-y: auto;
        }

        .sidebar-section-label {
            font-size: 0.72rem;
            text-transform: uppercase;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.4);
            letter-spacing: 0.05em;
            padding: 10px 14px 4px 14px;
            margin-top: 10px;
        }

        .nav-link-admin {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            color: rgba(255, 255, 255, 0.75);
            text-decoration: none;
            border-radius: 8px;
            font-size: 0.92rem;
            font-weight: 500;
            transition: all 0.2s ease;
            margin-bottom: 3px;
        }

        .nav-link-admin i {
            font-size: 1.05rem;
            width: 20px;
            text-align: center;
            color: rgba(255, 255, 255, 0.5);
            transition: color 0.2s;
        }

        .nav-link-admin:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.08);
        }

        .nav-link-admin:hover i {
            color: var(--accent-gold);
        }

        .nav-link-admin.active {
            background-color: var(--primary-light);
            color: #ffffff;
            font-weight: 600;
        }

        .nav-link-admin.active i {
            color: var(--accent-gold);
        }

        .sidebar-user {
            padding: 16px 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background-color: var(--accent-gold);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.95rem;
        }

        /* Main Content */
        .admin-main {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .admin-topbar {
            background-color: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 14px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 99;
        }

        .admin-body {
            padding: 28px;
            flex-grow: 1;
        }

        /* UI Cards */
        .card-box,
        .builder-card,
        .tour-editor-topbar,
        .tour-tabs-nav {
            background-color: var(--surface);
            border: 1px solid #cbd5e1 !important;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.07) !important;
            margin-bottom: 24px;
        }

        .card-header-box,
        .builder-card-head {
            padding: 18px 24px;
            border-bottom: 1px solid #cbd5e1 !important;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-header-box h5 {
            margin: 0;
            font-weight: 600;
            font-size: 1.05rem;
        }

        .card-body-box {
            padding: 24px;
        }

        .admin-topbar {
            border-bottom: 1px solid #cbd5e1 !important;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.05);
        }
        .table > :not(caption) > * > * {
            border-bottom-color: #d5dde5 !important;
        }
        .border { border-color: #cbd5e1 !important; }
        .border-top { border-top-color: #cbd5e1 !important; }
        .border-bottom { border-bottom-color: #cbd5e1 !important; }
        hr { border-color: #cbd5e1 !important; opacity: 1 !important; }

        /* Global crisp gray border for all admin form fields */
        .form-control,
        .form-select,
        .input-group-text {
            border: 1px solid #b6c0cc !important;
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }
        .form-check-input {
            border: 1px solid #94a3b8 !important;
        }
        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary) !important;
            box-shadow: 0 0 0 3px rgba(20, 66, 48, 0.14) !important;
        }
        .form-control.is-invalid,
        .form-select.is-invalid,
        .form-check-input.is-invalid {
            border-color: var(--danger) !important;
        }

        /* Buttons */
        .btn-brand {
            background-color: var(--primary);
            color: #ffffff;
            border: none;
            padding: 9px 18px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-brand:hover {
            background-color: var(--primary-light);
            color: #ffffff;
        }

        .btn-accent {
            background-color: var(--accent-gold);
            color: #ffffff;
            border: none;
            padding: 9px 18px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .btn-accent:hover {
            background-color: var(--accent-terra);
            color: #ffffff;
        }

        /* Status Badges */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 600;
        }

        .status-active {
            background-color: #ecfdf5;
            color: #065f46;
        }

        .status-inactive {
            background-color: #fef2f2;
            color: #991b1b;
        }

        .badge-role-super {
            background-color: #fef3c7;
            color: #92400e;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 0.75rem;
        }

        .badge-role-admin {
            background-color: #e0f2fe;
            color: #075985;
            font-weight: 600;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 0.75rem;
        }

        .perm-pill {
            display: inline-block;
            background: #f3f4f6;
            color: #374151;
            padding: 2px 7px;
            border-radius: 4px;
            font-size: 0.72rem;
            margin: 2px 1px;
            font-weight: 500;
        }

        /* Responsive Mobile Sidebar */
        @media (max-width: 991px) {
            .admin-sidebar {
                position: fixed;
                left: -260px;
            }
            .admin-sidebar.show {
                left: 0;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="admin-wrapper">
    <!-- Sidebar -->
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-brand">
            <img src="{{ asset('assets/img/logo/logo-icon.png') }}?v=2" alt="Senuka Tours">
            <div>
                <h1 class="brand-title">Senuka Tours</h1>
                <span class="badge-tag">Control Center</span>
            </div>
        </div>

        <div class="sidebar-menu">
            <a href="{{ route('admin.dashboard') }}" class="nav-link-admin {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-grid-2"></i> Dashboard
            </a>

            <div class="sidebar-section-label">Management Modules</div>

            @if(Auth::user()->isSuperAdmin() || Auth::user()->hasPermission('manage_tours'))
                <a href="{{ route('admin.tours.index') }}" class="nav-link-admin {{ request()->routeIs('admin.tours.*', 'admin.tour-categories.*', 'admin.tour-destinations.*', 'admin.tour-activities.*') ? 'active' : '' }}">
                    <i class="fas fa-map-marked-alt"></i> Tour Management
                </a>
                @if(request()->routeIs('admin.tours.*', 'admin.tour-categories.*', 'admin.tour-destinations.*', 'admin.tour-activities.*'))
                    <div class="ps-4 mb-2">
                        <a href="{{ route('admin.tours.index') }}" class="nav-link-admin py-1 fs-8 {{ request()->routeIs('admin.tours.index') ? 'text-warning fw-semibold' : '' }}">
                            <i class="fas fa-list-ul fs-8"></i> All Tours
                        </a>
                        <a href="{{ route('admin.tours.create') }}" class="nav-link-admin py-1 fs-8 {{ request()->routeIs('admin.tours.create') ? 'text-warning fw-semibold' : '' }}">
                            <i class="fas fa-plus-circle fs-8"></i> Add New Tour
                        </a>
                        <a href="{{ route('admin.tour-categories.index') }}" class="nav-link-admin py-1 fs-8 {{ request()->routeIs('admin.tour-categories.*') ? 'text-warning fw-semibold' : '' }}">
                            <i class="fas fa-folder-tree fs-8"></i> Tour Categories
                        </a>
                        <a href="{{ route('admin.tour-destinations.index') }}" class="nav-link-admin py-1 fs-8 {{ request()->routeIs('admin.tour-destinations.*') ? 'text-warning fw-semibold' : '' }}">
                            <i class="fas fa-location-dot fs-8"></i> Destinations
                        </a>
                        <a href="{{ route('admin.tour-activities.index') }}" class="nav-link-admin py-1 fs-8 {{ request()->routeIs('admin.tour-activities.*') ? 'text-warning fw-semibold' : '' }}">
                            <i class="fas fa-person-hiking fs-8"></i> Activities
                        </a>
                    </div>
                @endif
            @endif

            @if(Auth::user()->isSuperAdmin() || Auth::user()->hasPermission('manage_inquiries'))
                @php
                    $newInquiriesCount = \Illuminate\Support\Facades\Schema::hasTable('tour_inquiries')
                        ? \App\Models\TourInquiry::where('status', 'new')->count()
                        : 0;
                @endphp
                <a href="{{ route('admin.inquiries.index') }}" class="nav-link-admin justify-content-between {{ request()->routeIs('admin.inquiries.*') ? 'active' : '' }}">
                    <span><i class="fas fa-envelope-open-text me-2"></i> Tour Inquiries</span>
                    @if($newInquiriesCount > 0)
                        <span class="badge rounded-pill bg-warning text-dark" style="font-size: 0.7rem;">{{ $newInquiriesCount }}</span>
                    @endif
                </a>
            @endif

            @if(Auth::user()->isSuperAdmin() || Auth::user()->hasPermission('manage_contact_inquiries'))
                @php
                    $newContactInquiriesCount = \Illuminate\Support\Facades\Schema::hasTable('contact_inquiries')
                        ? \App\Models\ContactInquiry::where('status', 'new')->count()
                        : 0;
                @endphp
                <a href="{{ route('admin.contact-inquiries.index') }}" class="nav-link-admin justify-content-between {{ request()->routeIs('admin.contact-inquiries.*') ? 'active' : '' }}">
                    <span><i class="fas fa-inbox me-2"></i> Contact Enquiries</span>
                    @if($newContactInquiriesCount > 0)
                        <span class="badge rounded-pill bg-warning text-dark" style="font-size: 0.7rem;">{{ $newContactInquiriesCount }}</span>
                    @endif
                </a>
            @endif

            @if(Auth::user()->isSuperAdmin() || Auth::user()->hasPermission('manage_blog'))
                <a href="{{ route('admin.blog.index') }}" class="nav-link-admin {{ request()->routeIs('admin.blog.*') ? 'active' : '' }}">
                    <i class="fas fa-newspaper"></i> Blog Management
                </a>
                @if(request()->routeIs('admin.blog.*'))
                    <div class="ps-4 mb-2">
                        <a href="{{ route('admin.blog.index') }}" class="nav-link-admin py-1 fs-8 {{ request()->routeIs('admin.blog.index') ? 'text-warning fw-semibold' : '' }}">
                            <i class="fas fa-list-ul fs-8"></i> All Posts
                        </a>
                        <a href="{{ route('admin.blog.create') }}" class="nav-link-admin py-1 fs-8 {{ request()->routeIs('admin.blog.create') ? 'text-warning fw-semibold' : '' }}">
                            <i class="fas fa-pen-nib fs-8"></i> Add New Post
                        </a>
                        <a href="{{ route('admin.blog.categories.index') }}" class="nav-link-admin py-1 fs-8 {{ request()->routeIs('admin.blog.categories.*') ? 'text-warning fw-semibold' : '' }}">
                            <i class="fas fa-folder-tree fs-8"></i> Categories
                        </a>
                        <a href="{{ route('admin.blog.tags.index') }}" class="nav-link-admin py-1 fs-8 {{ request()->routeIs('admin.blog.tags.*') ? 'text-warning fw-semibold' : '' }}">
                            <i class="fas fa-tags fs-8"></i> Tags
                        </a>
                    </div>
                @endif
            @endif

            @if(Auth::user()->isSuperAdmin() || Auth::user()->hasPermission('manage_testimonials'))
                <a href="{{ route('admin.testimonials.index') }}" class="nav-link-admin {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
                    <i class="fas fa-comment-dots"></i> Testimonials
                </a>
            @endif

            @if(Auth::user()->isSuperAdmin() || Auth::user()->hasPermission('manage_gallery'))
                <a href="{{ route('admin.gallery.index') }}" class="nav-link-admin {{ request()->routeIs('admin.gallery.*') ? 'active' : '' }}">
                    <i class="fas fa-images"></i> Gallery
                </a>
                @if(request()->routeIs('admin.gallery.*'))
                    <div class="ps-4 mb-2">
                        <a href="{{ route('admin.gallery.index') }}" class="nav-link-admin py-1 fs-8 {{ request()->routeIs('admin.gallery.index') ? 'text-warning fw-semibold' : '' }}">
                            <i class="fas fa-th-large fs-8"></i> All Photos
                        </a>
                        <a href="{{ route('admin.gallery.create') }}" class="nav-link-admin py-1 fs-8 {{ request()->routeIs('admin.gallery.create') ? 'text-warning fw-semibold' : '' }}">
                            <i class="fas fa-cloud-upload-alt fs-8"></i> Upload Photos
                        </a>
                        <a href="{{ route('admin.gallery.categories.index') }}" class="nav-link-admin py-1 fs-8 {{ request()->routeIs('admin.gallery.categories.*') ? 'text-warning fw-semibold' : '' }}">
                            <i class="fas fa-folder-tree fs-8"></i> Categories
                        </a>
                    </div>
                @endif
            @endif

            @if(Auth::user()->isSuperAdmin())
                <div class="sidebar-section-label">Administration</div>
                <a href="{{ route('admin.users.index') }}" class="nav-link-admin {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="fas fa-users-cog"></i> Admin Users
                </a>
                <a href="{{ route('admin.settings.whatsapp') }}" class="nav-link-admin {{ request()->routeIs('admin.settings.whatsapp*') ? 'active' : '' }}">
                    <i class="fab fa-whatsapp"></i> WhatsApp Button
                </a>
                <a href="{{ route('admin.settings.seo') }}" class="nav-link-admin {{ request()->routeIs('admin.settings.seo*') ? 'active' : '' }}">
                    <i class="fas fa-search-location"></i> SEO Settings
                </a>
            @endif

            <div class="sidebar-section-label">Account</div>
            <a href="{{ route('admin.account.password') }}" class="nav-link-admin {{ request()->routeIs('admin.account.password*') ? 'active' : '' }}">
                <i class="fas fa-key"></i> Change Password
            </a>
        </div>

        <div class="sidebar-user">
            <div class="d-flex align-items-center gap-2">
                <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                <div style="line-height: 1.2;">
                    <div style="font-size: 0.88rem; font-weight: 600; color: #fff;">{{ Str::limit(Auth::user()->name, 15) }}</div>
                    <small style="color: rgba(255,255,255,0.6); font-size: 0.72rem;">
                        {{ Auth::user()->isSuperAdmin() ? 'Super Admin' : 'Admin' }}
                    </small>
                </div>
            </div>
            <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-sm btn-link p-0 text-white-50" title="Sign Out">
                    <i class="fas fa-sign-out-alt"></i>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main View Area -->
    <div class="admin-main">
        <header class="admin-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h4 class="mb-0 fw-bold fs-5" style="color: var(--primary);">{{ $pageTitle ?? 'Control Center' }}</h4>
            </div>

            <div class="d-flex align-items-center gap-3">
                <a href="{{ url('/') }}" target="_blank" class="btn btn-sm btn-outline-secondary d-none d-sm-inline-flex align-items-center gap-2">
                    <i class="fas fa-external-link"></i> View Website
                </a>
                <div class="vr mx-1 d-none d-sm-block"></div>
                <span class="badge {{ Auth::user()->isSuperAdmin() ? 'badge-role-super' : 'badge-role-admin' }}">
                    <i class="fas {{ Auth::user()->isSuperAdmin() ? 'fa-crown' : 'fa-user-shield' }} me-1"></i>
                    {{ Auth::user()->isSuperAdmin() ? 'Super Admin' : 'Admin' }}
                </span>
            </div>
        </header>

        <main class="admin-body">
            <!-- Global Flash Alerts -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="fas fa-info-circle me-2"></i> {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('warning'))
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i> {{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->has('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-times-circle me-2"></i> {{ $errors->first('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="{{ asset('assets/js/vendor/jquery.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap-bundle.js') }}"></script>
<script>
    document.getElementById('sidebarToggle')?.addEventListener('click', function() {
        document.getElementById('adminSidebar')?.classList.toggle('show');
    });
</script>
@stack('scripts')
</body>
</html>
