<?php
namespace App\Http\Controllers;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class SiswaController extends Controller
{
    public function index()
    {
        return view('siswa.index', ['daftar' => Siswa::with('user')->orderBy('nama')->paginate(10)]);
    }

    public function create() { return view('siswa.create'); }

    public function store(Request $request)
    {
        $d = $request->validate([
            'nis' => 'required|string|max:20|unique:siswa,nis',
            'nama' => 'required|string|max:255',
            'kelas' => 'required|string|max:20',
            'jurusan' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);
        DB::transaction(function () use ($d) {
            $user = User::create([
                'name' => $d['nama'], 'email' => $d['email'],
                'password' => Hash::make($d['password']), 'role' => 'siswa',
            ]);
            Siswa::create([
                'user_id' => $user->id, 'nis' => $d['nis'], 'nama' => $d['nama'],
                'kelas' => $d['kelas'], 'jurusan' => $d['jurusan'],
            ]);
        });
        return redirect()->route('siswa.index')->with('sukses', 'Siswa berhasil ditambahkan.');
    }

    public function edit(Siswa $siswa) { return view('siswa.edit', compact('siswa')); }

    public function update(Request $request, Siswa $siswa)
    {
        $d = $request->validate([
            'nis' => ['required', 'string', 'max:20', Rule::unique('siswa', 'nis')->ignore($siswa->id)],
            'nama' => 'required|string|max:255',
            'kelas' => 'required|string|max:20',
            'jurusan' => 'required|string|max:255',
        ]);
        $siswa->update($d);
        if ($siswa->user) {
            $siswa->user->update(['name' => $d['nama']]);
        }
        return redirect()->route('siswa.index')->with('sukses', 'Siswa berhasil diubah.');
    }

    public function destroy(Siswa $siswa)
    {
        DB::transaction(function () use ($siswa) {
            $user = $siswa->user;
            $siswa->delete();
            if ($user) {
                $user->delete();
            }
        });
        return redirect()->route('siswa.index')->with('sukses', 'Siswa berhasil dihapus.');
    }
}
