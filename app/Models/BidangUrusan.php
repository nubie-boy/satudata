<?php

namespace App\Models;

use App\Traits\Uuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BidangUrusan extends Model
{
    use HasFactory, Uuid;

    protected $table   = 'bidang_urusan';
    protected $guarded = ['id'];

    public function jenis_data()
    {
        return $this->hasMany(JenisData::class);
    }
}
