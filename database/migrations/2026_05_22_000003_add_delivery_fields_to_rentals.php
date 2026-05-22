<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            if (!Schema::hasColumn('rentals', 'delivery_status')) {
                $table->enum('delivery_status', ['waiting_payment', 'ready_to_ship', 'shipped'])->default('waiting_payment')->after('provider_approved_at');
            }
            if (!Schema::hasColumn('rentals', 'delivery_estimate_days')) {
                $table->unsignedInteger('delivery_estimate_days')->nullable()->after('delivery_status');
            }
            if (!Schema::hasColumn('rentals', 'delivery_notes')) {
                $table->text('delivery_notes')->nullable()->after('delivery_estimate_days');
            }
            if (!Schema::hasColumn('rentals', 'shipped_at')) {
                $table->timestamp('shipped_at')->nullable()->after('delivery_notes');
            }
        });
    }

    public function down(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            if (Schema::hasColumn('rentals', 'shipped_at')) {
                $table->dropColumn('shipped_at');
            }
            if (Schema::hasColumn('rentals', 'delivery_notes')) {
                $table->dropColumn('delivery_notes');
            }
            if (Schema::hasColumn('rentals', 'delivery_estimate_days')) {
                $table->dropColumn('delivery_estimate_days');
            }
            if (Schema::hasColumn('rentals', 'delivery_status')) {
                $table->dropColumn('delivery_status');
            }
        });
    }
};
