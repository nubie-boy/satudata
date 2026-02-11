<?php

namespace App\Models;

use App\Traits\Uuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Renduk extends Model
{
    use HasFactory, Uuid;

    protected $table   = 'renduk';
    protected $guarded = ['id'];

    public function skpd()
    {
        return $this->belongsTo(Skpd::class);
    }

    public function verifikasi()
    {
        return $this->hasMany(VerifikasiRenduk::class);
    }
}
