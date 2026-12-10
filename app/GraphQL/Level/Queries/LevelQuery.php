<?php

namespace App\GraphQL\Level\Queries;

use App\Models\Level\Level;

class LevelQuery
{
    public function allArsip()
    {
        return Level::onlyTrashed()->get();
    }

    public function searchArsip($_, array $args)
    {
        $keyword = $args['keyword'];

        return Level::onlyTrashed()
            ->where(function ($query) use ($keyword) {
                $query->where('id', $keyword)
                    ->orWhere('nama', 'like', "%{$keyword}%");
            })
            ->get();
    }

    public function findArsip($_, array $args)
    {
        return Level::onlyTrashed()->find($args['id']);
    }

    public function searchArsipByNama($_, array $args)
    {
        return Level::onlyTrashed()
            ->where('nama', 'like', "%{$args['nama']}%")
            ->get();
    }
}
