@extends('admin.layouts.app', ['pageTitle' => 'Dashboard', 'title' => 'Dashboard'])

@section('content')
<div class="row g-4 mb-4">
    <!-- Welcome Card -->
    <div class="col-12">
        <div class="card-box p-4" style="background: linear-gradient(135deg, #144230 0%, #1c5c43 100%); color: #ffffff;">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <span class="badge bg-warning text-dark mb-2 fw-semibold px-2 py-1">
                        {{ $isSuperAdmin ? 'Full System Authority' : 'Assigned Modules Access' }}
                    </span>
                    <h2 class="fw-bold mb-1">Welcome back, {{ $user->name }}!</h2>
                    <p class="mb-0 text-white-50 fs-6">
                        Senuka Tours Administration Control Center. You are logged in as 
                        <strong class="text-white">{{ $isSuperAdmin ? 'Super Administrator' : 'Administrator' }}</strong>.
                    </p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <span class="d-inline-flex align-items-center gap-2 bg-white bg-opacity-10 px-3 py-2 rounded-3 text-white fs-7">
                        <i class="fas fa-clock text-warning"></i>
                        Last Login: {{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'First session' }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    @if($isSuperAdmin)
    <!-- Super Admin Stat Counters -->
    <div class="col-md-4">
        <div class="card-box p-3 h-100 d-flex align-items-center gap-3">
            <div class="rounded-3 p-3 text-white d-flex align-items-center justify-content-center" style="background-color: var(--primary); width: 54px; height: 54px;">
                <i class="fas fa-users-cog fs-4"></i>
            </div>
            <div>
                <div class="text-muted fs-7 fw-semibold text-uppercase">Total Administrators</div>
                <div class="fs-3 fw-bold text-dark">{{ $totalAdmins ?? 1 }}</div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-box p-3 h-100 d-flex align-items-center gap-3">
            <div class="rounded-3 p-3 text-white d-flex align-items-center justify-content-center bg-success" style="width: 54px; height: 54px;">
                <i class="fas fa-user-check fs-4"></i>
            </div>
            <div>
                <div class="text-muted fs-7 fw-semibold text-uppercase">Active Accounts</div>
                <div class="fs-3 fw-bold text-dark">{{ $activeAdmins ?? 1 }}</div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-box p-3 h-100 d-flex align-items-center gap-3">
            <div class="rounded-3 p-3 text-white d-flex align-items-center justify-content-center" style="background-color: var(--accent-gold); width: 54px; height: 54px;">
                <i class="fas fa-crown fs-4"></i>
            </div>
            <div>
                <div class="text-muted fs-7 fw-semibold text-uppercase">Super Admins</div>
                <div class="fs-3 fw-bold text-dark">{{ $superAdmins ?? 1 }}</div>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Accessible Modules Grid -->
<div class="card-box">
    <div class="card-header-box">
        <div>
            <h5 class="mb-0">Your Accessible Management Modules</h5>
            <small class="text-muted">Modules authorized for your administrator profile</small>
        </div>
        @if($isSuperAdmin)
            <a href="{{ route('admin.users.index') }}" class="btn-brand btn-sm">
                <i class="fas fa-user-plus"></i> Manage Admin Users
            </a>
        @endif
    </div>
    <div class="card-body-box">
        <div class="row g-4">
            @forelse($accessibleModules as $module)
                <div class="col-md-4">
                    <div class="card h-100 border p-3 rounded-3 shadow-none hover-shadow">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background-color: var(--primary-subtle); color: var(--primary);">
                                <i class="{{ $module['icon'] }} fs-5"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold">{{ $module['title'] }}</h6>
                                <span class="badge bg-light text-muted border fs-8">{{ $module['slug'] }}</span>
                            </div>
                        </div>
                        <p class="text-muted fs-7 flex-grow-1">{{ $module['description'] }}</p>
                        <a href="{{ $module['route'] }}" class="btn btn-outline-secondary btn-sm w-100 d-flex align-items-center justify-content-between">
                            <span>Open Module</span>
                            <i class="fas fa-chevron-right fs-8"></i>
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
