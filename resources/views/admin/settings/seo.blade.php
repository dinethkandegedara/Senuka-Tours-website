@extends('admin.layouts.app', ['pageTitle' => 'SEO Settings', 'title' => 'SEO Settings'])

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-box">
            <div class="card-header-box">
                <h5 class="mb-0"><i class="fas fa-search-location text-success me-2"></i>Static Page SEO Metadata</h5>
                <div class="d-flex gap-2">
                    <a href="{{ url('/sitemap.xml') }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-sitemap me-1"></i> View Sitemap
                    </a>
                    <a href="{{ url('/robots.txt') }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-robot me-1"></i> View robots.txt
                    </a>
                </div>
            </div>
            <div class="card-body-box">
                <p class="small text-muted mb-4">
                    Customize the SEO title and meta description for each main public page. Leave any field blank to fall back to the built-in default. Individual tours and blog articles manage their own SEO fields in their respective editors.
                </p>

                <form method="POST" action="{{ route('admin.settings.seo.update') }}">
                    @csrf
                    @method('PUT')

                    @foreach($pages as $key => $page)
                        <div class="p-3 rounded-3 border mb-3" style="background: #f8fbf9;">
                            <div class="fw-bold text-dark mb-2">{{ $page['label'] }}</div>
                            <div class="mb-2">
                                <label for="seo_{{ $key }}_title" class="form-label small fw-semibold mb-1">SEO Title</label>
                                <input
                                    type="text"
                                    id="seo_{{ $key }}_title"
                                    name="seo[{{ $key }}][title]"
                                    value="{{ old("seo.{$key}.title", $page['title']) }}"
                                    maxlength="120"
                                    placeholder="{{ $page['default_title'] }}"
                                    class="form-control form-control-sm">
                            </div>
                            <div>
                                <label for="seo_{{ $key }}_description" class="form-label small fw-semibold mb-1">Meta Description</label>
                                <textarea
                                    id="seo_{{ $key }}_description"
                                    name="seo[{{ $key }}][description]"
                                    rows="2"
                                    maxlength="250"
                                    placeholder="{{ $page['default_description'] }}"
                                    class="form-control form-control-sm">{{ old("seo.{$key}.description", $page['description']) }}</textarea>
                            </div>
                        </div>
                    @endforeach

                    <button type="submit" class="btn-brand">
                        <i class="fas fa-save"></i> Save SEO Settings
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card-box">
            <div class="card-header-box">
                <h5 class="mb-0"><i class="fas fa-cogs text-success me-2"></i>Environment SEO Status</h5>
            </div>
            <div class="card-body-box small">
                <div class="mb-3">
                    <div class="text-muted text-uppercase fw-semibold mb-1" style="font-size: 11px;">Canonical Base URL</div>
                    <code>{{ \App\Services\SeoManager::baseUrl() }}</code>
                </div>
                <div class="mb-3">
                    <div class="text-muted text-uppercase fw-semibold mb-1" style="font-size: 11px;">Preferred Host Redirect</div>
                    <span>{{ config('seo.preferred_host') ?: 'Not set (configure SEO_PREFERRED_HOST in .env)' }}</span>
                </div>
                <div class="mb-3">
                    <div class="text-muted text-uppercase fw-semibold mb-1" style="font-size: 11px;">Force HTTPS Redirect</div>
                    <span class="badge {{ config('seo.force_https') ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                        {{ config('seo.force_https') ? 'Enabled' : 'Disabled (local)' }}
                    </span>
                </div>
                <div class="mb-3">
                    <div class="text-muted text-uppercase fw-semibold mb-1" style="font-size: 11px;">Google Analytics 4</div>
                    <span class="badge {{ filled(config('seo.ga4_measurement_id')) ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning-emphasis' }}">
                        {{ filled(config('seo.ga4_measurement_id')) ? config('seo.ga4_measurement_id') : 'Not configured (GA4_MEASUREMENT_ID)' }}
                    </span>
                </div>
                <div class="mb-0">
                    <div class="text-muted text-uppercase fw-semibold mb-1" style="font-size: 11px;">Google Search Console Tag</div>
                    <span class="badge {{ filled(config('seo.google_site_verification')) ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning-emphasis' }}">
                        {{ filled(config('seo.google_site_verification')) ? 'Configured' : 'Not configured (GOOGLE_SITE_VERIFICATION)' }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
