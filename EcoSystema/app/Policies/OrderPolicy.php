<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    // Admin dapat melihat semua pesanan; user hanya pesanan miliknya sebagai pembeli
    public function view(User $user, Order $order): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        return (int) $order->buyer_id === (int) $user->id;
    }
}
