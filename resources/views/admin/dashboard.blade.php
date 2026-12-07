@extends('admin.layouts.app', ['pageTitle' => 'Dashboard', 'title' => 'Dashboard'])

@section('content')
<!-- Welcome & Quick Actions Banner -->
<div class="card-box p-4 mb-4" style="background: linear-gradient(135deg, #0c2b1f 0%, #144230 55%, #1c5c43 100%); color: #ffffff; border: none !important;">
    <div class="row align-items-center g-3">
        <div class="col-lg-7">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="badge bg-warning text-dark fw-semibold px-2 py-1">
                    {{ $isSuperAdmin ? 'Full System Authority' : 'Assigned Modules Access' }}
                </span>
                <span class="badge bg-white bg-opacity-10 text-white fw-normal px-2 py-1">
                    <i class="fas fa-clock text-warning me-1"></i>
                    Last Login: {{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'First session' }}
                </span>
            </div>
            <h2 class="fw-bold mb-1">Welcome back, {{ $user->name }}!</h2>
            <p class="mb-0 text-white-50">
                Senuka Tours Control Center overview — track incoming customer leads, published content, and site health at a glance.
            </p>
        </div>
        <div class="col-lg-5 text-lg-end">
            <div class="d-flex flex-wrap justify-content-lg-end gap-2">
                @if($canTours)
                    <a href="{{ route('admin.tours.create') }}" class="btn btn-sm btn-warning text-dark fw-semibold px-3 py-2">
                        <i class="fas fa-plus me-1"></i> Add Tour
                    </a>
                @endif
                @if($canGallery)
                    <a href="{{ route('admin.gallery.create') }}" class="btn btn-sm btn-light fw-semibold px-3 py-2">
                        <i class="fas fa-cloud-upload-alt me-1"></i> Upload Photos
                    </a>
                @endif
                @if($canBlog)
                    <a href="{{ route('admin.blog.create') }}" class="btn btn-sm btn-outline-light fw-semibold px-3 py-2">
                        <i class="fas fa-pen-nib me-1"></i> New Post
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Live KPI Counters -->
@if(!empty($kpis))
<div class="row g-3 mb-4">
    @foreach($kpis as $kpi)
        <div class="col-sm-6 col-xl-4">
            <a href="{{ $kpi['route'] }}" class="text-decoration-none d-block h-100">
                <div class="card-box mb-0 p-3 h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex align-items-start justify-content-between gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-3 text-white d-flex align-items-center justify-content-center flex-shrink-0"
                                 style="background-color: {{ $kpi['color'] }}; width: 50px; height: 50px;">
                                <i class="{{ $kpi['icon'] }} fs-5"></i>
                            </div>
                            <div>
                                <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.04em;">{{ $kpi['label'] }}</div>
                                <div class="fs-2 fw-bold text-dark lh-1 mt-1">{{ $kpi['value'] }}</div>
                            </div>
                        </div>
                        <span class="badge rounded-pill {{ $kpi['badge_class'] }}">{{ $kpi['badge'] }}</span>
                    </div>
                    <div class="mt-3 pt-2 border-top d-flex align-items-center justify-content-between small text-muted">
                        <span>{{ $kpi['subtext'] }}</span>
                        <span class="fw-semibold" style="color: var(--primary);">Open <i class="fas fa-chevron-right ms-1" style="font-size: 10px;"></i></span>
                    </div>
                </div>
            </a>
        </div>
    @endforeach
</div>
@endif

<!-- Recent Customer Leads (Tour Inquiries & Contact Enquiries) -->
@if($canTourInquiries || $canContactInquiries)
<div class="row g-4 mb-4">
    @if($canTourInquiries)
    <div class="{{ $canContactInquiries ? 'col-xl-6' : 'col-12' }}">
        <div class="card-box mb-0 h-100">
            <div class="card-header-box">
                <div>
                    <h5 class="mb-0"><i class="fas fa-envelope-open-text text-success me-2"></i>Recent Tour Inquiries</h5>
                    <small class="text-muted">Latest 5 package enquiries</small>
                </div>
                <a href="{{ route('admin.inquiries.index') }}" class="btn btn-sm btn-outline-secondary">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light text-uppercase text-muted" style="font-size: 0.72rem;">
                        <tr>
                            <th class="ps-3">Customer</th>
                            <th>Tour</th>
                            <th>Status</th>
                            <th class="text-end pe-3">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentTourInquiries as $inq)
                            <tr>
                                <td class="ps-3">
                                    <div class="fw-semibold text-dark">{{ $inq->name }}</div>
                                    <div class="text-muted" style="font-size: 0.75rem;">{{ $inq->created_at->diffForHumans() }}</div>
                                </td>
                                <td>{{ Str::limit($inq->tour?->title ?? 'Tour #' . $inq->tour_id, 28) }}</td>
                                <td>
                                    <span class="badge rounded-pill {{ $inq->status === 'new' ? 'bg-primary-subtle text-primary' : ($inq->status === 'contacted' ? 'bg-warning-subtle text-warning-emphasis' : 'bg-secondary-subtle text-secondary') }}">
                                        {{ $inq->status_label }}
                                    </span>
                                </td>
                                <td class="text-end pe-3">
                                    <a href="{{ route('admin.inquiries.show', $inq) }}" class="btn btn-sm btn-outline-success py-0 px-2">Reply</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">No tour inquiries received yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    @if($canContactInquiries)
    <div class="{{ $canTourInquiries ? 'col-xl-6' : 'col-12' }}">
        <div class="card-box mb-0 h-100">
            <div class="card-header-box">
                <div>
                    <h5 class="mb-0"><i class="fas fa-inbox text-warning me-2"></i>Recent Contact Enquiries</h5>
                    <small class="text-muted">Latest 5 website contact messages</small>
                </div>
                <a href="{{ route('admin.contact-inquiries.index') }}" class="btn btn-sm btn-outline-secondary">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light text-uppercase text-muted" style="font-size: 0.72rem;">
                        <tr>
                            <th class="ps-3">Customer</th>
                            <th>Subject</th>
                            <th>Status</th>
                            <th class="text-end pe-3">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentContactInquiries as $cinq)
                            <tr>
                                <td class="ps-3">
                                    <div class="fw-semibold text-dark">{{ $cinq->name }}</div>
                                    <div class="text-muted font-monospace" style="font-size: 0.72rem;">{{ $cinq->reference_number }} · {{ $cinq->created_at->diffForHumans() }}</div>
                                </td>
                                <td>{{ Str::limit($cinq->subject, 24) }}</td>
                                <td>
                                    <span class="badge rounded-pill {{ $cinq->status === 'new' ? 'bg-primary-subtle text-primary' : ($cinq->status === 'contacted' ? 'bg-warning-subtle text-warning-emphasis' : 'bg-secondary-subtle text-secondary') }}">
                                        {{ $cinq->status_label }}
                                    </span>
                                </td>
                                <td class="text-end pe-3">
                                    <a href="{{ route('admin.contact-inquiries.show', $cinq) }}" class="btn btn-sm btn-outline-success py-0 px-2">Reply</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">No contact enquiries received yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
</div>
@endif

<!-- Super Admin System Health, Security & Admin Accounts -->
@if($isSuperAdmin && !empty($systemHealth))
<div class="row g-4 mb-4">
    <div class="col-lg-7">
        <div class="card-box mb-0 h-100">
            <div class="card-header-box">
                <h5 class="mb-0"><i class="fas fa-shield-check text-success me-2"></i>Security, SEO &amp; Website Status</h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.settings.seo') }}" class="btn btn-sm btn-outline-secondary">SEO Settings</a>
                    <a href="{{ route('admin.settings.whatsapp') }}" class="btn btn-sm btn-outline-success"><i class="fab fa-whatsapp me-1"></i>WhatsApp</a>
                </div>
            </div>
            <div class="card-body-box">
                <div class="row g-3 small">
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 border d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-lock me-2 text-muted"></i>Admin 2-Step OTP</span>
                            <span class="badge {{ $systemHealth['two_step'] ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning-emphasis' }}">
                                {{ $systemHealth['two_step'] ? 'Active' : 'Disabled' }}
                            </span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 border d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-robot me-2 text-muted"></i>reCAPTCHA v2</span>
                            <span class="badge {{ $systemHealth['recaptcha'] ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning-emphasis' }}">
                                {{ $systemHealth['recaptcha'] ? 'Active' : 'Not Configured' }}
                            </span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 border d-flex justify-content-between align-items-center">
                            <span><i class="fab fa-whatsapp me-2 text-success"></i>WhatsApp Widget</span>
                            <span class="badge {{ $systemHealth['whatsapp_enabled'] ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                                {{ $systemHealth['whatsapp_enabled'] ? 'Visible' : 'Hidden' }}
                            </span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 border d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-chart-line me-2 text-muted"></i>Google Analytics 4</span>
                            <span class="badge {{ $systemHealth['ga4'] ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                                {{ $systemHealth['ga4'] ? 'Connected' : 'Pending' }}
                            </span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 border d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-sitemap me-2 text-muted"></i>XML Sitemap</span>
                            <a href="{{ url('/sitemap.xml') }}" target="_blank" rel="noopener" class="badge bg-primary-subtle text-primary text-decoration-none">Open /sitemap.xml</a>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 border d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-bug me-2 text-muted"></i>Debug Mode</span>
                            <span class="badge {{ $systemHealth['app_debug'] ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success' }}">
                                {{ $systemHealth['app_debug'] ? 'ON (Dev)' : 'OFF (Safe)' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-box mb-0 h-100">
            <div class="card-header-box">
                <h5 class="mb-0"><i class="fas fa-users-cog text-success me-2"></i>Admin Accounts</h5>
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-brand">Manage</a>
            </div>
            <div class="card-body-box">
                <div class="row g-3 text-center">
                    <div class="col-4">
                        <div class="p-3 rounded-3 border bg-light">
                            <div class="fs-3 fw-bold text-dark">{{ $totalAdmins ?? 1 }}</div>
                            <div class="small text-muted">Total</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 rounded-3 border bg-light">
                            <div class="fs-3 fw-bold text-success">{{ $activeAdmins ?? 1 }}</div>
                            <div class="small text-muted">Active</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 rounded-3 border bg-light">
                            <div class="fs-3 fw-bold text-warning-emphasis">{{ $superAdmins ?? 1 }}</div>
                            <div class="small text-muted">Super</div>
                        </div>
                    </div>
                </div>
                <div class="mt-3 pt-3 border-top d-flex justify-content-between align-items-center small">
                    <span class="text-muted">Need to update your own password?</span>
                    <a href="{{ route('admin.account.password') }}" class="fw-semibold text-decoration-none" style="color: var(--primary);">
                        Change Password <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Accessible Modules Grid -->
<div class="card-box">
    <div class="card-header-box">
        <div>
            <h5 class="mb-0">Your Accessible Management Modules</h5>
            <small class="text-muted">Quick jump to every module authorized for your administrator profile</small>
        </div>
    </div>
    <div class="card-body-box">
        <div class="row g-4">
            @forelse($accessibleModules as $module)
                <div class="col-md-4">
                    <div class="card h-100 border p-3 rounded-3 shadow-none">
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px; background-color: var(--primary-subtle); color: var(--primary);">
                                <i class="{{ $module['icon'] }} fs-5"></i>
                            </div>
                            <div class="min-w-0">
                                <h6 class="mb-0 fw-bold">{{ $module['title'] }}</h6>
                                @if(!empty($module['count_label']))
                                    <div class="small text-muted">{{ $module['count_label'] }}</div>
                                @endif
                            </div>
                        </div>
                        <p class="text-muted small flex-grow-1 mb-3">{{ $module['description'] }}</p>
                        <a href="{{ $module['route'] }}" class="btn btn-outline-secondary btn-sm w-100 d-flex align-items-center justify-content-between">
                            <span>Open Module</span>
                            <i class="fas fa-chevron-right" style="font-size: 11px;"></i>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info mb-0">
                        <i class="fas fa-info-circle me-2"></i> You currently do not have specific module permissions assigned. Please contact the Super Administrator.
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
