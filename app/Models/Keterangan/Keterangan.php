<?php

namespace App\Models\Keterangan;

use App\Models\Bagian\Bagian;
use App\Models\Proyek\Proyek;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Keterangan extends Model
{
    use SoftDeletes;

    protected $table = 'keterangan';

    protected $fillable = [
        'bagian_id',
        'proyek_id',
        'tanggal',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function bagian()
    {
        return $this->belongsTo(Bagian::class);
    }

    public function proyek()
    {
        return $this->belongsTo(Proyek::class);
    }
}