<?php

namespace App\GraphQL\StatusJamKerja\Queries;

use App\Models\StatusJamKerja\StatusJamKerja;

class StatusJamKerjaQuery
{
    public function getStatusJamKerja($_, array $args)
    {
        $query = StatusJamKerja::query();
        if (!empty($args['search'])) {
            $search = $args['search'];
            $query->where('id', 'like', "%{$search}%")
                ->orWhere('nama', 'like', "%{$search}%");
        }
        return $query->get();
    }
}
