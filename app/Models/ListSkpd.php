<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ListSkpd extends Model
{
    use HasFactory;

    protected $table   = 'list_skpd';
    protected $guarded = ['id'];
}
