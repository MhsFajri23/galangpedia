<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Skema fitur Jasa Joki (halaman /joki, pembayaran Midtrans, admin pesanan).
 *
 * Aman dijalankan di database yang sudah punya sebagian tabelnya: tabel yang sudah ada dilewati.
 * Satu pengecualian: joki_orders versi lama (punya kolom contact_email) yang MASIH KOSONG
 * akan dibuat ulang mengikuti skema baru. Jika berisi data, migrasi berhenti agar data tidak hilang.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('joki_orders') && Schema::hasColumn('joki_orders', 'contact_email')) {
            if (DB::table('joki_orders')->exists()) {
                throw new RuntimeException('joki_orders skema lama sudah berisi data. Migrasikan manual dulu.');
            }
            Schema::dropIfExists('joki_order_logs');
            Schema::dropIfExists('joki_orders');
        }

        if (! Schema::hasTable('joki_packages')) {
            Schema::create('joki_packages', function (Blueprint $t) {
                $t->id();
                $t->string('name', 120);
                $t->string('rank_group', 30)->index();
                $t->unsignedSmallInteger('stars');
                $t->unsignedSmallInteger('bonus_stars')->default(0);
                $t->unsignedInteger('price');
                $t->unsignedInteger('original_price');
                $t->boolean('is_active')->default(true);
                $t->unsignedSmallInteger('sort_order')->default(0);
                $t->timestamps();
            });
        }

        if (! Schema::hasTable('joki_orders')) {
            Schema::create('joki_orders', function (Blueprint $t) {
                $t->id();
                $t->string('order_code', 24)->unique();
                $t->foreignId('user_id')->constrained('users')->restrictOnDelete();
                $t->foreignId('joki_package_id')->constrained('joki_packages')->restrictOnDelete();
                $t->string('package_name', 120);          // snapshot nama paket saat dibeli
                $t->unsignedInteger('amount');            // snapshot harga (Rp)
                $t->string('login_via', 20);
                $t->string('game_identity', 60);          // User ID & Nick Name
                $t->json('hero_requests');
                $t->text('note')->nullable();
                $t->string('whatsapp', 20);
                $t->string('status', 20)->default('pending')->index();
                $t->unsignedTinyInteger('progress')->default(0);
                $t->timestamp('completed_at')->nullable();
                $t->timestamps();
            });
        }

        // Kredensial akun game: terenkripsi (cast 'encrypted'), dihapus saat pesanan selesai/batal/kedaluwarsa
        if (! Schema::hasTable('joki_order_accounts')) {
            Schema::create('joki_order_accounts', function (Blueprint $t) {
                $t->id();
                $t->foreignId('joki_order_id')->unique()->constrained('joki_orders')->cascadeOnDelete();
                $t->text('account_login');
                $t->text('account_password');
                $t->timestamps();
            });
        }

        // Satu pesanan bisa punya beberapa percobaan bayar (order_id Midtrans = kode-pesanan-N)
        if (! Schema::hasTable('joki_payments')) {
            Schema::create('joki_payments', function (Blueprint $t) {
                $t->id();
                $t->foreignId('joki_order_id')->constrained('joki_orders')->cascadeOnDelete();
                $t->string('midtrans_order_id', 60)->unique();
                $t->string('snap_token', 100)->nullable();
                $t->unsignedInteger('gross_amount');
                $t->string('payment_type', 40)->nullable();
                $t->string('transaction_id', 80)->nullable();
                $t->string('transaction_status', 20)->default('pending')->index();
                $t->string('fraud_status', 20)->nullable();
                $t->timestamp('paid_at')->nullable();
                $t->timestamp('expires_at')->nullable();
                $t->timestamps();
            });
        }

        if (! Schema::hasTable('joki_order_logs')) {
            Schema::create('joki_order_logs', function (Blueprint $t) {
                $t->id();
                $t->foreignId('joki_order_id')->constrained('joki_orders')->cascadeOnDelete();
                $t->string('status', 20);
                $t->string('message', 255);
                $t->timestamp('created_at')->nullable();  // model JokiOrderLog tanpa updated_at
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('joki_order_logs');
        Schema::dropIfExists('joki_payments');
        Schema::dropIfExists('joki_order_accounts');
        Schema::dropIfExists('joki_orders');
        Schema::dropIfExists('joki_packages');
    }
};
