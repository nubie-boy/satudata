<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormVerifikasiRenduk extends Model
{
    use HasFactory;

    protected $table   = 'form_verifikasi_renduk';
    protected $guarded = ['id'];
}
