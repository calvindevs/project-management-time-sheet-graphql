<?php

namespace App\GraphQL\Pesan\Mutations;

use App\Models\Pesan\Pesan;

class PesanMutation
{
    public function restore($_, array $args)
    {
        $pesan = Pesan::withTrashed()->findOrFail($args['id']);
        $pesan->restore();

        return $pesan;
    }

    public function forceDelete($_, array $args)
    {
        $pesan = Pesan::withTrashed()->findOrFail($args['id']);
        $pesan->forceDelete();

        return $pesan;
    }
}