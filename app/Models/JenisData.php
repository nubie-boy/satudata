<?php

namespace App\Models;

use App\Traits\Uuid;
use Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisData extends Model
{
    use HasFactory, Uuid;

    protected $table   = 'jenis_data';
    protected $guarded = ['id'];

    public function skpd()
    {
        return $this->belongsTo(Skpd::class);
    }

    public function bidang_urusan()
    {
        return $this->belongsTo(BidangUrusan::class);
    }

    public function data_attribute()
    {
        return $this->hasMany(DataAttribute::class);
    }

    public function data_statistik()
    {
        return $this->hasMany(DataStatistik::class);
    }

    public function verifikasi()
    {
        return $this->hasMany(Verifikasi::class);
    }
}
