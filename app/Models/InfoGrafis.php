<?php

namespace App\Models;

use App\Traits\Uuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InfoGrafis extends Model
{
    use HasFactory, Uuid;

    protected $table   = 'info_grafis';
    protected $guarded = ['id'];
}
