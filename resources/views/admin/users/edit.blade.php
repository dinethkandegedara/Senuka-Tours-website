@extends('admin.layouts.app', ['pageTitle' => 'Edit Administrator', 'title' => 'Edit Administrator'])

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-box">
            <div class="card-header-box">
                <div>
                    <h5 class="mb-0">Edit Administrator: {{ $user->name }}</h5>
                    <small class="text-muted">Modify administrator details, access role, or reset password</small>
                </div>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Back to Listing
                </a>
            </div>

            <div class="card-body-box">
                @if($errors->any())
                    <div class="alert alert-danger py-2 mb-4">
                        <ul class="mb-0 ps-3 fs-7">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.users.update', $user) }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label fw-semibold fs-7">Full Name <span class="text-danger">*</span></label>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required class="form-control @error('name') is-invalid @enderror">
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold fs-7">Email Address <span class="text-danger">*</span></label>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required class="form-control @error('email') is-invalid @enderror">
                        </div>
                    </div>

                    <div class="p-3 border rounded-3 bg-light bg-opacity-50 mb-3">
                        <label class="form-label fw-bold mb-1 fs-7">Password Update (Optional)</label>
                        <p class="text-muted fs-8 mb-2">Leave blank if you do not want to change this administrator's password.</p>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="password" class="form-label fw-semibold fs-8">New Password</label>
                                <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Min 8 characters">
                            </div>
                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label fw-semibold fs-8">Confirm New Password</label>
                                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Repeat new password">
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="role" class="form-label fw-semibold fs-7">Account Role <span class="text-danger">*</span></label>
                            <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" onchange="togglePermissionSection(this.value)">
                                <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Standard Administrator (Modular Permissions)</option>
                                <option value="super_admin" {{ old('role', $user->role) === 'super_admin' ? 'selected' : '' }}>Super Admin (Unrestricted Full Authority)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="status" class="form-label fw-semibold fs-7">Account Status <span class="text-danger">*</span></label>
                            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                                <option value="active" {{ old('status', $user->status) === 'active' ? 'selected' : '' }}>Active (Can log in)</option>
                                <option value="inactive" {{ old('status', $user->status) === 'inactive' ? 'selected' : '' }}>Inactive (Access blocked)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Permissions Assignment -->
                    @php
                        $userPermissionSlugs = $user->permissions->pluck('slug')->toArray();
                    @endphp
                    <div id="permissionsSection" class="p-3 border rounded-3 bg-light mb-4">
                        <label class="form-label fw-bold mb-1">
                            <i class="fas fa-shield-alt text-primary me-1"></i> Module Permissions Assignment
                        </label>
                        <p class="text-muted fs-7 mb-3">Select the specific management modules this administrator can view and manage:</p>

                        <div class="row g-2">
                            @foreach($permissions as $perm)
                                <div class="col-md-4">
                                    <div class="card p-2 border bg-white h-100">
                                        <div class="form-check">
                                            <input class="form-check-input perm-checkbox" type="checkbox" name="permissions[]" value="{{ $perm->slug }}" id="perm_{{ $perm->id }}"
                                                {{ (is_array(old('permissions')) ? in_array($perm->slug, old('permissions')) : in_array($perm->slug, $userPermissionSlugs)) ? 'checked' : '' }}>
                                            <label class="form-check-label fw-semibold fs-7" for="perm_{{ $perm->id }}">
                                                {{ $perm->name }}
                                            </label>
                                            <div class="text-muted fs-8">{{ $perm->description }}</div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn-brand">
                            <i class="fas fa-save"></i> Update Administrator
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function togglePermissionSection(role) {
        const sec = document.getElementById('permissionsSection');
        if (role === 'super_admin') {
            sec.style.opacity = '0.5';
            sec.style.pointerEvents = 'none';
        } else {
            sec.style.opacity = '1';
            sec.style.pointerEvents = 'auto';
        }
    }
    document.addEventListener('DOMContentLoaded', function() {
        togglePermissionSection(document.getElementById('role').value);
    });
</script>
@endpush
