<?php

namespace App\GraphQL\JenisPesan\Queries;

use App\Models\JenisPesan\JenisPesan;

final class JenisPesanQuery
{
    public function allArsip()
    {
        return JenisPesan::onlyTrashed()->get();
    }

    public function searchArsipByNama($_, array $args)
    {
        return JenisPesan::onlyTrashed()
            ->where('nama', 'like', "%{$args['nama']}%")
            ->get();
    }

    public function allPaginate($_, array $args)
    {
        $query = JenisPesan::query();

        if (!empty($args['search'])) {
            $query->where('nama', 'like', "%{$args['search']}%");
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
