<?php

namespace App\Models\ModeJamKerja;

use App\Models\JamKerja\JamKerja;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ModeJamKerja extends Model
{
    use SoftDeletes;
    protected $table = 'mode_jam_kerja';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nama'
    ];
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    public function jamKerja()
    {
        return $this->hasMany(JamKerja::class);
    }
}
