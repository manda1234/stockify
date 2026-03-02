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
        if (!Schema::hasColumn('stock_opnames', 'note')) {
            Schema::table('stock_opnames', function (Blueprint $table) {
                $table->text('note')->nullable()->after('difference');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('stock_opnames', 'note')) {
            Schema::table('stock_opnames', function (Blueprint $table) {
                $table->dropColumn('note');
            });
        }
    }
};