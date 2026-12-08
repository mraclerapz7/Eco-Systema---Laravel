<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WasteSubmission;

class WasteSubmissionPolicy
{
    public function view(User $user, WasteSubmission $submission): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        if ($user->role === 'staff') {
            return $user->collection_point_id !== null
                && (int) $submission->collection_point_id === (int) $user->collection_point_id;
        }

        return (int) $submission->user_id === (int) $user->id;
    }

    public function cancel(User $user, WasteSubmission $submission): bool
    {
        return $user->role === 'user'
            && (int) $submission->user_id === (int) $user->id
            && $submission->status === 'pending';
    }

    public function receive(User $user, WasteSubmission $submission): bool
    {
        return $user->role === 'staff'
            && $user->collection_point_id !== null
            && (int) $submission->collection_point_id === (int) $user->collection_point_id;
    }

    public function inspect(User $user, WasteSubmission $submission): bool
    {
        return $this->receive($user, $submission);
    }

    public function rejectByStaff(User $user, WasteSubmission $submission): bool
    {
        return $this->receive($user, $submission);
    }
}
