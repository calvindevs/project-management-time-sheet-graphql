<?php

namespace App\GraphQL\UserProfile\Mutations;

use App\Models\UserProfile\UserProfile;

class UserProfileMutation
{
    public function restore($_, array $args)
    {
        $userProfile = UserProfile::withTrashed()->findOrFail($args['id']);
        $userProfile->restore();
        return $userProfile;
    }

    public function forceDelete($_, array $args)
    {
        $userProfile = UserProfile::withTrashed()->findOrFail($args['id']);
        $userProfile->forceDelete();
        return $userProfile;
    }
}
