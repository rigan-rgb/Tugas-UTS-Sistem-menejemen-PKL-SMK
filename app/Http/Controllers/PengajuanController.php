<?php
namespace App\Http\Controllers;
use App\Models\Dudi;
use App\Models\Pengajuan;
use App\Models\Penempatan;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PengajuanController extends Controller
{
    private function siswaSaya(): Siswa
    {
        $siswa = auth()->user()->siswa;
        abort_unless($siswa, 403, 'Akun Anda belum terhubung ke data siswa.');
        return $siswa;
    }

    private function terisi(int $dudiId): int
    {
        return Penempatan::where('dudi_id', $dudiId)->where('status', 'berjalan')->count();
    }

    // Alasan siswa belum boleh mengajukan (null = boleh)
    private function alasanBlokir(Siswa $siswa): ?string
    {
        if (Penempatan::where('siswa_id', $siswa->id)->where('status', 'berjalan')->exists()) {
            return 'Anda sudah memiliki penempatan PKL yang sedang berjalan.';
        }
        if (Pengajuan::where('siswa_id', $siswa->id)->where('status', 'menunggu')->exists()) {
            return 'Anda masih punya pengajuan yang menunggu keputusan admin. Batalkan dulu jika ingin mengajukan yang lain.';
        }
        return null;
    }

    // ---------- Siswa & admin ----------
    public function index(Request $request)
    {
        $user = auth()->user();
        $status = null;
        $q = Pengajuan::with('siswa', 'dudi')->latest();

        if ($user->role === 'siswa') {
            $q->where('siswa_id', $this->siswaSaya()->id);
        } elseif (in_array($request->query('status'), ['menunggu', 'disetujui', 'ditolak', 'dibatalkan'])) {
            $status = $request->query('status');
            $q->where('status', $status);
        }

        return view('pengajuan.index', [
            'daftar' => $q->paginate(10)->withQueryString(),
            'status' => $status,
        ]);
    }

    // ---------- Siswa ----------
    public function create()
    {
        $siswa = $this->siswaSaya();
        $daftarDudi = Dudi::withCount(['penempatan as terisi' => fn ($p) => $p->where('status', 'berjalan')])
            ->orderByDesc('direkomendasikan')->orderBy('nama')->get();

        return view('pengajuan.create', [
            'blokir' => $this->alasanBlokir($siswa),
            'daftarDudi' => $daftarDudi,
        ]);
    }

    public function store(Request $request)
    {
        $siswa = $this->siswaSaya();
        if ($pesan = $this->alasanBlokir($siswa)) {
            return back()->withErrors(['umum' => $pesan]);
        }

        $d = $request->validate([
            'tipe' => 'required|in:daftar,usulan',
            'dudi_id' => 'required_if:tipe,daftar|nullable|exists:dudi,id',
            'nama_usulan' => 'required_if:tipe,usulan|nullable|string|max:150',
            'alamat_usulan' => 'required_if:tipe,usulan|nullable|string',
            'kontak_usulan' => 'required_if:tipe,usulan|nullable|string|max:30',
            'alasan' => 'required|string|min:10',
        ], [
            'dudi_id.required_if' => 'Pilih salah satu DUDI dari daftar.',
            'nama_usulan.required_if' => 'Nama DUDI wajib diisi.',
            'alamat_usulan.required_if' => 'Alamat DUDI wajib diisi.',
            'kontak_usulan.required_if' => 'Kontak DUDI wajib diisi.',
        ]);

        $data = ['siswa_id' => $siswa->id, 'alasan' => $d['alasan'], 'status' => 'menunggu'];

        if ($d['tipe'] === 'daftar') {
            $dudi = Dudi::findOrFail($d['dudi_id']);
            if ($this->terisi($dudi->id) >= $dudi->kuota) {
                return back()->withErrors(['dudi_id' => 'Kuota DUDI ini sudah penuh. Pilih DUDI lain.'])->withInput();
            }
            $data['dudi_id'] = $dudi->id;
        } else {
            $data['nama_usulan'] = $d['nama_usulan'];
            $data['alamat_usulan'] = $d['alamat_usulan'];
            $data['kontak_usulan'] = $d['kontak_usulan'];
        }

        Pengajuan::create($data);
        return redirect()->route('pengajuan.index')->with('sukses', 'Pengajuan terkirim. Tunggu keputusan admin.');
    }

    public function batal(Pengajuan $pengajuan)
    {
        abort_unless($pengajuan->siswa_id === $this->siswaSaya()->id, 403, 'Bukan pengajuan Anda.');
        abort_unless($pengajuan->status === 'menunggu', 403, 'Pengajuan sudah diproses.');
        $pengajuan->update(['status' => 'dibatalkan']);
        return back()->with('sukses', 'Pengajuan dibatalkan.');
    }

    // ---------- Admin ----------
    public function show(Pengajuan $pengajuan)
    {
        $pengajuan->load('siswa', 'dudi', 'pemroses');
        $sisaKuota = $pengajuan->dudi
            ? $pengajuan->dudi->kuota - $this->terisi($pengajuan->dudi_id)
            : null;

        return view('pengajuan.show', [
            'pengajuan' => $pengajuan,
            'sisaKuota' => $sisaKuota,
            'daftarGuru' => User::where('role', 'guru')->orderBy('name')->get(),
        ]);
    }

    public function setujui(Request $request, Pengajuan $pengajuan)
    {
        $d = $request->validate([
            'guru_id' => ['nullable', Rule::exists('users', 'id')->where('role', 'guru')],
            'tgl_mulai' => 'required|date',
            'tgl_selesai' => 'required|date|after_or_equal:tgl_mulai',
            'kuota' => [Rule::requiredIf(fn () => !$pengajuan->dudi_id), 'nullable', 'integer', 'min:1'],
            'catatan' => 'nullable|string|max:500',
        ]);

        // Semua langkah berhasil bersama-sama, atau dibatalkan semua jika ada yang gagal
        DB::transaction(function () use ($d, $pengajuan) {
            $p = Pengajuan::whereKey($pengajuan->id)->lockForUpdate()->firstOrFail();

            if ($p->status !== 'menunggu') {
                throw ValidationException::withMessages(['umum' => 'Pengajuan ini sudah diproses.']);
            }
            if (Penempatan::where('siswa_id', $p->siswa_id)->where('status', 'berjalan')->exists()) {
                throw ValidationException::withMessages(['umum' => 'Siswa ini sudah punya penempatan yang berjalan.']);
            }

            if ($p->dudi_id) {
                // DUDI dari daftar: cek kuota lagi, bisa jadi sudah penuh sejak pengajuan dibuat
                $dudi = Dudi::lockForUpdate()->findOrFail($p->dudi_id);
                if ($this->terisi($dudi->id) >= $dudi->kuota) {
                    throw ValidationException::withMessages(['umum' => "Kuota {$dudi->nama} sudah penuh, pengajuan tidak bisa disetujui."]);
                }
            } else {
                // Usulan sendiri: buat data DUDI baru, kuota ditentukan admin
                $dudi = Dudi::create([
                    'nama' => $p->nama_usulan,
                    'alamat' => $p->alamat_usulan,
                    'kontak' => $p->kontak_usulan,
                    'kuota' => $d['kuota'],
                ]);
            }

            Penempatan::create([
                'siswa_id' => $p->siswa_id,
                'dudi_id' => $dudi->id,
                'guru_id' => $d['guru_id'] ?? null,
                'tgl_mulai' => $d['tgl_mulai'],
                'tgl_selesai' => $d['tgl_selesai'],
                'status' => 'berjalan',
            ]);

            $p->update([
                'dudi_id' => $dudi->id,
                'status' => 'disetujui',
                'catatan_admin' => $d['catatan'] ?? null,
                'diproses_oleh' => auth()->id(),
                'diproses_pada' => now(),
            ]);
        });

        return redirect()->route('pengajuan.index')->with('sukses', 'Pengajuan disetujui dan penempatan sudah dibuat.');
    }

    public function tolak(Request $request, Pengajuan $pengajuan)
    {
        $d = $request->validate(['catatan' => 'required|string|min:5|max:500'], [
            'catatan.required' => 'Tulis alasan penolakan agar siswa tahu.',
            'catatan.min' => 'Alasan penolakan minimal 5 karakter.',
        ]);
        abort_unless($pengajuan->status === 'menunggu', 403, 'Pengajuan sudah diproses.');

        $pengajuan->update([
            'status' => 'ditolak',
            'catatan_admin' => $d['catatan'],
            'diproses_oleh' => auth()->id(),
            'diproses_pada' => now(),
        ]);
        return redirect()->route('pengajuan.index')->with('sukses', 'Pengajuan ditolak.');
    }
}
