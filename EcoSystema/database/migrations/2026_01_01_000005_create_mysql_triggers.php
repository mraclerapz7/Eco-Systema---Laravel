<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            $this->down();

            // T1. Ledger tidak boleh diubah atau dihapus
            DB::unprepared("
                CREATE TRIGGER trg_eco_transactions_no_update
                BEFORE UPDATE ON eco_transactions
                FOR EACH ROW
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Ledger tidak boleh diubah';
            ");

            DB::unprepared("
                CREATE TRIGGER trg_eco_transactions_no_delete
                BEFORE DELETE ON eco_transactions
                FOR EACH ROW
                SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Ledger tidak boleh dihapus';
            ");

            // T2. DUA TABEL: setiap baris ledger baru memperbarui eco_wallets
            DB::unprepared("
                CREATE TRIGGER trg_eco_transactions_after_insert
                AFTER INSERT ON eco_transactions
                FOR EACH ROW
                UPDATE eco_wallets
                SET eco_coins = eco_coins + NEW.coins_amount,
                    balance = balance + NEW.balance_amount,
                    updated_at = NOW()
                WHERE id = NEW.wallet_id;
            ");

            // T3. Koin dan saldo tidak boleh negatif
            DB::unprepared("
                CREATE TRIGGER trg_eco_wallets_no_negative
                BEFORE UPDATE ON eco_wallets
                FOR EACH ROW
                BEGIN
                    IF NEW.eco_coins < 0 OR NEW.balance < 0 THEN
                        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Koin atau saldo tidak boleh negatif';
                    END IF;
                END;
            ");

            // T4. DUA TABEL: order ditolak jika stok produk tidak cukup
            DB::unprepared("
                CREATE TRIGGER trg_orders_before_insert
                BEFORE INSERT ON orders
                FOR EACH ROW
                BEGIN
                    IF (SELECT stock FROM products WHERE id = NEW.product_id) < NEW.quantity THEN
                        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Stok tidak mencukupi';
                    END IF;
                END;
            ");

            // T5. DUA TABEL: order baru mengurangi stok produk
            DB::unprepared("
                CREATE TRIGGER trg_orders_after_insert
                AFTER INSERT ON orders
                FOR EACH ROW
                UPDATE products SET stock = stock - NEW.quantity WHERE id = NEW.product_id;
            ");

            // T6. DUA TABEL: order dibatalkan mengembalikan stok produk
            DB::unprepared("
                CREATE TRIGGER trg_orders_after_update
                AFTER UPDATE ON orders
                FOR EACH ROW
                BEGIN
                    IF OLD.status <> 'cancelled' AND NEW.status = 'cancelled' THEN
                        UPDATE products SET stock = stock + NEW.quantity WHERE id = NEW.product_id;
                    END IF;
                END;
            ");

            // T7. Status produk mengikuti stok
            DB::unprepared("
                CREATE TRIGGER trg_products_status_by_stock
                BEFORE UPDATE ON products
                FOR EACH ROW
                BEGIN
                    IF NEW.stock <= 0 AND NEW.status = 'active' THEN
                        SET NEW.status = 'sold_out';
                    ELSEIF NEW.stock > 0 AND NEW.status = 'sold_out' THEN
                        SET NEW.status = 'active';
                    END IF;
                END;
            ");
        } elseif (DB::getDriverName() === 'sqlite') {
            // Versi SQLite (untuk pengujian/PHPUnit) yang mencerminkan aturan trigger T1-T7 di atas
            $this->down();

            DB::unprepared("
                CREATE TRIGGER trg_eco_transactions_no_update
                BEFORE UPDATE ON eco_transactions
                BEGIN
                    SELECT RAISE(ABORT, 'Ledger tidak boleh diubah');
                END;
            ");

            DB::unprepared("
                CREATE TRIGGER trg_eco_transactions_no_delete
                BEFORE DELETE ON eco_transactions
                BEGIN
                    SELECT RAISE(ABORT, 'Ledger tidak boleh dihapus');
                END;
            ");

            DB::unprepared("
                CREATE TRIGGER trg_eco_transactions_after_insert
                AFTER INSERT ON eco_transactions
                BEGIN
                    UPDATE eco_wallets
                    SET eco_coins = eco_coins + NEW.coins_amount,
                        balance = balance + NEW.balance_amount,
                        updated_at = CURRENT_TIMESTAMP
                    WHERE id = NEW.wallet_id;
                END;
            ");

            DB::unprepared("
                CREATE TRIGGER trg_eco_wallets_no_negative
                BEFORE UPDATE ON eco_wallets
                WHEN NEW.eco_coins < 0 OR NEW.balance < 0
                BEGIN
                    SELECT RAISE(ABORT, 'Koin atau saldo tidak boleh negatif');
                END;
            ");

            DB::unprepared("
                CREATE TRIGGER trg_orders_before_insert
                BEFORE INSERT ON orders
                WHEN (SELECT stock FROM products WHERE id = NEW.product_id) < NEW.quantity
                BEGIN
                    SELECT RAISE(ABORT, 'Stok tidak mencukupi');
                END;
            ");

            DB::unprepared("
                CREATE TRIGGER trg_orders_after_insert
                AFTER INSERT ON orders
                BEGIN
                    UPDATE products SET stock = stock - NEW.quantity WHERE id = NEW.product_id;
                END;
            ");

            DB::unprepared("
                CREATE TRIGGER trg_orders_after_update
                AFTER UPDATE ON orders
                WHEN OLD.status <> 'cancelled' AND NEW.status = 'cancelled'
                BEGIN
                    UPDATE products SET stock = stock + NEW.quantity WHERE id = NEW.product_id;
                END;
            ");

            DB::unprepared("
                CREATE TRIGGER trg_products_status_by_stock_sold_out
                AFTER UPDATE ON products
                WHEN NEW.stock <= 0 AND NEW.status = 'active'
                BEGIN
                    UPDATE products SET status = 'sold_out' WHERE id = NEW.id;
                END;
            ");

            DB::unprepared("
                CREATE TRIGGER trg_products_status_by_stock_active
                AFTER UPDATE ON products
                WHEN NEW.stock > 0 AND NEW.status = 'sold_out'
                BEGIN
                    UPDATE products SET status = 'active' WHERE id = NEW.id;
                END;
            ");
        }
    }

    public function down(): void
    {
        $triggers = [
            'trg_eco_transactions_no_update',
            'trg_eco_transactions_no_delete',
            'trg_eco_transactions_after_insert',
            'trg_eco_wallets_no_negative',
            'trg_orders_before_insert',
            'trg_orders_after_insert',
            'trg_orders_after_update',
            'trg_products_status_by_stock',
            'trg_products_status_by_stock_sold_out',
            'trg_products_status_by_stock_active',
        ];

        foreach ($triggers as $trigger) {
            DB::unprepared("DROP TRIGGER IF EXISTS {$trigger};");
        }
    }
};
