<?php

namespace App\GraphQL\Status\Queries;

use App\Models\Status\Status;

final class StatusQuery
{
    public function allArsip()
    {
        return Status::onlyTrashed()->get();
    }

    public function findArsip(array $args)
    {
        return Status::onlyTrashed()->get($args['id']);
    }

    public function searchArsipByNama(array $args)
    {
        return Status::onlyTrashed()->where('nama', 'like', "%{$args['nama']}%")->get();
    }

    public function allPaginate($_, array $args)
    {
        $query = Status::query();
        if (!empty($args['search'])) {
            $query->where(function ($builder) use ($args) {
                $builder->where('nama', 'like', "%{$args['search']}%");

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
