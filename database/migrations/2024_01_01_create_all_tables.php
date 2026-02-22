<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Users table
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->string('nik', 16)->nullable(); // Nomor Induk Kependudukan
            $table->enum('role', ['user', 'admin'])->default('user');
            $table->timestamps();
        });

        // Categories table
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('icon')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Items table (barang yang bisa dirental)
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->integer('stock')->default(1);
            $table->decimal('price_per_day', 10, 2); // harga per hari
            $table->enum('status', ['available', 'unavailable'])->default('available');
            $table->string('condition')->default('Baik'); // kondisi barang
            $table->timestamps();
        });

        // Peminjaman / Rental orders
        Schema::create('rentals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('item_id')->constrained()->onDelete('cascade');
            $table->string('rental_code')->unique(); // kode peminjaman unik
            $table->integer('quantity')->default(1);
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('duration_days');
            $table->decimal('total_price', 12, 2);
            $table->text('notes')->nullable();
            $table->enum('status', [
                'pending',    // menunggu konfirmasi admin
                'approved',   // disetujui admin
                'active',     // sedang dipinjam
                'returned',   // sudah dikembalikan
                'rejected',   // ditolak admin
                'cancelled'   // dibatalkan user
            ])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('returned_at')->nullable();
            $table->timestamps();
        });

        // Payments table
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rental_id')->constrained()->onDelete('cascade');
            $table->decimal('amount', 12, 2);
            $table->enum('method', ['transfer', 'cash', 'qris'])->default('transfer');
            $table->string('proof_image')->nullable(); // bukti pembayaran
            $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('rentals');
        Schema::dropIfExists('items');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('users');
    }
};
