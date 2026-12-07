<?php

namespace App\Models\UserProfile;

use App\Models\Bagian\Bagian;
use App\Models\JamKerja\JamKerja;
use App\Models\JamPerTanggal\JamPerTanggal;
use App\Models\Lembur\Lembur;
use App\Models\Level\Level;
use App\Models\ProyekUser\ProyekUser;
use App\Models\Status\Status;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserProfile extends Model
{
    use SoftDeletes;
    protected $table = 'users_profile';
    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'nrp',
        'alamat',
        'foto',
        'bagian_id',
        'level_id',
        'status_id'
    ];
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function bagian(){
        return $this->belongsTo(Bagian::class);
    }

    public function level(){
        return $this->belongsTo(Level::class);
    }

    public function status(){
        return $this->belongsTo(Status::class);
    }

    public function proyekUser(){
        return $this->hasMany(ProyekUser::class);
    }

    public function lembur(){
        return $this->hasMany(Lembur::class);
    }

    public function jamKerja(){
        return $this->hasMany(JamKerja::class);
    }

    public function jamPerTanggal() { return $this->hasMany(JamPerTanggal::class); }
}
