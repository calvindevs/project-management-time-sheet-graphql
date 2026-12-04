<?php

namespace App\GraphQL\User\Mutations;

use App\Models\User;

class UserMutation
{
    public function restore($_, array $args)
    {
        $user = User::withTrashed()->findOrFail($args['id']);
        $user->restore();
        return $user;
    }

    public function forceDelete($_, array $args)
    {
        $user = User::withoutTrashed()->findOrFail($args['id']);
        $user->forceDelete();
        return $user;
    }
}
