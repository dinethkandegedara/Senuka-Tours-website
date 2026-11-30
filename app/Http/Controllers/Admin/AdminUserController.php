<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    /**
     * Display a listing of administrators with search, filter, and pagination.
     */
    public function index(Request $request): View
    {
        $query = User::with('permissions')->latest();

        // Search by name or email
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by role
        if ($role = $request->input('role')) {
            if (in_array($role, ['super_admin', 'admin'])) {
                $query->where('role', $role);
            }
        }

        // Filter by status
        if ($status = $request->input('status')) {
            if (in_array($status, ['active', 'inactive'])) {
                $query->where('status', $status);
            }
        }

        $admins = $query->paginate(10)->withQueryString();

        return view('admin.users.index', compact('admins'));
    }

    /**
     * Show the form for creating a new administrator.
     */
    public function create(): View
    {
        $permissions = Permission::all();
        return view('admin.users.create', compact('permissions'));
    }

    /**
     * Store a newly created administrator in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)],
            'role' => ['required', 'string', Rule::in(['super_admin', 'admin'])],
            'status' => ['required', 'string', Rule::in(['active', 'inactive'])],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,slug'],
        ]);

        // If role is regular admin, require at least one permission
        if ($validated['role'] === 'admin' && empty($validated['permissions'])) {
            return back()->withInput()->withErrors([
                'permissions' => 'At least one module permission must be selected for regular administrators.',
            ]);
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'status' => $validated['status'],
            'email_verified_at' => now(),
        ]);

        // Assign permissions if regular admin
        if ($validated['role'] === 'admin' && !empty($validated['permissions'])) {
            $user->syncPermissionSlugs($validated['permissions']);
        }

        return redirect()->route('admin.users.index')
            ->with('success', "Administrator account for '{$user->name}' was created successfully.");
    }

    /**
     * Show the form for editing the specified administrator.
     */
    public function edit(User $user): View
    {
        $permissions = Permission::all();
        $user->load('permissions');

        return view('admin.users.edit', compact('user', 'permissions'));
    }

    /**
     * Update the specified administrator in storage.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'string', 'confirmed', Password::min(8)],
            'role' => ['required', 'string', Rule::in(['super_admin', 'admin'])],
            'status' => ['required', 'string', Rule::in(['active', 'inactive'])],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,slug'],
        ]);

        // Safety Rule: Check if demoting or deactivating the last active Super Admin
        if ($user->isSuperAdmin() && ($validated['role'] !== 'super_admin' || $validated['status'] !== 'active')) {
            $otherSuperAdminsCount = User::where('role', 'super_admin')
                ->where('status', 'active')
                ->where('id', '!=', $user->id)
                ->count();

            if ($otherSuperAdminsCount === 0) {
                return back()->withInput()->withErrors([
                    'status' => 'Safety restriction: You cannot deactivate or demote the system\'s only active Super Administrator.',
                ]);
            }
        }

        // If regular admin, ensure at least one permission
        if ($validated['role'] === 'admin' && empty($validated['permissions'])) {
            return back()->withInput()->withErrors([
                'permissions' => 'At least one module permission must be selected for regular administrators.',
            ]);
        }

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'status' => $validated['status'],
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        if ($validated['role'] === 'admin') {
            $user->syncPermissionSlugs($validated['permissions'] ?? []);
        } else {
            // Super admins don't need individual permissions in pivot
            $user->permissions()->detach();
        }

        return redirect()->route('admin.users.index')
            ->with('success', "Administrator account '{$user->name}' was updated successfully.");
    }

    /**
     * Toggle active/inactive status.
     */
    public function toggleStatus(User $user): RedirectResponse
    {
        $currentAdmin = Auth::user();

        // Safety: Prevent self-deactivation if last super admin
        if ($user->id === $currentAdmin->id && $user->isSuperAdmin()) {
            $otherSuperAdminsCount = User::where('role', 'super_admin')
                ->where('status', 'active')
                ->where('id', '!=', $user->id)
                ->count();

            if ($otherSuperAdminsCount === 0) {
                return back()->withErrors([
                    'error' => 'Safety restriction: You cannot deactivate yourself as the only active Super Admin.',
                ]);
            }
        }

        $newStatus = $user->status === 'active' ? 'inactive' : 'active';
        $user->update(['status' => $newStatus]);

        $statusText = $newStatus === 'active' ? 'activated' : 'deactivated';

        return back()->with('success', "Account for '{$user->name}' was {$statusText} successfully.");
    }

    /**
     * Remove the specified administrator safely from storage.
     */
    public function destroy(User $user): RedirectResponse
    {
        $currentAdmin = Auth::user();

        // Safety 1: Cannot delete self
        if ($user->id === $currentAdmin->id) {
            return back()->withErrors([
                'error' => 'Safety restriction: You cannot delete your own currently logged-in account.',
            ]);
        }

        // Safety 2: Cannot delete the last active Super Admin
        if ($user->isSuperAdmin()) {
            $otherSuperAdminsCount = User::where('role', 'super_admin')
                ->where('status', 'active')
                ->where('id', '!=', $user->id)
                ->count();

            if ($otherSuperAdminsCount === 0) {
                return back()->withErrors([
                    'error' => 'Safety restriction: You cannot delete the system\'s only active Super Administrator.',
                ]);
            }
        }

        $name = $user->name;
        $user->delete(); // Soft delete

        return redirect()->route('admin.users.index')
            ->with('success', "Administrator '{$name}' was safely removed.");
    }
}
