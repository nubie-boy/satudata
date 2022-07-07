<?php

namespace App\Models;

use App\Traits\Uuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataStatistik extends Model
{
    use HasFactory, Uuid;

    protected $table = 'data_statistik';
    protected $guarded = ['id'];

    public function attribute()
    {
        return $this->belongsTo(DataAttribute::class);
    }

    public function attribute_detail()
    {
        return $this->belongsTo(AttributeDetail::class);
    }

    public function jenis_data()
    {
        return $this->belongsTo(JenisData::class);
    }
}
