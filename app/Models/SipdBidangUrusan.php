<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SipdBidangUrusan extends Model
{
    use HasFactory;

    protected $table   = 'sipd_bidang_urusan';
    protected $guarded = ['id'];
}
