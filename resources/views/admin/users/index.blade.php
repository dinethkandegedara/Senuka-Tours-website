@extends('admin.layouts.app', ['pageTitle' => 'Administrator Accounts', 'title' => 'Admin Users'])

@section('content')
<div class="card-box">
    <div class="card-header-box flex-wrap gap-2">
        <div>
            <h5 class="mb-0">Administrator Accounts</h5>
            <small class="text-muted">Manage system administrators, roles, and assigned module permissions</small>
        </div>
        <a href="{{ route('admin.users.create') }}" class="btn-brand">
            <i class="fas fa-plus-circle"></i> Add Administrator
        </a>
    </div>

    <!-- Filters & Search -->
    <div class="p-3 border-bottom bg-light bg-opacity-50">
        <form method="GET" action="{{ route('admin.users.index') }}" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control border-start-0" placeholder="Search by name or email...">
                </div>
            </div>
            <div class="col-md-3">
                <select name="role" class="form-select">
                    <option value="">All Account Types</option>
                    <option value="super_admin" {{ request('role') === 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-secondary w-100"><i class="fas fa-filter"></i> Filter</button>
                @if(request()->hasAny(['search', 'role', 'status']))
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary" title="Reset Filters"><i class="fas fa-undo"></i></a>
                @endif
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light fs-7 text-uppercase text-muted">
                <tr>
                    <th class="ps-4">Administrator</th>
                    <th>Account Type</th>
                    <th>Module Permissions</th>
                    <th>Status</th>
                    <th>Last Active</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($admins as $admin)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="user-avatar" style="width: 36px; height: 36px; font-size: 0.85rem;">
                                    {{ strtoupper(substr($admin->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-semibold text-dark">{{ $admin->name }}</div>
                                    <div class="text-muted fs-7">{{ $admin->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($admin->isSuperAdmin())
                                <span class="badge-role-super">
                                    <i class="fas fa-crown me-1"></i> Super Admin
                                </span>
                            @else
                                <span class="badge-role-admin">
                                    <i class="fas fa-user-shield me-1"></i> Administrator
                                </span>
                            @endif
                        </td>
                        <td>
                            @if($admin->isSuperAdmin())
                                <span class="text-muted fs-7 fst-italic">Full Access (All Modules)</span>
                            @else
                                @forelse($admin->permissions as $perm)
                                    <span class="perm-pill">{{ $perm->name }}</span>
                                @empty
                                    <span class="text-danger fs-8">No permissions</span>
                                @endforelse
                            @endif
                        </td>
                        <td>
                            <span class="status-badge {{ $admin->isActive() ? 'status-active' : 'status-inactive' }}">
                                <i class="fas fa-circle" style="font-size: 0.5rem;"></i>
                                {{ ucfirst($admin->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="fs-7 text-muted">
                                {{ $admin->last_login_at ? $admin->last_login_at->format('M d, Y H:i') : 'Never' }}
                            </div>
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-inline-flex align-items-center gap-1">
                                <!-- Status Toggle Form -->
                                <form method="POST" action="{{ route('admin.users.toggle-status', $admin) }}" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-{{ $admin->isActive() ? 'warning' : 'success' }}" title="{{ $admin->isActive() ? 'Deactivate' : 'Activate' }} Account">
                                        <i class="fas {{ $admin->isActive() ? 'fa-user-slash' : 'fa-user-check' }}"></i>
                                    </button>
                                </form>

                                <!-- Edit -->
                                <a href="{{ route('admin.users.edit', $admin) }}" class="btn btn-sm btn-outline-secondary" title="Edit Administrator">
                                    <i class="fas fa-pencil"></i>
                                </a>

                                <!-- Delete -->
                                @if($admin->id !== Auth::id())
                                    <form method="POST" action="{{ route('admin.users.destroy', $admin) }}" class="d-inline" onsubmit="return confirm('Are you sure you want to delete administrator \'{{ $admin->name }}\'? This action will be soft-deleted.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Administrator">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <i class="fas fa-users-slash fs-3 d-block mb-2"></i>
                            No administrator accounts found matching your query.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($admins->hasPages())
        <div class="p-3 border-top d-flex justify-content-end">
            {{ $admins->links() }}
        </div>
    @endif
</div>
@endsection
