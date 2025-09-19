<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kader extends Model
{
    use HasFactory;
    protected $primaryKey = 'id';
    protected $table = 'kaders';
    protected $fillable = [
        'nama_kader',
        'no_hp'
    ];
    public function kunjungans()
    {
        return $this->hasMany(Kunjungan::class, 'id_kader');
    }
}
