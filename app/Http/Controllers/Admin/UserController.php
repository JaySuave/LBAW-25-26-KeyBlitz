<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Admin;
use App\Models\SellerProfile;

class UserController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', User::class);

        // Custom ordering so users with pending seller requests appear first
        $users = User::with(['admin', 'sellerProfile'])
            ->orderByRaw("
                CASE (
                    SELECT status 
                    FROM seller_profile 
                    WHERE seller_profile.user_id = users.user_id 
                    LIMIT 1
                )
                WHEN 'pending' THEN 0
                WHEN 'approved' THEN 1
                WHEN 'rejected' THEN 2
                ELSE 3
                END
            ")
            ->orderBy('user_id')
            ->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function edit(User $user)
    {
        $this->authorize('view', $user);
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $this->authorize('update', $user);

        $request->validate([
            'username' => 'required|string|max:50',
            'email' => 'required|email|max:100|unique:users,email,' . $user->user_id . ',user_id',
            'role' => 'required|in:user,seller,admin',
        ]);

        // Update basic user fields
        $user->update($request->only(['username', 'email']));

        // Handle role transitions and related tables
        $this->updateUserRole($user, $request->role);

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    public function approveSeller(User $user)
    {
        $this->authorize('update', $user);

        $profile = $user->sellerProfile;

        // Create seller profile if it does not exist, otherwise approve it
        if (!$profile) {
            SellerProfile::create([
                'user_id' => $user->user_id,
                'status' => 'approved',
                'rep_badge' => 'New',
                'no_sales' => 0
            ]);
        } else {
            $profile->update(['status' => 'approved']);
        }

        // Ensure seller cannot remain admin at the same time
        if ($user->admin) {
            $user->admin->delete();
        }

        return redirect()->back()->with('success', 'Seller request approved.');
    }

    public function rejectSeller(User $user)
    {
        $this->authorize('update', $user);

        if ($user->sellerProfile) {
            $user->sellerProfile->update(['status' => 'rejected']);
        }

        return redirect()->back()->with('success', 'Seller request rejected.');
    }

    private function updateUserRole(User $user, string $role)
    {
        if ($role === 'admin') {
            // Admins cannot be sellers
            if ($user->sellerProfile) {
                $user->sellerProfile->delete();
            }

            if (!$user->admin) {
                Admin::create(['user_id' => $user->user_id]);
            }
            return;
        }

        if ($role === 'seller') {
            // Sellers cannot be admins
            if ($user->admin) {
                $user->admin->delete();
            }

            if ($user->sellerProfile) {
                $user->sellerProfile->update(['status' => 'approved']);
            } else {
                SellerProfile::create([
                    'user_id' => $user->user_id,
                    'status' => 'approved',
                    'rep_badge' => 'New',
                    'no_sales' => 0
                ]);
            }
            return;
        }

        // Default role: basic user (no admin, no seller)
        if ($user->admin) {
            $user->admin->delete();
        }
        if ($user->sellerProfile) {
            $user->sellerProfile->delete();
        }
    }

    public function destroy(User $user)
    {
        $this->authorize('delete', $user);

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }
}
