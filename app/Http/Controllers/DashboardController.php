<?php
namespace App\Http\Controllers;
use App\Models\Dudi;
use App\Models\Jurnal;
use App\Models\Pengajuan;
use App\Models\Penempatan;
use App\Models\Siswa;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = auth()->user();

        // Jurnal yang relevan untuk peran masing-masing
        $jurnal = Jurnal::with('penempatan.siswa', 'penempatan.dudi');
        if ($user->role === 'siswa') {
            $jurnal->whereHas('penempatan.siswa', fn ($s) => $s->where('user_id', $user->id));
        } elseif ($user->role === 'guru') {
            $jurnal->whereHas('penempatan', fn ($p) => $p->where('guru_id', $user->id));
        }

        $siswa = $user->role === 'siswa' ? $user->siswa : null;

        return view('dashboard', [
            'pengajuanMenunggu' => $user->role === 'admin' ? Pengajuan::where('status', 'menunggu')->count() : 0,
            'pengajuanSaya' => $siswa ? Pengajuan::where('siswa_id', $siswa->id)->latest()->first() : null,
            'punyaPenempatan' => $siswa ? $siswa->penempatan()->exists() : true,
            'jmlSiswa' => Siswa::count(),
            'jmlDudi' => Dudi::count(),
            'jmlPenempatan' => Penempatan::where('status', 'berjalan')->count(),
            'jmlJurnalBelum' => (clone $jurnal)->where('diverifikasi', false)->count(),
            'jurnalTerbaru' => $jurnal->latest('tanggal')->limit(5)->get(),
        ]);
    }
}
