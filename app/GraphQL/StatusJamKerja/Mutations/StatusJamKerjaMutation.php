<?php

namespace App\GraphQL\StatusJamKerja\Mutations;

use App\Models\StatusJamKerja\StatusJamKerja;

class StatusJamKerjaMutation
{
    public function restore($_, array $args)
    {
        $statusJamKerja = StatusJamKerja::withTrashed()->findOrFail($args['id']);
        $statusJamKerja->restore();
        return $statusJamKerja;
    }

    public function forceDelete($_, array $args)
    {
        $statusJamKerja = StatusJamKerja::withTrashed()->findOrFail($args['id']);
        $statusJamKerja->forceDelete();
        return $statusJamKerja;
    }
}
