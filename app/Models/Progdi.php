<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Progdi extends Model
{
    use HasFactory;

    // Nama tabel
    protected $table = 'progdis';

    // Primary Key
    protected $primaryKey = 'id_progdi';

    // Jika id_progdi AUTO_INCREMENT, biarkan true
    public $incrementing = true;

    // Tipe primary key integer
    protected $keyType = 'int';

    // Kolom yang boleh diisi
    protected $fillable = ['nm_fakultas', 'nm_progdi'];
}
