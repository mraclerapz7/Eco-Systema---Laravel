<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WasteReport;

class WasteReportPolicy
{
    // Admin lihat semua; staff hanya laporan yang ditugaskan kepadanya; user hanya miliknya
    public function view(User $user, WasteReport $report): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        if ($user->role === 'staff') {
            return (int) $report->assigned_staff_id === (int) $user->id;
        }

        return (int) $report->user_id === (int) $user->id;
    }
}
