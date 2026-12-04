<?php

namespace App\GraphQL\Status\Mutations;

use App\Models\Status\Status;

class StatusMutation
{
    public function restore($_, array $args)
    {
        $status = Status::withTrashed()->findOrFail($args['id']);
        $status->restore();
        return $status;
    }

    public function forceDelete($_, array $args)
    {
        $status = Status::withTrashed()->findOrFail($args['id']);
        $status->forceDelete();
        return $status;
    }
}
