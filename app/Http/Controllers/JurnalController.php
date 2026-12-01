<?php
namespace App\Http\Controllers;
use App\Models\Jurnal;
use App\Models\Penempatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JurnalController extends Controller
{
    // Jurnal yang boleh dilihat user saat ini (sesuai peran)
    private function query()
    {
        $user = auth()->user();
        $q = Jurnal::with('penempatan.siswa', 'penempatan.dudi');
        if ($user->role === 'siswa') {
            $q->whereHas('penempatan.siswa', fn ($s) => $s->where('user_id', $user->id));
        } elseif ($user->role === 'guru') {
            $q->whereHas('penempatan', fn ($p) => $p->where('guru_id', $user->id));
        }
        return $q;
    }

    private function penempatanSaya()
    {
        return Penempatan::with('dudi')
            ->whereHas('siswa', fn ($s) => $s->where('user_id', auth()->id()))
            ->get();
    }

    private function aturan(): array
    {
        return [
            'penempatan_id' => 'required|exists:penempatan,id',
            'tanggal' => 'required|date|before_or_equal:today',
            'kegiatan' => 'required|string|min:10',
            // Berkas laporan (opsional): PDF, Word, atau gambar, maksimal 5 MB
            'berkas' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:5120',
        ];
    }

    private function pesan(): array
    {
        return [
            'berkas.mimes' => 'Berkas harus berformat PDF, DOC, DOCX, JPG, atau PNG.',
            'berkas.max' => 'Ukuran berkas maksimal 5 MB.',
            'berkas.uploaded' => 'Berkas gagal diunggah. Periksa ukurannya (maksimal 5 MB).',
        ];
    }

    private function cekMilik(Jurnal $jurnal): void
    {
        abort_unless($this->query()->whereKey($jurnal->id)->exists(), 403, 'Bukan jurnal Anda.');
        abort_if($jurnal->diverifikasi, 403, 'Jurnal sudah diverifikasi dan tidak bisa diubah.');
    }

    private function hapusBerkas(Jurnal $jurnal): void
    {
        if ($jurnal->berkas_path) {
            Storage::delete($jurnal->berkas_path);
        }
    }

    public function index()
    {
        return view('jurnal.index', ['daftar' => $this->query()->latest('tanggal')->paginate(10)]);
    }

    public function create() { return view('jurnal.create', ['daftarPenempatan' => $this->penempatanSaya()]); }

    public function store(Request $request)
    {
        $d = $request->validate($this->aturan(), $this->pesan());
        abort_unless($this->penempatanSaya()->contains('id', $d['penempatan_id']), 403);
        unset($d['berkas']);

        if ($request->hasFile('berkas')) {
            $file = $request->file('berkas');
            $d['berkas_path'] = $file->store('jurnal'); // disimpan privat di storage/app/private/jurnal
            $d['berkas_nama'] = $file->getClientOriginalName();
        }

        Jurnal::create($d);
        return redirect()->route('jurnal.index')->with('sukses', 'Jurnal berhasil ditambahkan.');
    }

    public function edit(Jurnal $jurnal)
    {
        $this->cekMilik($jurnal);
        return view('jurnal.edit', ['jurnal' => $jurnal, 'daftarPenempatan' => $this->penempatanSaya()]);
    }

    public function update(Request $request, Jurnal $jurnal)
    {
        $this->cekMilik($jurnal);
        $d = $request->validate($this->aturan(), $this->pesan());
        abort_unless($this->penempatanSaya()->contains('id', $d['penempatan_id']), 403);
        unset($d['berkas']);

        if ($request->hasFile('berkas')) {
            // Ganti berkas lama dengan yang baru
            $this->hapusBerkas($jurnal);
            $file = $request->file('berkas');
            $d['berkas_path'] = $file->store('jurnal');
            $d['berkas_nama'] = $file->getClientOriginalName();
        } elseif ($request->boolean('hapus_berkas')) {
            $this->hapusBerkas($jurnal);
            $d['berkas_path'] = null;
            $d['berkas_nama'] = null;
        }

        $jurnal->update($d);
        return redirect()->route('jurnal.index')->with('sukses', 'Jurnal berhasil diubah.');
    }

    public function destroy(Jurnal $jurnal)
    {
        $this->cekMilik($jurnal);
        $this->hapusBerkas($jurnal);
        $jurnal->delete();
        return redirect()->route('jurnal.index')->with('sukses', 'Jurnal berhasil dihapus.');
    }

    public function verifikasi(Jurnal $jurnal)
    {
        abort_unless($this->query()->whereKey($jurnal->id)->exists(), 403);
        $jurnal->update(['diverifikasi' => true]);
        return back()->with('sukses', 'Jurnal berhasil diverifikasi.');
    }

    // Unduh berkas: hanya pemilik jurnal, guru pembimbingnya, atau admin
    public function berkas(Jurnal $jurnal)
    {
        abort_unless($this->query()->whereKey($jurnal->id)->exists(), 403);
        abort_unless($jurnal->berkas_path && Storage::exists($jurnal->berkas_path), 404, 'Berkas tidak ditemukan.');
        return Storage::download($jurnal->berkas_path, $jurnal->berkas_nama);
    }
}
