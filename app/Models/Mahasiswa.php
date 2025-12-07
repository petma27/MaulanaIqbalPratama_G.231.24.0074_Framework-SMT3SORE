<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswas';
    protected $primaryKey = 'id_mhs';
    protected $fillable = [
        'nim',
        'id_pri',
        'id_pro',
    ];
    public $timestamps = false;

    public function pribadi()
    {
        return $this->belongsTo(Pribadi::class, 'id_pri');
    }

    public function progdi()
    {
        return $this->belongsTo(Progdi::class, 'id_pro');
    }
}
