<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'user_id', 'tmp_lahir', 'jenis_kelamin', 'alamat',
        'agama', 'nuptk', 'jabatan', 'no_tlp', 'foto'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
