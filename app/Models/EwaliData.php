<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EwaliData extends Model
{
    use HasFactory;

    protected $table   = 'ewalidata';
    protected $guarded = ['id'];
}
