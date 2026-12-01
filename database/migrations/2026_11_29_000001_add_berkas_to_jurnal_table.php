<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('jurnal', function (Blueprint $t) {
            $t->string('berkas_path')->nullable()->after('kegiatan');
            $t->string('berkas_nama')->nullable()->after('berkas_path');
        });
    }

    public function down(): void
    {
        Schema::table('jurnal', function (Blueprint $t) {
            $t->dropColumn(['berkas_path', 'berkas_nama']);
        });
    }
};
