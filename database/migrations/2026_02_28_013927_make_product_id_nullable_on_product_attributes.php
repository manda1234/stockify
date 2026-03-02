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
        // Mengubah kolom product_id agar boleh kosong (null)
        $table->foreignId('product_id')->nullable()->change();
    });
}

    /**
     * Reverse the migrations.
     */
   public function down()
{
    Schema::table('product_attributes', function (Blueprint $table) {
        $table->foreignId('product_id')->nullable(false)->change();
    });
}
};
