<?php

namespace App\GraphQL\ModeJamKerja\Queries;

use App\Models\ModeJamKerja\ModeJamKerja;

class ModeJamKerjaQuery {
    public function getModeJamKerja($_, array $args){
        $query = ModeJamKerja::query();
        if (!empty($args['search'])) {
            $search = $args['search'];
            $query->where('id', 'like', "%{$search}%")
                ->orWhere('nama', 'like', "%{$search}%");
        }
        return $query->get();
    }
}
