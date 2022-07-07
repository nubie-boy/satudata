<?php

namespace App\Models;

use App\Traits\Uuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataAttribute extends Model
{
    use HasFactory, Uuid;

    protected $table = 'attribute';
    protected $guarded = ['id'];

    public function jenis_data()
    {
        return $this->belongsTo(JenisData::class);
    }

    public function data_statistik()
    {
        return $this->hasMany(DataStatistik::class);
    }

    public function attribute_detail()
    {
        return $this->hasMany(AttributeDetail::class, 'attribute_id');
    }
}
