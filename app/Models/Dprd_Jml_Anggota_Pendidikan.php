<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dprd_Jml_Anggota_Pendidikan extends Model
{
    use HasFactory;

    protected $table   = 'dprd_jml_anggota_pendidikan_jk';
    protected $guarded = ['id'];
}
