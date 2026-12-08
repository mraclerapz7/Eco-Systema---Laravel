<?php

namespace App\Services;

use App\Models\User;
use App\Models\WasteCategory;
use App\Models\WasteSubmission;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SubmissionService
{
    public function __construct(
        protected WalletService $walletService
    ) {}

    public function createSubmission(User $user, array $data): WasteSubmission
    {
        return WasteSubmission::create([
            'code' => 'SUB-' . now()->format('Ymd') . '-' . Str::upper(Str::random(4)),
            'user_id' => $user->id,
            'collection_point_id' => $data['collection_point_id'],
            'waste_category_id' => $data['waste_category_id'],
            'estimated_weight' => $data['estimated_weight'],
            'status' => 'pending',
            'user_notes' => $data['user_notes'] ?? null,
        ]);
    }

    public function cancelByUser(WasteSubmission $submission): WasteSubmission
    {
        if ($submission->status !== 'pending') {
            throw ValidationException::withMessages([
                'status' => 'Hanya setoran berstatus pending yang dapat dibatalkan.',
            ]);
        }

        $submission->update(['status' => 'cancelled']);

        return $submission;
    }

    public function receiveByStaff(WasteSubmission $submission): WasteSubmission
    {
        if ($submission->status !== 'pending') {
            throw ValidationException::withMessages([
                'status' => 'Setoran hanya dapat diterima dari status pending.',
            ]);
        }

        $submission->update([
            'status' => 'received',
            'received_at' => now(),
        ]);

        return $submission;
    }

    public function inspectByStaff(
        WasteSubmission $submission,
        User $staff,
        array $data,
        ?UploadedFile $proofPhoto = null
    ): WasteSubmission {
        if ($submission->status !== 'received') {
            throw ValidationException::withMessages([
                'status' => 'Pemeriksaan hanya dapat dilakukan setelah setoran berstatus received.',
            ]);
        }

        $photoPath = $submission->proof_photo;
        if ($proofPhoto) {
            $photoPath = $proofPhoto->store('proofs', 'public');
        }

        $submission->update([
            'waste_category_id' => $data['waste_category_id'] ?? $submission->waste_category_id,
            'actual_weight' => $data['actual_weight'],
            'staff_notes' => $data['staff_notes'] ?? null,
            'proof_photo' => $photoPath,
            'inspected_by' => $staff->id,
            'inspected_at' => now(),
            'status' => 'inspected',
        ]);

        return $submission;
    }

    public function rejectByStaff(WasteSubmission $submission, User $staff, string $reason): WasteSubmission
    {
        if (! in_array($submission->status, ['pending', 'received'], true)) {
            throw ValidationException::withMessages([
                'status' => 'Setoran pada status ini tidak dapat ditolak oleh Staff.',
            ]);
        }

        $submission->update([
            'status' => 'rejected',
            'staff_notes' => $reason,
            'inspected_by' => $staff->id,
            'inspected_at' => now(),
        ]);

        return $submission;
    }

    public function approveByAdmin(WasteSubmission $submission, User $admin, ?string $adminNotes = null): WasteSubmission
    {
        return DB::transaction(function () use ($submission, $admin, $adminNotes) {
            $locked = WasteSubmission::where('id', $submission->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== 'inspected') {
                throw ValidationException::withMessages([
                    'status' => 'Hanya setoran berstatus inspected yang dapat disetujui Admin.',
                ]);
            }

            if (empty($locked->actual_weight) || (float) $locked->actual_weight <= 0) {
                throw ValidationException::withMessages([
                    'actual_weight' => 'Persetujuan ditolak: berat aktual belum diisi oleh Staff.',
                ]);
            }

            $category = WasteCategory::findOrFail($locked->waste_category_id);
            $rateSnapshot = (float) $category->coins_per_kg;
            $coinsEarned = round((float) $locked->actual_weight * $rateSnapshot, 2);

            $locked->update([
                'coins_rate_snapshot' => $rateSnapshot,
                'coins_earned' => $coinsEarned,
                'status' => 'approved',
                'approved_by' => $admin->id,
                'approved_at' => now(),
                'admin_notes' => $adminNotes ?? $locked->admin_notes,
            ]);

            $this->walletService->creditLedger(
                userId: $locked->user_id,
                type: 'earn',
                coinsAmount: $coinsEarned,
                balanceAmount: 0,
                description: 'Reward setoran #' . $locked->code . ' (' . $locked->actual_weight . ' kg ' . $category->name . ')',
                referenceType: 'submission',
                referenceId: $locked->id
            );

            return $locked;
        });
    }

    public function rejectByAdmin(WasteSubmission $submission, User $admin, string $adminNotes): WasteSubmission
    {
        return DB::transaction(function () use ($submission, $admin, $adminNotes) {
            $locked = WasteSubmission::where('id', $submission->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== 'inspected') {
                throw ValidationException::withMessages([
                    'status' => 'Hanya setoran berstatus inspected yang dapat ditolak oleh Admin.',
                ]);
            }

            $locked->update([
                'status' => 'rejected',
                'approved_by' => $admin->id,
                'admin_notes' => $adminNotes,
            ]);

            return $locked;
        });
    }
}
