<?php

namespace App\Models;

use App\Traits\Uuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RendukDetail extends Model
{
    use HasFactory, Uuid;

    protected $table   = 'renduk_detail';
    protected $guarded = ['id'];

    public function renduk()
    {
        return $this->belongsTo(Renduk::class);
    }
}
