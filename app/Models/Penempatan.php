<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Penempatan extends Model
{
    protected $table = 'penempatan';
    protected $fillable = ['siswa_id', 'dudi_id', 'guru_id', 'tgl_mulai', 'tgl_selesai', 'status'];
    protected $casts = ['tgl_mulai' => 'date', 'tgl_selesai' => 'date'];
    public function siswa() { return $this->belongsTo(Siswa::class); }
    public function dudi() { return $this->belongsTo(Dudi::class); }
    public function guru() { return $this->belongsTo(User::class, 'guru_id'); }
    public function jurnal() { return $this->hasMany(Jurnal::class); }
}
