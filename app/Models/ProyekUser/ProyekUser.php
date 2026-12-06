<?php

namespace App\Models\ProyekUser;

use App\Models\Proyek\Proyek;
use App\Models\UserProfile\UserProfile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProyekUser extends Model
{
    use SoftDeletes;
    protected $table = 'proyek_user';
    protected $primaryKey = 'id';
    protected $fillable = [
        'proyek_id',
        'user_profile_id'
    ];
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    public function proyek()
    {
        return $this->belongsTo(Proyek::class);
    }

    public function userProfile()
    {
        return $this->belongsTo(UserProfile::class);
    }
}
