<?php

namespace App\GraphQL\Proyek\Queries;

use App\Models\Proyek\Proyek;

class ProyekQuery
{
    public function getProyek($_, array $args)
    {
        $query = Proyek::query();
        if (!empty($args['search'])) {
            $search = $args['search'];
            $query->where('id', 'like', "%{$search}%")
                ->orWhere('nama', 'like', "%{$search}%")
                ->orWhere('kode', 'like', "%{$search}%")
                ->orWhere('nama_sekolah', 'like', "%{$search}%");
        }
        return $query->get();
    }
}
