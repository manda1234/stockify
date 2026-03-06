<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stock_transactions', function (Blueprint $table) {
            // Add reference column
            $table->string('reference')->nullable()->after('notes');
            
            // Modify type enum to include 'Penyesuaian'
            $table->enum('type', ['Masuk', 'Keluar', 'Penyesuaian'])->change();
        });
    }

    public function down(): void
    {
        Schema::table('stock_transactions', function (Blueprint $table) {
            $table->dropColumn('reference');
            
            // Revert type enum to original values
            $table->enum('type', ['Masuk', 'Keluar'])->change();
        });
    }
};
