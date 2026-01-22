<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimeManagement extends Model
{
    use HasFactory;

    protected $table = 'time_management';

    protected $fillable = [
        'judul',
        'waktu_mulai',
        'waktu_selesai',
    ];
}
