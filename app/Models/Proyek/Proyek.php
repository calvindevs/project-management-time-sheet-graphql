<?php

namespace App\Models\Proyek;

use App\Models\Lembur\Lembur;
use App\Models\ProyekUser\ProyekUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Proyek extends Model
{
    use SoftDeletes;
    protected $table = 'proyek';
    protected $primaryKey = 'id';
    protected $fillable = [
        'kode',
        'nama',
        'tanggal',
        'nama_sekolah'
    ];
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    public function proyekUsers(){
        return $this->hasMany(ProyekUser::class);
    }

    public function lembur(){
        return $this->hasMany(Lembur::class);
    }
}
