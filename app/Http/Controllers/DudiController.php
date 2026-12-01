<?php
namespace App\Http\Controllers;
use App\Models\Dudi;
use Illuminate\Http\Request;

class DudiController extends Controller
{
    private function aturan(): array
    {
        return [
            'nama'   => 'required|string|max:150',
            'alamat' => 'required|string',
            'kontak' => 'required|string|max:30',
            'kuota'  => 'required|integer|min:1',
            'direkomendasikan' => 'nullable|boolean',
        ];
    }
    public function index() { return view('dudi.index', ['daftar' => Dudi::latest()->paginate(10)]); }
    public function create() { return view('dudi.create'); }
    public function store(Request $request)
    {
        $d = $request->validate($this->aturan());
        $d['direkomendasikan'] = $request->boolean('direkomendasikan');
        Dudi::create($d);
        return redirect()->route('dudi.index')->with('sukses', 'DUDI berhasil ditambahkan.');
    }
    public function edit(Dudi $dudi) { return view('dudi.edit', compact('dudi')); }
    public function update(Request $request, Dudi $dudi)
    {
        $d = $request->validate($this->aturan());
        $d['direkomendasikan'] = $request->boolean('direkomendasikan');
        $dudi->update($d);
        return redirect()->route('dudi.index')->with('sukses', 'DUDI berhasil diubah.');
    }
    public function destroy(Dudi $dudi)
    {
        $dudi->delete();
        return redirect()->route('dudi.index')->with('sukses', 'DUDI berhasil dihapus.');
    }
}
