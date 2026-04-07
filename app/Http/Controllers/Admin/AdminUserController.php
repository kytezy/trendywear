<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class AdminUserController extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index(Request $request): View
    {
        $query = User::query();

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by role
        if ($request->filled('role')) {
            if ($request->role === 'admin') {
                $query->where('is_admin', true);
            } elseif ($request->role === 'user') {
                $query->where('is_admin', false)->where('role', 'user');
            }
        }

        // Filter by status (verified)
        if ($request->filled('verified')) {
            if ($request->verified === 'verified') {
                $query->whereNotNull('email_verified_at');
            } elseif ($request->verified === 'unverified') {
                $query->whereNull('email_verified_at');
            }
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', Carbon::parse($request->date_from));
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', Carbon::parse($request->date_to));
        }

        // Sort
        $sort = $request->get('sort', 'newest');
        switch ($sort) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        $users = $query->paginate(20)->appends($request->query());

        // Stats
        $stats = [
            'totalUsers' => User::count(),
            'adminUsers' => User::admins()->count(),
            'verifiedUsers' => User::whereNotNull('email_verified_at')->count(),
            'newUsersThisMonth' => User::where('created_at', '>=', Carbon::now()->startOfMonth())->count(),
        ];

        return view('admin.users.index', compact('users', 'stats'));
    }

    /**
     * Show user details.
     */
    public function show(User $user): View
    {
        $user->load(['orders', 'addresses']);

        // User stats
        $userStats = [
            'totalOrders' => $user->orders()->count(),
            'totalSpent' => $user->orders()->where('payment_status', 'paid')->sum('total'),
            'pendingOrders' => $user->orders()->where('status', 'pending')->count(),
            'completedOrders' => $user->orders()->where('status', 'delivered')->count(),
        ];

        return view('admin.users.show', compact('user', 'userStats'));
    }

    /**
     * Show the form for editing the user.
     */
    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the user.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|in:user,admin,super_admin',
            'is_admin' => 'boolean',
        ]);

        // Prevent removing own admin status
        $currentUser = auth()->user();
        if ($user->id === $currentUser->id && $validated['role'] === 'user') {
            return back()->with('error', 'You cannot change your own role.');
        }

        $validated['is_admin'] = $validated['role'] === 'admin' || $validated['role'] === 'super_admin';

        $user->update($validated);

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    /**
     * Update user password.
     */
    public function updatePassword(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Password updated successfully.');
    }

    /**
     * Remove the user.
     */
    public function destroy(User $user): RedirectResponse
    {
        // Prevent deleting self
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        // Check if user has orders
        $orderCount = $user->orders()->count();
        if ($orderCount > 0) {
            // Soft delete user but keep orders
            // Or you can handle this differently based on requirements
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }

    /**
     * Toggle user admin status.
     */
    public function toggleAdmin(User $user): RedirectResponse
    {
        // Prevent toggling own admin status
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot change your own admin status.');
        }

        $newStatus = !$user->is_admin;
        $user->update([
            'is_admin' => $newStatus,
            'role' => $newStatus ? 'admin' : 'user',
        ]);

        $status = $newStatus ? 'granted' : 'revoked';
        return redirect()->route('admin.users.index')
            ->with('success', "Admin access {$status} for {$user->name}.");
    }

    /**
     * Verify user email.
     */
    public function verifyEmail(User $user): RedirectResponse
    {
        if ($user->email_verified_at) {
            return back()->with('info', 'Email is already verified.');
        }

        $user->update([
            'email_verified_at' => now(),
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Email verified successfully.');
    }
}
