<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WasteCategory;
use App\Models\WasteCollectionPoint;
use App\Models\WasteSubmission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_from_protected_portals(): void
    {
        $this->get(route('user.dashboard'))->assertRedirect(route('login'));
        $this->get(route('staff.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_roles_cannot_access_other_portals(): void
    {
        $point = WasteCollectionPoint::create([
            'name' => 'Point A',
            'address' => 'Bogor',
            'latitude' => -6.5971,
            'longitude' => 106.8060,
            'is_active' => true,
        ]);

        $user = User::create([
            'name' => 'User Test',
            'email' => 'u@test.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'status' => 'active',
        ]);

        $staff = User::create([
            'name' => 'Staff Test',
            'email' => 's@test.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'collection_point_id' => $point->id,
            'status' => 'active',
        ]);

        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'a@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $this->actingAs($user)->get(route('user.dashboard'))->assertOk();
        $this->actingAs($user)->get(route('staff.dashboard'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();

        $this->actingAs($staff)->get(route('staff.dashboard'))->assertOk();
        $this->actingAs($staff)->get(route('user.dashboard'))->assertForbidden();
        $this->actingAs($staff)->get(route('admin.dashboard'))->assertForbidden();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('user.dashboard'))->assertForbidden();
        $this->actingAs($admin)->get(route('staff.dashboard'))->assertForbidden();
    }

    public function test_staff_cannot_access_submission_from_different_collection_point(): void
    {
        $point1 = WasteCollectionPoint::create([
            'name' => 'Point 1',
            'address' => 'Bogor 1',
            'latitude' => -6.5971,
            'longitude' => 106.8060,
            'is_active' => true,
        ]);
        $point2 = WasteCollectionPoint::create([
            'name' => 'Point 2',
            'address' => 'Bogor 2',
            'latitude' => -6.5800,
            'longitude' => 106.8100,
            'is_active' => true,
        ]);
        $category = WasteCategory::create([
            'name' => 'Plastik PET',
            'coins_per_kg' => 50,
            'is_active' => true,
        ]);
        $user = User::create([
            'name' => 'Penyetor',
            'email' => 'penyetor@test.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'status' => 'active',
        ]);
        $staffPoint1 = User::create([
            'name' => 'Staff P1',
            'email' => 'staff1@test.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'collection_point_id' => $point1->id,
            'status' => 'active',
        ]);

        $submissionPoint2 = WasteSubmission::create([
            'code' => 'SUB-TEST-0001',
            'user_id' => $user->id,
            'collection_point_id' => $point2->id,
            'waste_category_id' => $category->id,
            'estimated_weight' => 5.0,
            'status' => 'pending',
        ]);

        $this->actingAs($staffPoint1)
            ->get(route('staff.submissions.show', $submissionPoint2))
            ->assertForbidden();

        $this->actingAs($staffPoint1)
            ->post(route('staff.submissions.receive', $submissionPoint2))
            ->assertForbidden();
    }

    public function test_suspended_user_is_blocked_from_logging_in(): void
    {
        User::create([
            'name' => 'Suspended User',
            'email' => 'suspended@test.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'status' => 'suspended',
        ]);

        $response = $this->post(route('login.post'), [
            'email' => 'suspended@test.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_main_pages_across_all_roles_render_cleanly(): void
    {
        $point = WasteCollectionPoint::create([
            'name' => 'Point Smoke',
            'address' => 'Bogor',
            'latitude' => -6.5971,
            'longitude' => 106.8060,
            'is_active' => true,
        ]);
        WasteCategory::create(['name' => 'Plastik', 'coins_per_kg' => 50, 'is_active' => true]);

        $user = User::create([
            'name' => 'User Smoke',
            'email' => 'usersmoke@test.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'status' => 'active',
        ]);
        $staff = User::create([
            'name' => 'Staff Smoke',
            'email' => 'staffsmoke@test.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'collection_point_id' => $point->id,
            'status' => 'active',
        ]);
        $admin = User::create([
            'name' => 'Admin Smoke',
            'email' => 'adminsmoke@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        // Guest routes
        $this->get(route('home'))->assertOk()->assertSee('Login')->assertSee('Register');
        $this->get(route('guest.map'))->assertOk();
        $this->get(route('guest.categories'))->assertOk();
        $this->get(route('guest.marketplace.index'))->assertOk();
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();

        // User routes
        $this->actingAs($user)->get(route('user.dashboard'))->assertOk();
        $this->actingAs($user)->get(route('user.submissions.create'))->assertOk();
        $this->actingAs($user)->get(route('user.submissions.index'))->assertOk();
        $this->actingAs($user)->get(route('user.map'))->assertOk();
        $this->actingAs($user)->get(route('user.reports.create'))->assertOk();
        $this->actingAs($user)->get(route('user.reports.index'))->assertOk();
        $this->actingAs($user)->get(route('user.wallet'))->assertOk();
        $this->actingAs($user)->get(route('user.withdrawals.index'))->assertOk();
        $this->actingAs($user)->get(route('user.withdrawals.create'))->assertOk();
        $this->actingAs($user)->get(route('user.marketplace.index'))->assertOk();
        $this->actingAs($user)->get(route('user.orders.index'))->assertOk();
        $this->actingAs($user)->get(route('user.products.index'))->assertOk();
        $this->actingAs($user)->get(route('user.products.create'))->assertOk();
        $this->actingAs($user)->get(route('user.profile'))->assertOk();

        // Staff routes
        $this->actingAs($staff)->get(route('staff.dashboard'))->assertOk();
        $this->actingAs($staff)->get(route('staff.submissions.index'))->assertOk();
        $this->actingAs($staff)->get(route('staff.history'))->assertOk();
        $this->actingAs($staff)->get(route('staff.profile'))->assertOk();

        // Admin routes
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.submissions.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.reports.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.staff-activity'))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.staff.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.categories.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.collection-points.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.withdrawals.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.products.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.orders.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.settings'))->assertOk();
    }
}
