<?php

namespace App\Models;

use App\Traits\Uuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalRilisStatistik extends Model
{
    use HasFactory, Uuid;

    protected $table   = 'jadwal_rilis_statistik';
    protected $guarded = ['id'];
}
