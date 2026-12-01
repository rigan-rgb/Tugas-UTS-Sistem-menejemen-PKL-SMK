<?php
namespace Database\Seeders;

use App\Models\Dudi;
use App\Models\Jurnal;
use App\Models\Penempatan;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Admin PKL', 'email' => 'admin@smkn1gantar.test',
            'password' => Hash::make('password'), 'role' => 'admin']);
        $guru = User::create(['name' => 'Bapak Guru Pembimbing', 'email' => 'guru@smkn1gantar.test',
            'password' => Hash::make('password'), 'role' => 'guru']);

        $dudi1 = Dudi::create(['nama' => 'CV Nusantara Teknologi', 'alamat' => 'Jl. Raya Indramayu No. 10',
            'kontak' => '081234567890', 'kuota' => 3, 'direkomendasikan' => true]);
        Dudi::create(['nama' => 'PT Media Jaringan Indonesia', 'alamat' => 'Jl. Merdeka No. 5, Cirebon',
            'kontak' => '081298765432', 'kuota' => 2]);

        $data = [['2324001', 'Ahmad Fauzi', 'siswa1@smkn1gantar.test'], ['2324002', 'Siti Rahma', 'siswa2@smkn1gantar.test']];
        foreach ($data as [$nis, $nama, $email]) {
            $user = User::create(['name' => $nama, 'email' => $email,
                'password' => Hash::make('password'), 'role' => 'siswa']);
            $siswa = Siswa::create(['user_id' => $user->id, 'nis' => $nis, 'nama' => $nama,
                'kelas' => 'XI TKJ 1', 'jurusan' => 'Teknik Komputer dan Jaringan']);
            $pen = Penempatan::create(['siswa_id' => $siswa->id, 'dudi_id' => $dudi1->id, 'guru_id' => $guru->id,
                'tgl_mulai' => '2026-07-01', 'tgl_selesai' => '2026-09-30', 'status' => 'berjalan']);
            Jurnal::create(['penempatan_id' => $pen->id, 'tanggal' => '2026-07-02',
                'kegiatan' => 'Pengenalan lingkungan kerja dan instalasi jaringan LAN.', 'diverifikasi' => true]);
            Jurnal::create(['penempatan_id' => $pen->id, 'tanggal' => '2026-07-03',
                'kegiatan' => 'Konfigurasi router dan pengujian koneksi internet.', 'diverifikasi' => false]);
        }
    }
}
