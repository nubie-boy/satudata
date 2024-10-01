<?php

namespace App\Models;

use App\Traits\Uuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Skpd extends Model
{
    use HasFactory, Uuid;

    protected $table   = 'skpd';
    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function walidata_pendukung()
    {
        return $this->hasOne(WalidataPendukung::class);
    }

    public function jenis_data()
    {
        return $this->hasMany(JenisData::class);
    }
}
