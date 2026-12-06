<?php

namespace App\GraphQL\ProyekUser\Mutations;

use App\Models\ProyekUser\ProyekUser;

class ProyekUserMutation
{
    public function restore($_, array $args)
    {
        $proyekUser = ProyekUser::withTrashed()->findOrFail($args['id']);
        $proyekUser->restore();
        return $proyekUser;
    }

    public function forceDelete($_, array $args)
    {
        $proyekUser = ProyekUser::withTrashed()->findOrFail($args['id']);
        $proyekUser->forceDelete();
        return $proyekUser;
    }
}
