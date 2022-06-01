<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dprd_Jml_Anggota_Komisi extends Model
{
    use HasFactory;

    protected $table   = 'dprd_jml_anggota_komisi_tahun';
    protected $guarded = ['id'];
}
