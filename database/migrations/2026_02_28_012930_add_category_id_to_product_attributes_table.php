<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('product_attributes', function (Blueprint $table) {
        // Menambahkan kolom category_id setelah product_id agar rapi
        $table->foreignId('category_id')->nullable()->after('product_id')->constrained()->onDelete('cascade');
        
        // Mengubah value menjadi nullable
        $table->string('value')->nullable()->change();
    });
}
    /**
     * Reverse the migrations.
     */
   public function down(): void
{
    Schema::table('product_attributes', function (Blueprint $table) {
        // Menghapus foreign key dan kolom
        $table->dropForeign(['category_id']);
        $table->dropColumn('category_id');
        
        // Mengembalikan value menjadi tidak nullable (sesuaikan dengan kondisi awal Anda)
        $table->string('value')->nullable(false)->change();
    });
}
};
