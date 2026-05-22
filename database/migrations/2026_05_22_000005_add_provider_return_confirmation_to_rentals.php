<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            if (!Schema::hasColumn('rentals', 'provider_return_notes')) {
                $table->text('provider_return_notes')->nullable()->after('return_notes');
            }

            if (!Schema::hasColumn('rentals', 'provider_return_confirmed_at')) {
                $table->timestamp('provider_return_confirmed_at')->nullable()->after('return_submitted_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            if (Schema::hasColumn('rentals', 'provider_return_confirmed_at')) {
                $table->dropColumn('provider_return_confirmed_at');
            }

            if (Schema::hasColumn('rentals', 'provider_return_notes')) {
                $table->dropColumn('provider_return_notes');
            }
        });
    }
};
