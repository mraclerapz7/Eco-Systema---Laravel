<?php

use App\Http\Controllers\Admin\CollectionPointController as AdminCollectionPointController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\StaffActivityController as AdminStaffActivityController;
use App\Http\Controllers\Admin\StaffController as AdminStaffController;
use App\Http\Controllers\Admin\SubmissionVerificationController as AdminSubmissionController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\WasteCategoryController as AdminWasteCategoryController;
use App\Http\Controllers\Admin\WasteReportController as AdminWasteReportController;
use App\Http\Controllers\Admin\WithdrawalController as AdminWithdrawalController;
use App\Http\Controllers\Guest\CategoryController as GuestCategoryController;
use App\Http\Controllers\Guest\HomeController as GuestHomeController;
use App\Http\Controllers\Guest\MarketplaceController as GuestMarketplaceController;
use App\Http\Controllers\Guest\WasteMapController as GuestWasteMapController;
use App\Http\Controllers\Staff\DashboardController as StaffDashboardController;
use App\Http\Controllers\Staff\InspectionHistoryController as StaffHistoryController;
use App\Http\Controllers\Staff\ProfileController as StaffProfileController;
use App\Http\Controllers\Staff\SubmissionController as StaffSubmissionController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\OrderController as UserOrderController;
use App\Http\Controllers\User\ProductController as UserProductController;
use App\Http\Controllers\User\ProfileController as UserProfileController;
use App\Http\Controllers\User\SubmissionController as UserSubmissionController;
use App\Http\Controllers\User\WalletController as UserWalletController;
use App\Http\Controllers\User\WasteReportController as UserWasteReportController;
use App\Http\Controllers\User\WithdrawalController as UserWithdrawalController;
use Illuminate\Support\Facades\Route;

// Guest (Publik - dapat diakses tanpa login)
Route::get('/', [GuestHomeController::class, 'index'])->name('home');
Route::get('/waste-map', [GuestWasteMapController::class, 'index'])->name('guest.map');
Route::get('/categories', [GuestCategoryController::class, 'index'])->name('guest.categories');
Route::get('/marketplace', [GuestMarketplaceController::class, 'index'])->name('guest.marketplace.index');
Route::get('/marketplace/{product}', [GuestMarketplaceController::class, 'show'])->name('guest.marketplace.show');

// Memuat seluruh route autentikasi (login, logout, register)
require __DIR__ . '/auth.php';

// User Portal (Navbar atas, prefix /user, khusus akun ber-role user)
Route::prefix('user')->name('user.')->middleware(['auth', 'role:user'])->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

    // Setor sampah (rute statis /create & /export ditaruh sebelum parameter {submission})
    Route::get('/submissions/create', [UserSubmissionController::class, 'create'])->name('submissions.create');
    Route::get('/submissions/export', [UserSubmissionController::class, 'export'])->name('submissions.export');
    Route::get('/submissions', [UserSubmissionController::class, 'index'])->name('submissions.index');
    Route::post('/submissions', [UserSubmissionController::class, 'store'])->name('submissions.store');
    Route::get('/submissions/{submission}', [UserSubmissionController::class, 'show'])->name('submissions.show');
    Route::post('/submissions/{submission}/cancel', [UserSubmissionController::class, 'cancel'])->name('submissions.cancel');
    Route::get('/submissions/{submission}/receipt', [UserSubmissionController::class, 'receipt'])->name('submissions.receipt');

    // Eco Map & laporan penumpukan sampah
    Route::get('/eco-map', [UserWasteReportController::class, 'map'])->name('map');
    Route::get('/reports/create', [UserWasteReportController::class, 'create'])->name('reports.create');
    Route::get('/reports', [UserWasteReportController::class, 'index'])->name('reports.index');
    Route::post('/reports', [UserWasteReportController::class, 'store'])->name('reports.store');

    // Eco Wallet & konversi Eco Coins ke saldo IDR
    Route::get('/wallet', [UserWalletController::class, 'index'])->name('wallet');
    Route::post('/wallet/convert', [UserWalletController::class, 'convert'])->name('wallet.convert');
    Route::get('/wallet/export', [UserWalletController::class, 'export'])->name('wallet.export');

    // Pengajuan penarikan saldo (withdraw)
    Route::get('/withdrawals', [UserWithdrawalController::class, 'index'])->name('withdrawals.index');
    Route::get('/withdrawals/create', [UserWithdrawalController::class, 'create'])->name('withdrawals.create');
    Route::post('/withdrawals', [UserWithdrawalController::class, 'store'])->name('withdrawals.store');

    // Katalog marketplace internal untuk user
    Route::get('/marketplace', [UserProductController::class, 'marketplace'])->name('marketplace.index');
    Route::get('/marketplace/{product}', [UserProductController::class, 'show'])->name('marketplace.show');

    // Checkout & riwayat pembelian produk
    Route::get('/orders/create/{product}', [UserOrderController::class, 'create'])->name('orders.create');
    Route::post('/orders/{product}', [UserOrderController::class, 'store'])->name('orders.store');
    Route::get('/orders', [UserOrderController::class, 'index'])->name('orders.index');

    // Manajemen produk jualan milik user
    Route::get('/products', [UserProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [UserProductController::class, 'create'])->name('products.create');
    Route::post('/products', [UserProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [UserProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [UserProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [UserProductController::class, 'destroy'])->name('products.destroy');

    // Profil pengguna
    Route::get('/profile', [UserProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [UserProfileController::class, 'update'])->name('profile.update');
});

// Staff Portal (Navbar atas 4 menu, prefix /staff, khusus akun ber-role staff)
Route::prefix('staff')->name('staff.')->middleware(['auth', 'role:staff'])->group(function () {
    Route::get('/dashboard', [StaffDashboardController::class, 'index'])->name('dashboard');
    // Penerimaan & inspeksi setoran sampah di titik pengumpulan staff
    Route::get('/submissions', [StaffSubmissionController::class, 'index'])->name('submissions.index');
    Route::get('/submissions/{submission}', [StaffSubmissionController::class, 'show'])->name('submissions.show');
    Route::post('/submissions/{submission}/receive', [StaffSubmissionController::class, 'receive'])->name('submissions.receive');
    Route::post('/submissions/{submission}/inspect', [StaffSubmissionController::class, 'inspect'])->name('submissions.inspect');
    Route::post('/submissions/{submission}/reject', [StaffSubmissionController::class, 'reject'])->name('submissions.reject');
    Route::get('/history', [StaffHistoryController::class, 'index'])->name('history');
    Route::get('/history/export', [StaffHistoryController::class, 'export'])->name('history.export');
    Route::get('/profile', [StaffProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [StaffProfileController::class, 'update'])->name('profile.update');
});

// Admin Portal (Sidebar hijau tua, prefix /admin, khusus akun ber-role admin)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Verifikasi final setoran & export laporan Excel/PDF
    Route::get('/submissions/export', [AdminSubmissionController::class, 'export'])->name('submissions.export');
    Route::get('/submissions/pdf', [AdminSubmissionController::class, 'pdf'])->name('submissions.pdf');
    Route::get('/submissions', [AdminSubmissionController::class, 'index'])->name('submissions.index');
    Route::get('/submissions/{submission}', [AdminSubmissionController::class, 'show'])->name('submissions.show');
    Route::post('/submissions/{submission}/approve', [AdminSubmissionController::class, 'approve'])->name('submissions.approve');
    Route::post('/submissions/{submission}/reject', [AdminSubmissionController::class, 'reject'])->name('submissions.reject');

    // Tinjau laporan penumpukan sampah & penugasan staff
    Route::get('/reports', [AdminWasteReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/{report}', [AdminWasteReportController::class, 'show'])->name('reports.show');
    Route::put('/reports/{report}', [AdminWasteReportController::class, 'update'])->name('reports.update');

    // Pemantauan aktivitas inspeksi staff
    Route::get('/staff-activity', [AdminStaffActivityController::class, 'index'])->name('staff-activity');

    // Manajemen akun pengguna, import & export Excel
    Route::get('/users/export', [AdminUserController::class, 'export'])->name('users.export');
    Route::get('/users/template', [AdminUserController::class, 'template'])->name('users.template');
    Route::post('/users/import', [AdminUserController::class, 'import'])->name('users.import');
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');
    Route::post('/users/{user}/toggle', [AdminUserController::class, 'toggle'])->name('users.toggle');

    // Manajemen akun staff
    Route::get('/staff', [AdminStaffController::class, 'index'])->name('staff.index');
    Route::post('/staff', [AdminStaffController::class, 'store'])->name('staff.store');
    Route::put('/staff/{staff}', [AdminStaffController::class, 'update'])->name('staff.update');

    // Master kategori sampah
    Route::get('/categories', [AdminWasteCategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [AdminWasteCategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [AdminWasteCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [AdminWasteCategoryController::class, 'destroy'])->name('categories.destroy');

    // Master titik pengumpulan sampah
    Route::get('/collection-points', [AdminCollectionPointController::class, 'index'])->name('collection-points.index');
    Route::post('/collection-points', [AdminCollectionPointController::class, 'store'])->name('collection-points.store');
    Route::put('/collection-points/{collectionPoint}', [AdminCollectionPointController::class, 'update'])->name('collection-points.update');
    Route::delete('/collection-points/{collectionPoint}', [AdminCollectionPointController::class, 'destroy'])->name('collection-points.destroy');

    // Proses pengajuan withdraw user & export Excel/PDF
    Route::get('/withdrawals/export', [AdminWithdrawalController::class, 'export'])->name('withdrawals.export');
    Route::get('/withdrawals/pdf', [AdminWithdrawalController::class, 'pdf'])->name('withdrawals.pdf');
    Route::get('/withdrawals', [AdminWithdrawalController::class, 'index'])->name('withdrawals.index');
    Route::post('/withdrawals/{withdrawal}/process', [AdminWithdrawalController::class, 'process'])->name('withdrawals.process');

    // Moderasi produk jualan marketplace & export Excel
    Route::get('/products/export', [AdminProductController::class, 'export'])->name('products.export');
    Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
    Route::post('/products/{product}/moderate', [AdminProductController::class, 'moderate'])->name('products.moderate');

    // Monitoring pesanan marketplace & export Excel/PDF
    Route::get('/orders/export', [AdminOrderController::class, 'export'])->name('orders.export');
    Route::get('/orders/pdf', [AdminOrderController::class, 'pdf'])->name('orders.pdf');
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::post('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');

    // Pengaturan sistem (kurs koin, minimal withdraw) & profil admin
    Route::get('/settings', [AdminSettingController::class, 'edit'])->name('settings');
    Route::put('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
    Route::put('/settings/profile', [AdminSettingController::class, 'updateProfile'])->name('settings.profile');
});
