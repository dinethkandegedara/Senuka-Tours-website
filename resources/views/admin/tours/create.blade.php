@extends('admin.layouts.app', ['pageTitle' => 'Create New Tour', 'title' => 'Create Tour'])

@section('content')
<form id="tourBuilderForm" method="POST" action="{{ route('admin.tours.store') }}" enctype="multipart/form-data" novalidate>
    @csrf
    @include('admin.tours._form')
</form>
@endsection
