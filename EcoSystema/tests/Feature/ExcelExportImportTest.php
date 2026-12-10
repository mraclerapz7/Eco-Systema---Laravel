<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use App\Models\WasteCategory;
use App\Models\WasteCollectionPoint;
use App\Models\WasteSubmission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ExcelExportImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_can_export_inspection_history_excel(): void
    {
        $point = WasteCollectionPoint::create([
            'name' => 'Bank Sampah Uji',
            'address' => 'Bogor',
            'latitude' => -6.5971,
            'longitude' => 106.8060,
            'is_active' => true,
        ]);
        $category = WasteCategory::create([
            'name' => 'Plastik',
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
        $staff = User::create([
            'name' => 'Staff Uji',
            'email' => 'staff@test.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'collection_point_id' => $point->id,
            'status' => 'active',
        ]);

        WasteSubmission::create([
            'code' => 'SUB-STAFF-001',
            'user_id' => $user->id,
            'collection_point_id' => $point->id,
            'waste_category_id' => $category->id,
            'estimated_weight' => 2.5,
            'actual_weight' => 2.4,
            'status' => 'inspected',
            'inspected_by' => $staff->id,
            'inspected_at' => now(),
        ]);

        $response = $this->actingAs($staff)->get(route('staff.history.export'));
        $response->assertOk();
        $response->assertHeader('content-disposition');

        $this->actingAs($user)->get(route('staff.history.export'))->assertForbidden();
    }

    public function test_admin_can_download_users_template_and_import_users_from_csv(): void
    {
        $admin = User::create([
            'name' => 'Admin Uji',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $this->actingAs($admin)->get(route('admin.users.template'))
            ->assertOk()
            ->assertHeader('content-disposition');

        $csv = implode("\n", [
            'nama,email,telepon,password,status',
            'Warga Satu,warga1@import.test,08123456701,rahasia123,active',
            'Warga Dua,warga2@import.test,08123456702,,suspended',
        ]);

        $file = UploadedFile::fake()->createWithContent('users.csv', $csv);

        $this->actingAs($admin)
            ->post(route('admin.users.import'), ['file' => $file])
            ->assertRedirect()
            ->assertSessionHas('success');

        $warga1 = User::where('email', 'warga1@import.test')->firstOrFail();
        $warga2 = User::where('email', 'warga2@import.test')->firstOrFail();

        $this->assertSame('user', $warga1->role);
        $this->assertSame('active', $warga1->status);
        $this->assertTrue(Hash::check('rahasia123', $warga1->password));
        $this->assertNotNull($warga1->wallet);

        $this->assertSame('user', $warga2->role);
        $this->assertSame('suspended', $warga2->status);
        $this->assertTrue(Hash::check('password', $warga2->password));
        $this->assertNotNull($warga2->wallet);

        // Duplicate email should fail validation and roll back new rows in the same file
        $dupCsv = implode("\n", [
            'nama,email,telepon,password,status',
            'Warga Baru,wargabaru@import.test,08123456703,rahasia123,active',
            'Duplikat,warga1@import.test,08123456704,rahasia123,active',
        ]);

        $dupFile = UploadedFile::fake()->createWithContent('dup-users.csv', $dupCsv);

        $this->actingAs($admin)
            ->post(route('admin.users.import'), ['file' => $dupFile])
            ->assertRedirect()
            ->assertSessionHasErrors();

        $this->assertDatabaseMissing('users', ['email' => 'wargabaru@import.test']);
    }

    public function test_admin_can_export_products_excel(): void
    {
        $seller = User::create([
            'name' => 'Penjual',
            'email' => 'penjual@test.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'status' => 'active',
        ]);
        $admin = User::create([
            'name' => 'Admin Produk',
            'email' => 'adminprod@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        Product::create([
            'seller_id' => $seller->id,
            'name' => 'Tas Daur Ulang',
            'category' => 'kerajinan',
            'description' => 'Tas ramah lingkungan',
            'price' => 45000,
            'item_condition' => 'like_new',
            'stock' => 3,
            'status' => 'active',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.products.export'));
        $response->assertOk();
        $response->assertHeader('content-disposition');

        $this->actingAs($seller)->get(route('admin.products.export'))->assertForbidden();
    }
}
