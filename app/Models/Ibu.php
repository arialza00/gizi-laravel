<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ibu extends Model
{
    use HasFactory;
    protected $primaryKey = 'id';
    protected $table = 'ibus';
    protected $fillable = [
        'nama_ibu',
        'alamat',
        'no_telepon'
    ];
    public function balitas()
    {
        return $this->hasMany(Balita::class, 'id_ibu');
    }
}
