<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    // Hanya pemilik produk (penjual) yang dapat mengubah produk
    public function update(User $user, Product $product): bool
    {
        return $user->role === 'user' && (int) $product->seller_id === (int) $user->id;
    }

    // Produk hanya boleh dihapus pemiliknya jika belum pernah ada pesanan
    public function delete(User $user, Product $product): bool
    {
        return $this->update($user, $product) && ! $product->orders()->exists();
    }
}
