<?php

namespace App\Models\Bagian;

use App\Models\Aktivitas\Aktivitas;
use App\Models\Keterangan\Keterangan;
use App\Models\UserProfile\UserProfile;
use Illuminate\Database\Eloquent\Model;

class Bagian extends Model
{
    protected $table = 'bagian';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nama'
    ];
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    public $timestamps = true;

    public function userProfiles(){
        return $this->hasMany(UserProfile::class);
    }

    public function aktivitas(){
        return $this->hasMany(Aktivitas::class);
    }

    public function keterangan(){
        return $this->hasMany(Keterangan::class);
    }
}
