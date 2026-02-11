<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VerifikasiRenduk extends Model
{
    use HasFactory;

    protected $table   = 'verifikasi_renduk';
    protected $guarded = ['id'];
}
