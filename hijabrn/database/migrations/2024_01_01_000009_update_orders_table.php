<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('kode_order')->unique()->nullable()->after('id');
            $table->string('nama_penerima')->nullable()->after('user_id');
            $table->string('phone', 20)->nullable()->after('nama_penerima');
            $table->text('alamat')->nullable()->after('phone');
            $table->string('kecamatan')->nullable()->after('alamat');
            $table->string('kota')->nullable()->after('kecamatan');
            $table->string('provinsi')->nullable()->after('kota');
            $table->string('kode_pos', 10)->nullable()->after('provinsi');
            $table->text('catatan')->nullable()->after('kode_pos');
            $table->enum('metode_pembayaran', ['qris','va_bca','va_bri','va_bni'])->nullable()->after('total');
            $table->enum('status', ['menunggu_pembayaran','menunggu_verifikasi','diproses','dikirim','selesai','dibatalkan'])
                  ->default('menunggu_pembayaran')->after('metode_pembayaran');
        });
    }
    public function down(): void {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['kode_order','nama_penerima','phone','alamat','kecamatan','kota','provinsi','kode_pos','catatan','metode_pembayaran','status']);
        });
    }
};
