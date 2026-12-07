<?php

namespace App\Models\Aktivitas;

use App\Models\Bagian\Bagian;
use App\Models\JamKerja\JamKerja;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Aktivitas extends Model
{
    use SoftDeletes;
    protected $table = 'aktivitas';
    protected $primaryKey = 'id';
    protected $fillable = [
        'bagian_id',
        'no_wbs',
        'nama'
    ];
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    public function bagian()
    {
        return $this->belongsTo(Bagian::class); 
    }

    public function jamKerja(){
        return $this->hasMany(JamKerja::class);
    }
}
