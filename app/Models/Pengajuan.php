<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    protected $table = 'pengajuan';
    protected $fillable = [
        'siswa_id', 'dudi_id', 'nama_usulan', 'alamat_usulan', 'kontak_usulan', 'alasan',
        'status', 'catatan_admin', 'diproses_oleh', 'diproses_pada',
    ];
    protected $casts = ['diproses_pada' => 'datetime'];

    public function siswa() { return $this->belongsTo(Siswa::class); }
    public function dudi() { return $this->belongsTo(Dudi::class); }
    public function pemroses() { return $this->belongsTo(User::class, 'diproses_oleh'); }

    // Pengajuan usulan sendiri = data usulan terisi (tetap tersimpan walau sudah disetujui)
    public function adalahUsulan(): bool { return !is_null($this->nama_usulan); }

    public function getTujuanAttribute(): string
    {
        return $this->dudi->nama ?? $this->nama_usulan ?? '(DUDI sudah dihapus)';
    }
}
