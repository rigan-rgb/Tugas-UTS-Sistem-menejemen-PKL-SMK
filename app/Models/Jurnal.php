<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Jurnal extends Model
{
    protected $table = 'jurnal';
    protected $fillable = ['penempatan_id', 'tanggal', 'kegiatan', 'berkas_path', 'berkas_nama', 'diverifikasi'];
    protected $casts = ['tanggal' => 'date', 'diverifikasi' => 'boolean'];
    public function penempatan() { return $this->belongsTo(Penempatan::class); }
}
