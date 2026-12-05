<?php

namespace App\GraphQL\Proyek\Mutations;

use App\Models\Proyek\Proyek;

class ProyekMutation
{
    public function restore($_, array $args)
    {
        $proyek = Proyek::withTrashed()->findOrFail($args['id']);
        $proyek->restore();
        return $proyek;
    }

    public function forceDelete($_, array $args)
    {
        $proyek = Proyek::withTrashed()->findOrFail($args['id']);
        $proyek->forceDelete();
        return $proyek;
    }
}
