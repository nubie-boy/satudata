<?php

namespace App\Models;

use App\Traits\Uuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DefinisiOperasional extends Model
{
    use HasFactory, Uuid;

    protected $table = 'definisi_operasional';
    protected $guarded = ['id'];

    public function jenis_data()
    {
        return $this->belongsTo(JenisData::class);
    }

    public function attribute()
    {
        return $this->belongsTo(DataAttribute::class);
    }
}
