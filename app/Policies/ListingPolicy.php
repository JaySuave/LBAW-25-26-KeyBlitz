<?php

namespace App\Policies;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ListingPolicy
{
    use HandlesAuthorization;

    public function before(User $user): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    /**
     * Sellers can view their listing dashboard.
     */
    public function viewAny(User $user): bool
    {
        return $user->isSeller();
    }

    /**
     * Sellers can access a specific listing if they own it.
     */
    public function view(User $user, Listing $listing): bool
    {
        return $this->ownsListing($user, $listing);
    }

    /**
     * Only sellers can create listings.
     */
    public function create(User $user): bool
    {
        return $user->isSeller();
    }

    /**
     * Sellers may update their own listings.
     */
    public function update(User $user, Listing $listing): bool
    {
        return $this->ownsListing($user, $listing);
    }

    /**
     * Sellers may delete their own listings.
     */
    public function delete(User $user, Listing $listing): bool
    {
        return $this->ownsListing($user, $listing);
    }

    private function ownsListing(User $user, Listing $listing): bool
    {
        return $user->isSeller()
            && optional($listing->seller)->user_id === $user->user_id;
    }
}
