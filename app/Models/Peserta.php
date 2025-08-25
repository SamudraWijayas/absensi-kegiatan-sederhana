<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peserta extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'utusan','kelompok','desa', 'qr_code'];

    public function absensis()
    {
        return $this->hasMany(Absensi::class);
    }
}

?>