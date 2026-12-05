<?php

namespace App\GraphQL\ModeJamKerja\Mutations;

use App\Models\ModeJamKerja\ModeJamKerja;

class ModeJamKerjaMutation
{
    public function restore($_, array $args)
    {
        $modeJamKerja = ModeJamKerja::withTrashed()->findOrFail($args['id']);
        $modeJamKerja->restore();
        return $modeJamKerja;
    }

    public function forceDelete($_, array $args)
    {
        $modeJamKerja = ModeJamKerja::withTrashed()->findOrFail($args['id']);
        $modeJamKerja->forceDelete();
        return $modeJamKerja;
    }
}
