<?php

namespace App\Providers;

use App\Models\Order;
use App\Models\User;
use App\Models\WasteSubmission;
use App\Models\WithdrawalRequest;
use App\Observers\UserObserver;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // Aktifkan observer untuk otomatis membuat EcoWallet saat user baru terdaftar
        User::observe(UserObserver::class);

        // Mapping alias tipe referensi polimorfik pada tabel eco_transactions
        Relation::morphMap([
            'submission' => WasteSubmission::class,
            'withdrawal' => WithdrawalRequest::class,
            'order' => Order::class,
        ]);

        // Gate otorisasi aksi sensitif khusus role admin
        Gate::define('approve-submission', fn (User $user): bool => $user->role === 'admin');
        Gate::define('process-withdrawal', fn (User $user): bool => $user->role === 'admin');
    }
}
