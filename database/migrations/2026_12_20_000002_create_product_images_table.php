<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * MULTIPLE UPLOAD: satu produk punya banyak gambar (one-to-many),
     * jadi path gambar disimpan di tabel terpisah, satu baris per gambar.
     */
    public function up(): void
    {
        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('product_id'); // sama tipe dengan products.product_id (increments)
            $table->string('path');
            $table->timestamps();

            $table->foreign('product_id')
                ->references('product_id')->on('products')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_images');
    }
};
