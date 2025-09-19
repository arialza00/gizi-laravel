<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Balita extends Model
{
    use HasFactory;
    protected $primaryKey = 'id';
    protected $table = 'balitas';
    protected $fillable = [
        'nama_balita',
        'tgl_lahir',
        'jenis_kelamin',
        'id_ibu'
    ];
    public function ibu()
    {
        return $this->belongsTo(Ibu::class, 'id_ibu');
    }
    public function kunjungans()
    {
        return $this->hasMany(Kunjungan::class, 'id_balita');
    }
}
