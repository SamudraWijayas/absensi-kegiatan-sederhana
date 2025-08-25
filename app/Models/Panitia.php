<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Panitia extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'panitia', 'qr_code'];

    public function absensis()
    {
        return $this->hasMany(Absensi::class);
    }
}

?>