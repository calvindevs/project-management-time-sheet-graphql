<?php

namespace App\Models\JamKerja;

use App\Models\Aktivitas\Aktivitas;
use App\Models\ModeJamKerja\ModeJamKerja;
use App\Models\Proyek\Proyek;
use App\Models\StatusJamKerja\StatusJamKerja;
use App\Models\UserProfile\UserProfile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JamKerja extends Model
{
    use SoftDeletes;
    protected $table = 'jam_kerja';
    protected $primaryKey = 'id';
    protected $fillable = [
        'user_profile_id',
        'no_wbs',
        'kode_proyek',
        'proyek_id',
        'aktivitas_id',
        'tanggal',
        'jumlah_jam',
        'keterangan',
        'status_jam_kerja_id',
        'mode_id'
    ];
    protected $casts = [
        'tanggal' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    public function userProfile()
    {
        return $this->belongsTo(UserProfile::class);
    }

    public function proyek()
    {
        return $this->belongsTo(Proyek::class);
    }

    public function aktivitas()
    {
        return $this->belongsTo(Aktivitas::class);
    }

    public function statusJamKerja()
    {
        return $this->belongsTo(StatusJamKerja::class);
    }

    public function modeJamKerja()
    {
        return $this->belongsTo(ModeJamKerja::class);
    }
}
