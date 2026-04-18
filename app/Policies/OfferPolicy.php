<?php
// app/Policies/OfferPolicy.php
namespace App\Policies;

use App\Models\User;
use App\Models\Offer;

class OfferPolicy
{
    public function update(User $user, Offer $offer)
    {
        // Только владелец оффера может редактировать
        return $user->owner && $user->owner->id === $offer->owner_id;
    }
    
    public function delete(User $user, Offer $offer)
    {
        // Только владелец оффера может удалять
        return $user->owner && $user->owner->id === $offer->owner_id;
    }
}