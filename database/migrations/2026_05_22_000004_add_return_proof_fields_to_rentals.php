<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            if (!Schema::hasColumn('rentals', 'return_proof_image')) {
                $table->string('return_proof_image')->nullable()->after('shipped_at');
            }
            if (!Schema::hasColumn('rentals', 'return_notes')) {
                $table->text('return_notes')->nullable()->after('return_proof_image');
            }
            if (!Schema::hasColumn('rentals', 'return_submitted_at')) {
                $table->timestamp('return_submitted_at')->nullable()->after('return_notes');
            }
        });
    }

    public function down(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            if (Schema::hasColumn('rentals', 'return_submitted_at')) {
                $table->dropColumn('return_submitted_at');
            }
            if (Schema::hasColumn('rentals', 'return_notes')) {
                $table->dropColumn('return_notes');
            }
            if (Schema::hasColumn('rentals', 'return_proof_image')) {
                $table->dropColumn('return_proof_image');
            }
        });
    }
};
