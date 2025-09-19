<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    use HasFactory;
    protected $primaryKey = 'id';
    protected $table = 'kunjungans';
    protected $fillable = [
        'tgl_kunjungan',
        'id_balita',
        'id_kader',
        'berat_badan',
        'tinggi_badan',
        'status_gizi'
    ];
    public function balita()
    {
        return $this->belongsTo(Balita::class, 'id_balita', 'id');
    }
    public function kader()
    {
        return $this->belongsTo(Kader::class, 'id_kader', 'id');
    }
}
