<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('order_items', function (Blueprint $table) {
            $table->foreignId('product_color_id')->nullable()->constrained('product_colors')->onDelete('set null')->after('produk_id');
            $table->string('nama_warna')->nullable()->after('product_color_id');
        });
    }
    public function down(): void {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('product_color_id');
            $table->dropColumn('nama_warna');
        });
    }
};
