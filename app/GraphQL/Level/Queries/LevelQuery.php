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

    public function allPaginate($_, array $args)
    {
        $query = Level::query();
        if (!empty($args['search'])) {
            $query->where(function ($builder) use ($args) {
                $builder->where('nama', 'like', '%' . $args['search'] . '%');

                if (ctype_digit((string) $args['search'])) {
                    $builder->orWhere('id', (int) $args['search']);
                }
            });
        }

        $perPage = $args['first'] ?? 10;
        $page = $args['page'] ?? 1;

        $paginator = $query->paginate($perPage, ['*'], 'page', $page);

        return [
            'data' => $paginator->items(),
            'paginatorInfo' => [
                'hasMorePage' => $paginator->hasMorePages(),
                'currentPage' => $paginator->currentPage(),
                'perPage' => $paginator->perPage(),
                'lastPage' => $paginator->lastPage(),
                'total' => $paginator->total()
            ]

        ];
    }
}
