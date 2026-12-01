<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Dudi extends Model
{
    protected $table = 'dudi';
    protected $fillable = ['nama', 'alamat', 'kontak', 'kuota', 'direkomendasikan'];
    protected $casts = ['direkomendasikan' => 'boolean'];
    public function penempatan() { return $this->hasMany(Penempatan::class); }
    public function pengajuan() { return $this->hasMany(Pengajuan::class); }
}
