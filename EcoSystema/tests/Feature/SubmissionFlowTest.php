<?php

namespace Tests\Feature;

use App\Models\EcoTransaction;
use App\Models\User;
use App\Models\WasteCategory;
use App\Models\WasteCollectionPoint;
use App\Models\WasteSubmission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SubmissionFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_end_to_end_submission_credits_eco_coins_after_staff_inspect_and_admin_approve(): void
    {
        $point = WasteCollectionPoint::create([
            'name' => 'Bank Sampah Bogor Tengah',
            'address' => 'Jl. Juanda',
            'latitude' => -6.5971,
            'longitude' => 106.8060,
            'is_active' => true,
        ]);
        $category = WasteCategory::create([
            'name' => 'Plastik PET',
            'coins_per_kg' => 50,
            'is_active' => true,
        ]);
        $user = User::create([
            'name' => 'Warga',
            'email' => 'warga@test.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'status' => 'active',
        ]);
        $staff = User::create([
            'name' => 'Petugas',
            'email' => 'petugas@test.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'collection_point_id' => $point->id,
            'status' => 'active',
        ]);
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        // 1. User creates submission
        $this->actingAs($user)->post(route('user.submissions.store'), [
            'collection_point_id' => $point->id,
            'waste_category_id' => $category->id,
            'estimated_weight' => 3.5,
            'user_notes' => 'Sudah bersih',
        ])->assertRedirect();

        $submission = WasteSubmission::firstOrFail();
        $this->assertEquals('pending', $submission->status);
        $this->assertEquals(0, (float) $user->wallet->fresh()->eco_coins);

        // 2. Admin cannot approve before staff inspection
        $this->actingAs($admin)->post(route('admin.submissions.approve', $submission))
            ->assertSessionHasErrors('status');

        // 3. Staff receives then inspects with actual_weight = 4.2 kg
        $this->actingAs($staff)->post(route('staff.submissions.receive', $submission))->assertRedirect();
        $this->assertEquals('received', $submission->fresh()->status);

        $this->actingAs($staff)->post(route('staff.submissions.inspect', $submission), [
            'waste_category_id' => $category->id,
            'actual_weight' => 4.2,
            'staff_notes' => 'Sesuai timbangan digital',
        ])->assertRedirect();

        $this->assertEquals('inspected', $submission->fresh()->status);
        $this->assertEquals(4.2, (float) $submission->fresh()->actual_weight);
        $this->assertEquals(0, (float) $user->wallet->fresh()->eco_coins);

        // 4. Admin approves -> 4.2 * 50 = 210 coins credited via ledger & trigger T2
        $this->actingAs($admin)->post(route('admin.submissions.approve', $submission), [
            'admin_notes' => 'Disetujui',
        ])->assertRedirect();

        $submission->refresh();
        $this->assertEquals('approved', $submission->status);
        $this->assertEquals(210.0, (float) $submission->coins_earned);
        $this->assertEquals(50.0, (float) $submission->coins_rate_snapshot);
        $this->assertEquals(210.0, (float) $user->wallet->fresh()->eco_coins);

        $this->assertDatabaseHas('eco_transactions', [
            'wallet_id' => $user->wallet->id,
            'type' => 'earn',
            'coins_amount' => 210.00,
            'reference_type' => 'submission',
            'reference_id' => $submission->id,
        ]);
    }

    public function test_rejected_submission_gives_zero_coins(): void
    {
        $point = WasteCollectionPoint::create([
            'name' => 'Point X',
            'address' => 'Bogor',
            'latitude' => -6.5971,
            'longitude' => 106.8060,
            'is_active' => true,
        ]);
        $category = WasteCategory::create([
            'name' => 'Kardus',
            'coins_per_kg' => 30,
            'is_active' => true,
        ]);
        $user = User::create([
            'name' => 'Warga 2',
            'email' => 'warga2@test.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'status' => 'active',
        ]);
        $staff = User::create([
            'name' => 'Petugas 2',
            'email' => 'petugas2@test.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'collection_point_id' => $point->id,
            'status' => 'active',
        ]);

        $submission = WasteSubmission::create([
            'code' => 'SUB-REJ-01',
            'user_id' => $user->id,
            'collection_point_id' => $point->id,
            'waste_category_id' => $category->id,
            'estimated_weight' => 2.0,
            'status' => 'pending',
        ]);

        $this->actingAs($staff)->post(route('staff.submissions.reject', $submission), [
            'staff_notes' => 'Sampah basah dan tercampur organik.',
        ])->assertRedirect();

        $this->assertEquals('rejected', $submission->fresh()->status);
        $this->assertEquals(0, (float) $submission->fresh()->coins_earned);
        $this->assertEquals(0, (float) $user->wallet->fresh()->eco_coins);
        $this->assertSame(0, EcoTransaction::count());
    }
}
