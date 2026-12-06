<?php

namespace App\Models\Lembur;

use App\Models\Proyek\Proyek;
use App\Models\UserProfile\UserProfile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lembur extends Model
{
    use SoftDeletes;
    protected $table = 'lembur';
    protected $primaryKey = 'id';
    protected $fillable = [
        'user_profile_id',
        'proyek_id',
        'tanggal'
    ];
    protected $casts = [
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
