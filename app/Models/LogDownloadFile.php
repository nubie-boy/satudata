<?php

namespace App\Models;

use App\Traits\Uuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogDownloadFile extends Model
{
    use HasFactory, Uuid;

    protected $table = 'log_download_file';
    protected $guarded = ['id'];

    // public function jenis_data()
    // {
    //     return $this->belongsTo(JenisData::class);
    // }
}
