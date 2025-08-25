<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    protected $fillable = ['peserta_id', 'panitia_id', 'sesi_id', 'waktu_absen'];

    public function peserta()
    {
        return $this->belongsTo(Peserta::class);
    }

    public function panitia()
    {
        return $this->belongsTo(User::class, 'panitia_id');
    }

    public function sesi()
    {
        return $this->belongsTo(Sesi::class);
    }
}

?>