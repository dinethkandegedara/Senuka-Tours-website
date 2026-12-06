@extends('admin.layouts.app', ['pageTitle' => 'Edit Tour', 'title' => 'Edit Tour'])

@section('content')
<form id="tourBuilderForm" method="POST" action="{{ route('admin.tours.update', $tour) }}" enctype="multipart/form-data" novalidate>
    @csrf
    @method('PUT')
    @include('admin.tours._form', ['tour' => $tour])
</form>
@endsection
