<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dprd_Jml_Anggota_Fraksi extends Model
{
    use HasFactory;

    protected $table   = 'dprd_jml_anggota_fraksi_tahun';
    protected $guarded = ['id'];
}
