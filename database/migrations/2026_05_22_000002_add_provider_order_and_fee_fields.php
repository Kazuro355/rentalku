<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            if (!Schema::hasColumn('rentals', 'provider_status')) {
                $table->enum('provider_status', ['none', 'pending', 'approved', 'rejected'])->default('none')->after('status');
            }
            if (!Schema::hasColumn('rentals', 'provider_notes')) {
                $table->text('provider_notes')->nullable()->after('provider_status');
            }
            if (!Schema::hasColumn('rentals', 'provider_approved_at')) {
                $table->timestamp('provider_approved_at')->nullable()->after('provider_notes');
            }
        });

        Schema::table('payments', function (Blueprint $table) {
            if (!Schema::hasColumn('payments', 'service_fee')) {
                $table->decimal('service_fee', 12, 2)->default(0)->after('amount');
            }
            if (!Schema::hasColumn('payments', 'provider_amount')) {
                $table->decimal('provider_amount', 12, 2)->default(0)->after('service_fee');
            }
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            if (Schema::hasColumn('payments', 'provider_amount')) {
                $table->dropColumn('provider_amount');
            }
            if (Schema::hasColumn('payments', 'service_fee')) {
                $table->dropColumn('service_fee');
            }
        });

        Schema::table('rentals', function (Blueprint $table) {
            if (Schema::hasColumn('rentals', 'provider_approved_at')) {
                $table->dropColumn('provider_approved_at');
            }
            if (Schema::hasColumn('rentals', 'provider_notes')) {
                $table->dropColumn('provider_notes');
            }
            if (Schema::hasColumn('rentals', 'provider_status')) {
                $table->dropColumn('provider_status');
            }
        });
    }
};
