<?php

namespace App\Models\Proyek;

use App\Models\JamKerja\JamKerja;
use App\Models\JamPerTanggal\JamPerTanggal;
use App\Models\Keterangan\Keterangan;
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

    public function proyekUser()
    {
        return $this->hasMany(ProyekUser::class, 'proyek_id');
    }

    public function lembur()
    {
        return $this->hasMany(Lembur::class);
    }

    public function jamKerja()
    {
        return $this->hasMany(JamKerja::class);
    }

    public function keterangan()
    {
        return $this->hasMany(Keterangan::class, 'proyek_id');
    }

    public function jamPerTanggal()
    {
        return $this->hasMany(JamPerTanggal::class);
    }
}
