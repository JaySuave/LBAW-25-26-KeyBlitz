<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Listing;
use App\Models\Cart;
use App\Models\Review;
use App\Models\Image;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function show(): View
    {
        $user = Auth::user();
        return view('pages.profile', ['user' => $user]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(Request $request): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Validation rules
        $validated = $request->validate([
            'username' => [
                'required', 'string', 'max:255',
                // Ensure unique username, ignoring the current user's ID
                Rule::unique('users', 'username')->ignore($user->user_id, 'user_id')
            ],
            'email' => [
                'required', 'string', 'email', 'max:255',
                // Ensure unique email, ignoring the current user's ID
                Rule::unique('users', 'email')->ignore($user->user_id, 'user_id')
            ],
            // Password is optional. Only validate if the user typed something.
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        // Update basic fields
        $user->username = $validated['username'];
        $user->email = $validated['email'];

        // Only update password if a new one was provided
        if ($request->filled('password')) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        // Redirect back with a success message
        return redirect()->route('profile.show')
            ->with('status', 'Profile updated successfully!');
    }

    /**
     * Update the authenticated user's avatar (profile picture).
     */
    public function updateAvatar(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'avatar' => ['required', 'file', 'mimes:jpg,jpeg,png,gif,webp', 'max:2048'],
        ]);

        $oldAvatarId = $user->avatar_id;

        DB::transaction(function () use ($user, $validated) {
            $file = $validated['avatar'];
            $filename = $file->hashName();
            $relativePath = 'images/avatars/' . $filename;

            $destDir = public_path('images/avatars');
            if (!is_dir($destDir)) {
                mkdir($destDir, 0755, true);
            }
            $file->move($destDir, $filename);

            $image = Image::create([
                'path' => $relativePath,
                'name' => $user->username . ' avatar',
                'game_id' => null,
            ]);

            $user->avatar_id = $image->image_id;
            $user->save();
        });

        // Clean up old avatar file if it's no longer used.
        if ($oldAvatarId) {
            $inUse = DB::table('users')->where('avatar_id', $oldAvatarId)->exists();
            $isGameImage = DB::table('image')->where('image_id', $oldAvatarId)->whereNotNull('game_id')->exists();

            if (!$inUse && !$isGameImage) {
                $oldPath = DB::table('image')->where('image_id', $oldAvatarId)->value('path');
                DB::table('image')->where('image_id', $oldAvatarId)->delete();

                $oldRelative = ltrim((string) $oldPath, '/');
                if ($oldRelative !== '' && Storage::disk('public')->exists($oldRelative)) {
                    Storage::disk('public')->delete($oldRelative);
                }
            }
        }

        return redirect()->route('profile.show')->with('status', 'Profile picture updated successfully!');
    }

    /**
     * Delete/anonymize the authenticated user's account.
     * - Close their listings
     * - Remove their listings from carts
     * - Anonymize reviews
     * - Retain orders, reviews, and listings data
     */
    public function destroy(Request $request): RedirectResponse
    {
        $user = Auth::user();

        DB::transaction(function () use ($user) {
            $now = now();
            $avatarId = $user->avatar_id;

            // Close listings and remove from carts
            if ($user->sellerProfile) {
                $listingIds = $user->sellerProfile->listings()->pluck('listing_id');

                if ($listingIds->isNotEmpty()) {
                    Listing::whereIn('listing_id', $listingIds)
                        ->update(['status' => 'Closed', 'updated_at' => DB::raw('NOW()')]);

                    DB::table('cart_listing')->whereIn('listing_id', $listingIds)->delete();
                }
            }

            // Anonymize reviews
            Review::where('user_id', $user->user_id)->update(['user_id' => null]);

            // Clear cart and wishlist, notifications
            Cart::where('user_id', $user->user_id)->delete();
            DB::table('wishlist')->where('user_id', $user->user_id)->delete();
            DB::table('notification')->where('user_id', $user->user_id)->delete();

            // Anonymize user record
            $user->username = 'user' . $user->user_id;
            $user->email = 'anon+' . $user->user_id . '@deleted.invalid';
            $user->password = Hash::make('Deleted');
            $user->remember_token = null;
            $user->is_active = false;
            $user->deleted_at = $now;
            $user->avatar_id = null;
            $user->save();

            // Delete avatar image if unused elsewhere and not tied to a game
            if ($avatarId) {
                $inUse = DB::table('users')->where('avatar_id', $avatarId)->exists();
                $isGameImage = DB::table('image')->where('image_id', $avatarId)->whereNotNull('game_id')->exists();
                if (!$inUse && !$isGameImage) {
                    DB::table('image')->where('image_id', $avatarId)->delete();
                }
            }
        });

        Auth::logout();

        return redirect()->route('home')->with('status', 'Account deleted successfully.');
    }
}