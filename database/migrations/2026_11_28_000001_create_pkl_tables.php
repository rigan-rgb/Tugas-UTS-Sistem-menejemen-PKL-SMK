<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->enum('role', ['admin', 'guru', 'siswa'])->default('siswa');
        });
        Schema::create('siswa', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('nis', 20)->unique();
            $t->string('nama');
            $t->string('kelas', 20);
            $t->string('jurusan');
            $t->timestamps();
        });
        Schema::create('dudi', function (Blueprint $t) {
            $t->id();
            $t->string('nama');
            $t->text('alamat');
            $t->string('kontak', 30);
            $t->unsignedSmallInteger('kuota')->default(1);
            $t->timestamps();
        });
        Schema::create('penempatan', function (Blueprint $t) {
            $t->id();
            $t->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
            $t->foreignId('dudi_id')->constrained('dudi')->cascadeOnDelete();
            $t->foreignId('guru_id')->nullable()->constrained('users')->nullOnDelete();
            $t->date('tgl_mulai');
            $t->date('tgl_selesai');
            $t->enum('status', ['berjalan', 'selesai'])->default('berjalan');
            $t->timestamps();
        });
        Schema::create('jurnal', function (Blueprint $t) {
            $t->id();
            $t->foreignId('penempatan_id')->constrained('penempatan')->cascadeOnDelete();
            $t->date('tanggal');
            $t->text('kegiatan');
            $t->boolean('diverifikasi')->default(false);
            $t->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('jurnal');
        Schema::dropIfExists('penempatan');
        Schema::dropIfExists('dudi');
        Schema::dropIfExists('siswa');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('role'));
    }
};
