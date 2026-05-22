<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        try {
            DB::statement("ALTER TABLE users MODIFY role ENUM('user', 'provider', 'admin') DEFAULT 'user'");
        } catch (Throwable $e) {
            // SQLite and some local drivers do not support enum modification.
        }

        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'store_name')) {
                $table->string('store_name')->nullable()->after('role');
            }
            if (!Schema::hasColumn('users', 'store_description')) {
                $table->text('store_description')->nullable()->after('store_name');
            }
        });

        Schema::create('provider_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('store_name');
            $table->text('store_description');
            $table->text('experience')->nullable();
            $table->text('terms')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });

        Schema::table('items', function (Blueprint $table) {
            if (!Schema::hasColumn('items', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('id')->constrained()->nullOnDelete();
            }
            if (!Schema::hasColumn('items', 'review_status')) {
                $table->enum('review_status', ['pending', 'approved', 'rejected'])->default('approved')->after('status');
            }
            if (!Schema::hasColumn('items', 'review_notes')) {
                $table->text('review_notes')->nullable()->after('review_status');
            }
            if (!Schema::hasColumn('items', 'reviewed_at')) {
                $table->timestamp('reviewed_at')->nullable()->after('review_notes');
            }
        });
    }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            if (Schema::hasColumn('items', 'reviewed_at')) {
                $table->dropColumn('reviewed_at');
            }
            if (Schema::hasColumn('items', 'review_notes')) {
                $table->dropColumn('review_notes');
            }
            if (Schema::hasColumn('items', 'review_status')) {
                $table->dropColumn('review_status');
            }
            if (Schema::hasColumn('items', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }
        });

        Schema::dropIfExists('provider_applications');

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'store_description')) {
                $table->dropColumn('store_description');
            }
            if (Schema::hasColumn('users', 'store_name')) {
                $table->dropColumn('store_name');
            }
        });

        try {
            DB::statement("ALTER TABLE users MODIFY role ENUM('user', 'admin') DEFAULT 'user'");
        } catch (Throwable $e) {
            //
        }
    }
};
