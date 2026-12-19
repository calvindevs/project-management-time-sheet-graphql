<?php

namespace App\GraphQL\ModeJamKerja\Queries;

use App\Models\ModeJamKerja\ModeJamKerja;

final class ModeJamKerjaQuery
{
    public function allArsip()
    {
        return ModeJamKerja::onlyTrashed()->get();
    }

    public function findArsip($_, array $args)
    {
        return ModeJamKerja::onlyTrashed()->find($args['id']);
    }

    public function searchArsipByNama($_, array $args)
    {
        return ModeJamKerja::onlyTrashed()->where('nama', 'like', "%{$args['nama']}%")->get();
    }

    public function allPaginate($_, array $args)
    {
        $query = ModeJamKerja::query();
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
