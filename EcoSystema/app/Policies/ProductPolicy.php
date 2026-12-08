<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    public function update(User $user, Product $product): bool
    {
        return $user->role === 'user' && (int) $product->seller_id === (int) $user->id;
    }

    public function delete(User $user, Product $product): bool
    {
        return $this->update($user, $product) && ! $product->orders()->exists();
    }
}
