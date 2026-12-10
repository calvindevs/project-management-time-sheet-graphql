<?php

namespace App\Models\Pesan;

use App\Models\JenisPesan\JenisPesan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pesan extends Model
{
    use SoftDeletes;

    protected $table = 'pesan';

    protected $fillable = [
        'jenis_pesan_id',
        'pengirim',
        'penerima',
        'isi',
        'tanggal_pesan',
    ];

    protected $casts = [
        'tanggal_pesan' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function jenisPesan()
    {
        return $this->belongsTo(JenisPesan::class, 'jenis_pesan_id');
    }

    public function induk()
    {
        return $this->belongsTo(Pesan::class, 'parent_id');
    }

    public function balasan()
    {
        return $this->hasMany(Pesan::class, 'parent_id');
    }
}
