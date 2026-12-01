<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Penanda DUDI yang direkomendasikan sekolah
        Schema::table('dudi', function (Blueprint $t) {
            $t->boolean('direkomendasikan')->default(false)->after('kuota');
        });

        Schema::create('pengajuan', function (Blueprint $t) {
            $t->id();
            $t->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            // Terisi jika siswa memilih dari daftar DUDI sekolah
            $t->foreignId('dudi_id')->nullable()->constrained('dudi')->nullOnDelete();
            // Terisi jika siswa mengusulkan DUDI sendiri
            $t->string('nama_usulan', 150)->nullable();
            $t->text('alamat_usulan')->nullable();
            $t->string('kontak_usulan', 30)->nullable();
            $t->text('alasan');
            $t->enum('status', ['menunggu', 'disetujui', 'ditolak', 'dibatalkan'])->default('menunggu');
            $t->text('catatan_admin')->nullable();
            $t->foreignId('diproses_oleh')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('diproses_pada')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan');
        Schema::table('dudi', fn (Blueprint $t) => $t->dropColumn('direkomendasikan'));
    }
};
