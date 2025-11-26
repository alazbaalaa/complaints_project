<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            
            if (!Schema::hasColumn('complaints', 'locked_by')) {
                $table->unsignedBigInteger('locked_by')->nullable()->after('status');
            }

            if (!Schema::hasColumn('complaints', 'lock_expires_at')) {
                $table->timestamp('lock_expires_at')->nullable()->after('locked_by');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::table('complaints', function (Blueprint $table) {

            if (Schema::hasColumn('complaints', 'locked_by')) {
                $table->dropColumn('locked_by');
            }

            if (Schema::hasColumn('complaints', 'lock_expires_at')) {
                $table->dropColumn('lock_expires_at');
            }
        });
    }
};

