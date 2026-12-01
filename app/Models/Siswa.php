<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';
    protected $fillable = ['user_id', 'nis', 'nama', 'kelas', 'jurusan'];
    public function user() { return $this->belongsTo(User::class); }
    public function penempatan() { return $this->hasMany(Penempatan::class); }
    public function pengajuan() { return $this->hasMany(Pengajuan::class); }
}
