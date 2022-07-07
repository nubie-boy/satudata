<?php

namespace App\Models;

use App\Traits\Uuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttributeDetail extends Model
{
    use HasFactory, Uuid;

    protected $table = 'attribute_detail';
    protected $guarded = ['id'];

    public function data_attribute()
    {
        return $this->belongsTo(DataAttribute::class, 'attribute_id');
    }

    public function data_statistik()
    {
        return $this->belongsTo(DataStatistik::class);
    }
}
