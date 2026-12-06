<?php

namespace App\Models\Status;

use App\Models\UserProfile\UserProfile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Status extends Model
{
    use SoftDeletes;
    protected $table = 'status';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nama'
    ];
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    public function userProfiles(){
        return $this->hasMany(UserProfile::class);
    }
}
