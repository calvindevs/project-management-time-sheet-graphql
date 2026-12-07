<?php

namespace App\Models\JenisPesan;

use App\Models\Pesan\Pesan;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JenisPesan extends Model
{
    use SoftDeletes;
    protected $table = 'jenis_pesan';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nama'
    ];
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    public function pesan() { return $this->hasMany(Pesan::class); }
}
