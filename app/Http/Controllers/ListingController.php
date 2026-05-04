<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Listing;
use App\Models\Game;
use App\Models\GameItem;
use App\Models\Category;
use App\Models\Image;
use App\Models\Notification; 
use Illuminate\Support\Facades\DB;

class ListingController extends Controller
{
    public function myListings()
    {
        $this->authorize('viewAny', Listing::class);

        $sellerProfile = auth()->user()->sellerProfile;

        if (!$sellerProfile) {
            abort(403, 'Seller profile missing.');
        }

        $listings = $sellerProfile->listings()
            ->with('game')
            ->withCount('gameItems')
            ->get();

        return view('pages.mine', compact('listings'));
    }

    public function edit($id)
    {
        $listing = Listing::with('game')->findOrFail($id);

        $this->authorize('update', $listing);

        return view('pages.edit', compact('listing'));
    }

    public function update(Request $request, $id)
    {
        $listing = Listing::findOrFail($id);

        $this->authorize('update', $listing);

        $request->validate([
            'price' => 'required|numeric|min:0',
            'discount_percent' => 'nullable|integer|min:0|max:100',
            'status' => 'required|in:Ongoing,Closed',
            'keys' => 'nullable|string',
        ]);

        if ($request->input('status') === 'Ongoing' && !GameItem::where('listing_id', $listing->listing_id)->exists()) {
            return back()->withErrors(['status' => 'Cannot set to Ongoing without any available keys.']);
        }

        $listing->update($request->only(['price', 'discount_percent', 'status']));

        $added = 0;
        $keysRaw = trim((string) $request->input('keys', ''));
        if ($keysRaw !== '') {
            $keys = array_filter(array_map('trim', preg_split('/\r?\n/', $keysRaw)));
            $keys = array_unique($keys);

            if (!empty($keys)) {
                $existingKeys = GameItem::whereIn('key_value', $keys)->pluck('key_value')->toArray();
                $newKeys = array_diff($keys, $existingKeys);

                $region = GameItem::where('listing_id', $listing->listing_id)->value('region') ?? 'Global';

                foreach ($newKeys as $key) {
                    try {
                        GameItem::create([
                            'key_value' => $key,
                            'region' => $region,
                            'game_id' => $listing->game_id,
                            'listing_id' => $listing->listing_id,
                            'owner_id' => auth()->id(),
                        ]);
                        $added++;
                    } catch (\Exception $e) {
                        continue;
                    }
                }
            }
        }

        if ($added > 0) {
            $this->notifyWishlistUsers($listing->game, auth()->id());
        }

        return redirect()
            ->route('listing.mine')
            ->with('success', $added > 0 ? "Listing updated. Added $added new keys." : 'Listing updated successfully!');
    }

   public function destroy($id)
{
    $listing = Listing::findOrFail($id);
    $this->authorize('delete', $listing);
    

    GameItem::where('listing_id', $listing->listing_id)->delete();
    
    $listing->delete();
    
    return redirect()->route('listing.mine')->with('success', 'Listing deleted successfully.');
}



public function create()
{
    $this->authorize('create', Listing::class);

    $games = Game::orderBy('title')->get();
    $categories = Category::orderBy('name')->get(); 

    return view('pages.create', compact('games', 'categories'));
}
public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'platform' => 'required|in:PC,PlayStation 5,Xbox Series X/S,Nintendo Switch',
        'price' => 'required|numeric|min:0.01',
        'discount_percent' => 'nullable|integer|min:0|max:100',
        'region' => 'required|in:Global,EU,NA,LATAM,Asia,ROW',
        'keys' => 'required|string',
        'cover_image' => 'nullable|file|mimes:jpg,jpeg,png,gif|max:2048',
        'category_ids' => 'nullable|array',
        'category_ids.*' => 'integer|exists:category,category_id',
        'description' => 'nullable|string',
    ]);

    $seller = auth()->user()->sellerProfile;
    if (!$seller) {
        return redirect()->route('home')->with('error', 'You need to be a seller to create listings.');
    }

    // Create or find the game
    $game = Game::firstOrCreate(
        [
            'title' => $validated['title'],
            'platform' => $validated['platform'],
        ],
        [
            'description' => $validated['description'] ?? null,
            'release_date' => null,
            'rating' => null,
        ]
    );


    if (!empty($validated['category_ids']) && is_array($validated['category_ids'])) {
        foreach ($validated['category_ids'] as $catId) {
            DB::statement(
                'INSERT INTO game_category (game_id, category_id) VALUES (?, ?) ON CONFLICT (game_id, category_id) DO NOTHING',
                [$game->game_id, $catId]
            );
        }
    }


    if ($request->hasFile('cover_image')) {
        $file = $request->file('cover_image');
        $filename = $file->hashName();
        $destDir = public_path('images/game-covers');
        if (!is_dir($destDir)) {
            mkdir($destDir, 0755, true);
        }
        $file->move($destDir, $filename);

        Image::create([
            'game_id' => $game->game_id,
            'path' => 'images/game-covers/' . $filename,
            'name' => $game->title,
        ]);
    }


    $listing = Listing::create([
        'game_id' => $game->game_id,
        'seller_id' => $seller->seller_id,
        'price' => $validated['price'],
        'discount_percent' => $validated['discount_percent'] ?? 0,
        'status' => 'Ongoing',
    ]);


    $keys = array_filter(array_map('trim', explode("\n", $validated['keys'])));
    if (empty($keys)) {
        $listing->delete();
        return back()->with('error', 'Please provide at least one valid game key.')->withInput();
    }

    $keys = array_unique($keys);
    $existingKeys = GameItem::whereIn('key_value', $keys)->pluck('key_value')->toArray();
    $newKeys = array_diff($keys, $existingKeys);

    $inserted = 0;
    foreach ($newKeys as $key) {
        try {
            GameItem::create([
                'key_value' => $key,
                'region' => $validated['region'],
                'game_id' => $game->game_id,
                'listing_id' => $listing->listing_id,
                'owner_id' => auth()->id(),
            ]);
            $inserted++;
        } catch (\Exception $e) {
            continue;
        }
    }

    if ($inserted > 0) {
        $this->notifyWishlistUsers($game, auth()->id());
        $message = "Listing created successfully! Added $inserted new keys.";
        if (count($existingKeys) > 0) {
            $message .= " Skipped " . count($existingKeys) . " duplicate keys.";
        }
        return redirect()->route('listing.mine')->with('success', $message);
    } else {
        $listing->delete();
        return back()->with('error', 'All provided keys already exist in the system.')->withInput();
    }
}
private function notifyWishlistUsers($game, $sellerUserId)
    {
        // Get all users who have this game in wishlist, excluding the seller themselves
        $usersToNotify = DB::table('wishlist')
            ->where('game_id', $game->game_id)
            ->where('user_id', '!=', $sellerUserId)
            ->pluck('user_id');

        foreach ($usersToNotify as $userId) {
            Notification::create([
                'user_id' => $userId,
                'message' => "Great news! '{$game->title}' is now available for purchase.",
                'type' => 'Wishlist',
                'date' => now(),
                'read' => false,
            ]);
        }
    }
}
