<?php
namespace App\Http\Controllers;
use App\Models\Dudi;
use App\Models\Penempatan;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;

class PenempatanController extends Controller
{
    private function aturan(): array
    {
        return [
            'siswa_id' => 'required|exists:siswa,id',
            'dudi_id' => 'required|exists:dudi,id',
            'guru_id' => 'nullable|exists:users,id',
            'tgl_mulai' => 'required|date',
            'tgl_selesai' => 'required|date|after_or_equal:tgl_mulai',
            'status' => 'required|in:berjalan,selesai',
        ];
    }

    private function dataForm(): array
    {
        return [
            'daftarSiswa' => Siswa::orderBy('nama')->get(),
            'daftarDudi' => Dudi::orderBy('nama')->get(),
            'daftarGuru' => User::where('role', 'guru')->orderBy('name')->get(),
        ];
    }

    public function index()
    {
        $user = auth()->user();
        $query = Penempatan::with(['siswa', 'dudi', 'guru'])->latest();
        if ($user->role === 'guru') {
            $query->where('guru_id', $user->id);
        }
        return view('penempatan.index', ['daftar' => $query->paginate(10)]);
    }

    public function create() { return view('penempatan.create', $this->dataForm()); }

    public function store(Request $request)
    {
        $d = $request->validate($this->aturan());
        $terisi = Penempatan::where('dudi_id', $d['dudi_id'])->where('status', 'berjalan')->count();
        if ($d['status'] === 'berjalan' && $terisi >= Dudi::findOrFail($d['dudi_id'])->kuota) {
            return back()->withErrors(['dudi_id' => 'Kuota DUDI ini sudah penuh.'])->withInput();
        }
        Penempatan::create($d);
        return redirect()->route('penempatan.index')->with('sukses', 'Penempatan berhasil ditambahkan.');
    }

    public function edit(Penempatan $penempatan)
    {
        return view('penempatan.edit', array_merge($this->dataForm(), compact('penempatan')));
    }

    public function update(Request $request, Penempatan $penempatan)
    {
        $penempatan->update($request->validate($this->aturan()));
        return redirect()->route('penempatan.index')->with('sukses', 'Penempatan berhasil diubah.');
    }

    public function destroy(Penempatan $penempatan)
    {
        $penempatan->delete();
        return redirect()->route('penempatan.index')->with('sukses', 'Penempatan berhasil dihapus.');
    }
}
