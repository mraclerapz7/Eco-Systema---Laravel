<?php

namespace Database\Seeders;

use App\Models\EcoTransaction;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use App\Models\WasteCategory;
use App\Models\WasteCollectionPoint;
use App\Models\WasteReport;
use App\Models\WasteSubmission;
use App\Models\WithdrawalRequest;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $staffs = User::where('role', 'staff')->orderBy('id')->get();
        $users = User::where('role', 'user')->orderBy('id')->get();
        $points = WasteCollectionPoint::orderBy('id')->get();
        $categories = WasteCategory::orderBy('id')->get()->keyBy('name');

        $u1 = $users[0];
        $u2 = $users[1];
        $u3 = $users[2];
        $s1 = $staffs[0];
        $s2 = $staffs[1];

        // 1. Setoran Sampah di semua status (pending, received, inspected, approved, rejected, cancelled)
        $subApproved1 = WasteSubmission::create([
            'code' => 'SUB-20261201-A9K2',
            'user_id' => $u1->id,
            'collection_point_id' => $points[0]->id,
            'waste_category_id' => $categories['Plastik']->id,
            'estimated_weight' => 10.00,
            'actual_weight' => 11.20,
            'coins_rate_snapshot' => 50.00,
            'coins_earned' => 560.00,
            'status' => 'approved',
            'user_notes' => 'Botol PET bersih dan sudah dipress.',
            'staff_notes' => 'Plastik bersih bebas cairan, berat aktual 11.2 kg.',
            'admin_notes' => 'Setoran disetujui, koin masuk otomatis.',
            'inspected_by' => $s1->id,
            'approved_by' => $admin->id,
            'received_at' => now()->subDays(5),
            'inspected_at' => now()->subDays(5)->addHours(2),
            'approved_at' => now()->subDays(4),
        ]);

        $subApproved2 = WasteSubmission::create([
            'code' => 'SUB-20261202-B4M8',
            'user_id' => $u2->id,
            'collection_point_id' => $points[1]->id,
            'waste_category_id' => $categories['Elektronik']->id,
            'estimated_weight' => 4.00,
            'actual_weight' => 4.50,
            'coins_rate_snapshot' => 150.00,
            'coins_earned' => 675.00,
            'status' => 'approved',
            'user_notes' => 'Monitor rusak dan kabel charger bekas.',
            'staff_notes' => 'Komponen elektronik utuh.',
            'admin_notes' => 'Disetujui sesuai tarif elektronik.',
            'inspected_by' => $s2->id,
            'approved_by' => $admin->id,
            'received_at' => now()->subDays(4),
            'inspected_at' => now()->subDays(4)->addHours(1),
            'approved_at' => now()->subDays(3),
        ]);

        WasteSubmission::create([
            'code' => 'SUB-20261203-C7P1',
            'user_id' => $u1->id,
            'collection_point_id' => $points[0]->id,
            'waste_category_id' => $categories['Kardus']->id,
            'estimated_weight' => 8.00,
            'actual_weight' => 8.40,
            'coins_rate_snapshot' => 35.00,
            'status' => 'inspected',
            'user_notes' => 'Kardus bekas paket sudah dilipat.',
            'staff_notes' => 'Kondisi kering, siap diverifikasi Admin.',
            'inspected_by' => $s1->id,
            'received_at' => now()->subDay(),
            'inspected_at' => now()->subHours(6),
        ]);

        WasteSubmission::create([
            'code' => 'SUB-20261204-D2R5',
            'user_id' => $u1->id,
            'collection_point_id' => $points[0]->id,
            'waste_category_id' => $categories['Logam']->id,
            'estimated_weight' => 3.50,
            'status' => 'received',
            'user_notes' => 'Kaleng minuman aluminium.',
            'received_at' => now()->subHours(3),
        ]);

        WasteSubmission::create([
            'code' => 'SUB-20261205-E8T3',
            'user_id' => $u3->id,
            'collection_point_id' => $points[2]->id,
            'waste_category_id' => $categories['Kertas']->id,
            'estimated_weight' => 6.00,
            'status' => 'pending',
            'user_notes' => 'Kertas HVS dan majalah lama.',
        ]);

        WasteSubmission::create([
            'code' => 'SUB-20261129-F1W9',
            'user_id' => $u2->id,
            'collection_point_id' => $points[0]->id,
            'waste_category_id' => $categories['Kaca']->id,
            'estimated_weight' => 5.00,
            'actual_weight' => 4.80,
            'status' => 'rejected',
            'user_notes' => 'Botol kaca campuran.',
            'staff_notes' => 'Tercampur pecahan keramik.',
            'admin_notes' => 'Ditolak karena tercampur limbah non-daur ulang.',
            'inspected_by' => $s1->id,
            'approved_by' => $admin->id,
            'received_at' => now()->subDays(7),
            'inspected_at' => now()->subDays(7)->addHours(2),
        ]);

        WasteSubmission::create([
            'code' => 'SUB-20261128-G6X4',
            'user_id' => $u3->id,
            'collection_point_id' => $points[1]->id,
            'waste_category_id' => $categories['Lainnya']->id,
            'estimated_weight' => 2.00,
            'status' => 'cancelled',
            'user_notes' => 'Dibatalkan karena berhalangan hadir.',
        ]);

        // 2. Ledger Demo (trigger T2 memperbarui eco_wallets otomatis)
        $w1 = $u1->wallet()->firstOrFail();
        $w2 = $u2->wallet()->firstOrFail();

        EcoTransaction::create([
            'wallet_id' => $w1->id,
            'type' => 'earn',
            'coins_amount' => 560.00,
            'balance_amount' => 0,
            'reference_type' => 'submission',
            'reference_id' => $subApproved1->id,
            'description' => 'Reward setoran #' . $subApproved1->code,
            'created_at' => now()->subDays(4),
        ]);

        EcoTransaction::create([
            'wallet_id' => $w1->id,
            'type' => 'earn',
            'coins_amount' => 1500.00,
            'balance_amount' => 0,
            'description' => 'Bonus partisipasi program sirkular Bogor',
            'created_at' => now()->subDays(3),
        ]);

        EcoTransaction::create([
            'wallet_id' => $w1->id,
            'type' => 'convert',
            'coins_amount' => -1000.00,
            'balance_amount' => 100000.00,
            'description' => 'Konversi 1.000 Eco Coins ke Saldo IDR',
            'created_at' => now()->subDays(2),
        ]);

        EcoTransaction::create([
            'wallet_id' => $w2->id,
            'type' => 'earn',
            'coins_amount' => 675.00,
            'balance_amount' => 0,
            'reference_type' => 'submission',
            'reference_id' => $subApproved2->id,
            'description' => 'Reward setoran #' . $subApproved2->code,
            'created_at' => now()->subDays(3),
        ]);

        EcoTransaction::create([
            'wallet_id' => $w2->id,
            'type' => 'convert',
            'coins_amount' => -400.00,
            'balance_amount' => 40000.00,
            'description' => 'Konversi 400 Eco Coins ke Saldo IDR',
            'created_at' => now()->subDays(2),
        ]);

        // 3. Withdrawal Requests
        $wd1 = WithdrawalRequest::create([
            'user_id' => $u1->id,
            'amount' => 30000.00,
            'method' => 'BCA Transfer',
            'account_name' => 'Rafka Pratama',
            'account_number' => '8290192831',
            'status' => 'pending',
        ]);

        EcoTransaction::create([
            'wallet_id' => $w1->id,
            'type' => 'withdraw',
            'coins_amount' => 0,
            'balance_amount' => -30000.00,
            'reference_type' => 'withdrawal',
            'reference_id' => $wd1->id,
            'description' => 'Pengajuan penarikan saldo #' . $wd1->id,
            'created_at' => now()->subDay(),
        ]);

        // 4. 3 Waste Reports (wilayah Bogor)
        WasteReport::create([
            'user_id' => $u1->id,
            'waste_category_id' => $categories['Plastik']->id,
            'title' => 'Tumpukan Sampah Plastik Pinggir Sungai Ciliwung',
            'description' => 'Banyak botol dan kemasan plastik menumpuk di area sempadan sungai dekat Jembatan Sempur.',
            'address' => 'Jl. Jalak Harupat, Sempur, Kota Bogor',
            'latitude' => -6.5902000,
            'longitude' => 106.8014000,
            'status' => 'assigned',
            'verified_by' => $admin->id,
            'assigned_staff_id' => $s1->id,
            'admin_notes' => 'Tim Baranangsiang mohon segera tinjau lokasi.',
        ]);

        WasteReport::create([
            'user_id' => $u2->id,
            'waste_category_id' => $categories['Kardus']->id,
            'title' => 'Tumpukan Kardus Bekas Belakang Pasar Anyar',
            'description' => 'Sisa kardus kemasan pedagang belum terangkut sejak kemarin sore.',
            'address' => 'Jl. Dewi Sartika, Pasar Anyar, Kota Bogor',
            'latitude' => -6.5948000,
            'longitude' => 106.7918000,
            'status' => 'verified',
            'verified_by' => $admin->id,
        ]);

        WasteReport::create([
            'user_id' => $u3->id,
            'waste_category_id' => $categories['Elektronik']->id,
            'title' => 'Limbah Kabel & Lampu Bekas di Tanah Sareal',
            'description' => 'Ditemukan pembuangan lampu neon dan kabel bekas di lahan kosong.',
            'address' => 'Jl. Sholeh Iskandar, Tanah Sareal, Kota Bogor',
            'latitude' => -6.5612000,
            'longitude' => 106.7876000,
            'status' => 'pending',
        ]);

        // 5. 8 Produk Marketplace dengan foto placeholder
        $productsData = [
            ['seller_id' => $u2->id, 'name' => 'Keyboard Mekanikal Rekondisi', 'category' => 'elektronik', 'price' => 275000, 'item_condition' => 'like_new', 'stock' => 3, 'status' => 'active', 'img' => 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?auto=format&fit=crop&w=600&q=80', 'desc' => 'Keyboard mekanikal bekas pakai terawat, tombol lengkap dan berfungsi normal.'],
            ['seller_id' => $u1->id, 'name' => 'Jaket Denim Upcycled Patchwork', 'category' => 'fashion', 'price' => 145000, 'item_condition' => 'like_new', 'stock' => 4, 'status' => 'active', 'img' => 'https://images.unsplash.com/photo-1551537482-f2075a1d41f2?auto=format&fit=crop&w=600&q=80', 'desc' => 'Jaket denim preloved dengan jahitan perca estetik dan bersih siap pakai.'],
            ['seller_id' => $u2->id, 'name' => 'Meja Kopi Kayu Palet Daur Ulang', 'category' => 'furniture', 'price' => 320000, 'item_condition' => 'good', 'stock' => 2, 'status' => 'active', 'img' => 'https://images.unsplash.com/photo-1532372320572-cda25653a26d?auto=format&fit=crop&w=600&q=80', 'desc' => 'Meja ruang tamu kokoh berbahan kayu palet bekas yang diamplas halus dan dipernis.'],
            ['seller_id' => $u3->id, 'name' => 'Paket 5 Buku Ekonomi Sirkular & Desain', 'category' => 'buku', 'price' => 85000, 'item_condition' => 'good', 'stock' => 5, 'status' => 'active', 'img' => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=600&q=80', 'desc' => 'Koleksi buku bacaan preloved kondisi halaman mulus tanpa coretan.'],
            ['seller_id' => $u1->id, 'name' => 'Rak Penyimpanan Bambu Minimalis', 'category' => 'rumah_tangga', 'price' => 95000, 'item_condition' => 'like_new', 'stock' => 6, 'status' => 'active', 'img' => 'https://images.unsplash.com/photo-1595428774223-ef52624120d2?auto=format&fit=crop&w=600&q=80', 'desc' => 'Rak serbaguna untuk dapur atau ruang belajar, ringan dan ramah lingkungan.'],
            ['seller_id' => $u2->id, 'name' => 'Lampu Hias Botol Kaca Estetik', 'category' => 'kerajinan', 'price' => 65000, 'item_condition' => 'like_new', 'stock' => 8, 'status' => 'active', 'img' => 'https://images.unsplash.com/photo-1513506003901-1e6a229e2d15?auto=format&fit=crop&w=600&q=80', 'desc' => 'Kerajinan tangan lampu meja dari botol kaca upcycled dengan lampu LED hangat.'],
            ['seller_id' => $u3->id, 'name' => 'Tas Belanja Kanvas Perca', 'category' => 'kerajinan', 'price' => 45000, 'item_condition' => 'good', 'stock' => 10, 'status' => 'pending', 'img' => 'https://images.unsplash.com/photo-1597484661643-2f5fef640dd1?auto=format&fit=crop&w=600&q=80', 'desc' => 'Tas kanvas tebal dari kain sisa konveksi Bogor, menunggu kurasi Admin.'],
            ['seller_id' => $u1->id, 'name' => 'Blender Portable Bekas Pakai', 'category' => 'elektronik', 'price' => 75000, 'item_condition' => 'fair', 'stock' => 1, 'status' => 'pending', 'img' => 'https://images.unsplash.com/photo-1570222094114-d054a817e56b?auto=format&fit=crop&w=600&q=80', 'desc' => 'Masih berfungsi baik, baterai tahan 5x pemakaian, kabel USB tersedia.'],
        ];

        $createdProducts = [];
        foreach ($productsData as $p) {
            $product = Product::create([
                'seller_id' => $p['seller_id'],
                'name' => $p['name'],
                'category' => $p['category'],
                'description' => $p['desc'],
                'price' => $p['price'],
                'item_condition' => $p['item_condition'],
                'stock' => $p['stock'],
                'status' => $p['status'],
                'verified_by' => $p['status'] === 'active' ? $admin->id : null,
            ]);

            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $p['img'],
                'is_primary' => true,
                'sort_order' => 0,
            ]);

            $createdProducts[] = $product;
        }

        // 6. Demo Order (trigger T5 mengurangi stok otomatis)
        $order1 = Order::create([
            'order_code' => 'ORD-20261203-X8M2',
            'buyer_id' => $u1->id,
            'product_id' => $createdProducts[5]->id, // Lampu Hias 65000 (seller u2)
            'quantity' => 1,
            'total_price' => 65000.00,
            'payment_method' => 'wallet',
            'status' => 'completed',
            'shipping_address' => 'Jl. Pajajaran Indah V No. 9, Bogor Timur',
            'tracking_note' => 'Diterima langsung di titik Baranangsiang.',
        ]);

        EcoTransaction::create([
            'wallet_id' => $w1->id,
            'type' => 'purchase',
            'coins_amount' => 0,
            'balance_amount' => -65000.00,
            'reference_type' => 'order',
            'reference_id' => $order1->id,
            'description' => 'Pembelian ' . $createdProducts[5]->name,
            'created_at' => now()->subDays(2),
        ]);

        EcoTransaction::create([
            'wallet_id' => $w2->id,
            'type' => 'sale_income',
            'coins_amount' => 0,
            'balance_amount' => 65000.00,
            'reference_type' => 'order',
            'reference_id' => $order1->id,
            'description' => 'Penjualan ' . $createdProducts[5]->name,
            'created_at' => now()->subDays(2),
        ]);

        Order::create([
            'order_code' => 'ORD-20261204-Y3K9',
            'buyer_id' => $u3->id,
            'product_id' => $createdProducts[1]->id,
            'quantity' => 1,
            'total_price' => 145000.00,
            'payment_method' => 'transfer',
            'status' => 'pending',
            'shipping_address' => 'Jl. Raya Tajur No. 22, Kota Bogor',
        ]);
    }
}
