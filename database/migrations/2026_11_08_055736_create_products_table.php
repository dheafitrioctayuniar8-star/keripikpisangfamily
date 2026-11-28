<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Contoh: Keripik Pisang Original
            $table->string('sku')->unique(); // Kode barang
            $table->integer('stock')->default(0);
            $table->integer('min_stock')->default(10); // Batas minimal stok
            $table->decimal('price', 12, 2)->default(0);
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('products');
    }
};