@extends('admin.layouts.app', ['pageTitle' => 'Add Testimonial', 'title' => 'Add Testimonial'])

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.testimonials.index') }}" class="text-decoration-none text-muted small">
        <i class="fas fa-arrow-left me-1"></i> Back to Testimonials
    </a>
</div>
<form method="POST" action="{{ route('admin.testimonials.store') }}" enctype="multipart/form-data">
    @csrf
    @include('admin.testimonials._form')
</form>
@endsection
