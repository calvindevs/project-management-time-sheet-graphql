<?php

namespace App\GraphQL\JamKerja\Queries;

use App\Models\JamKerja\JamKerja;
use Illuminate\Database\Eloquent\Builder;

class JamKerjaQuery
{
    public function getJamKerja($_, array $args)
    {
        $query = JamKerja::query();
        $search = trim($args['search'] ?? '');

        if ($search !== '') {
            $query->where(function (Builder $query) use ($search) {
                $query->where('no_wbs', 'like', "%{$search}%")
                    ->orWhere('kode_proyek', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%");
            });
        }

        return $query->get();
    }
}