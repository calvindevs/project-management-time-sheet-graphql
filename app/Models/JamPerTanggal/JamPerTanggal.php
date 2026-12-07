<?php

namespace App\Models\JamPerTanggal;

use App\Models\Proyek\Proyek;
use App\Models\UserProfile\UserProfile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JamPerTanggal extends Model
{
    use SoftDeletes;

    protected $table = 'jam_per_tanggal';

    protected $fillable = [
        'user_profile_id',
        'proyek_id',
        'tanggal',
        'jam',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jam' => 'float',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function userProfile()
    {
        return $this->belongsTo(UserProfile::class);
    }

    public function proyek()
    {
        return $this->belongsTo(Proyek::class);
    }
}