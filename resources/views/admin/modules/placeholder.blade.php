@extends('admin.layouts.app', ['pageTitle' => $moduleName, 'title' => $moduleName])

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-box text-center p-5">
            <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 80px; height: 80px; background-color: var(--primary-subtle); color: var(--primary);">
                <i class="{{ $icon }} fs-1"></i>
            </div>
            <h3 class="fw-bold mb-2">{{ $moduleName }}</h3>
            <span class="badge bg-light text-muted border px-3 py-1 mb-3">Module Permission: {{ $moduleSlug }}</span>
            <p class="text-muted fs-6 mb-4 max-w-500 mx-auto">
                {{ $description }}
            </p>
            <div class="p-3 bg-light rounded-3 d-inline-block text-start mb-4">
                <div class="d-flex align-items-center gap-2 text-success fw-semibold fs-7 mb-1">
                    <i class="fas fa-check-circle"></i> Authorization Verified
                </div>
                <div class="text-muted fs-8">
                    Your account has successfully passed the <code>EnsureModulePermission</code> middleware check for <code>{{ $moduleSlug }}</code>.
                </div>
            </div>
            <div>
                <a href="{{ route('admin.dashboard') }}" class="btn-brand">
                    <i class="fas fa-arrow-left"></i> Return to Dashboard
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
