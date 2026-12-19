<?php

namespace App\GraphQL\Proyek\Queries;

use App\Models\Proyek\Proyek;

final class ProyekQuery
{
    public function allArsip()
    {
        return Proyek::onlyTrashed()->get();
    }

    public function findArsip($_, array $args)
    {
        return Proyek::onlyTrashed()->find($args['id']);
    }

    public function searchArsipByNama($_, array $args)
    {
        return Proyek::onlyTrashed()
            ->where(function ($builder) use ($args) {
                $builder->where('nama', 'like', "%{$args['nama']}%")
                    ->orWhere('kode', 'like', "%{$args['nama']}%")
                    ->orWhere('nama_sekolah', 'like', "%{$args['nama']}%");
            })
            ->get();
    }

    public function allPaginate($_, array $args)
    {
        $query = Proyek::query();

        if (!empty($args['search'])) {
            $query->where(function ($builder) use ($args) {
                $builder->where('nama', 'like', "%{$args['search']}%")
                    ->orWhere('kode', 'like', "%{$args['search']}%")
                    ->orWhere('nama_sekolah', 'like', "%{$args['search']}%")
                    ->orWhere('tanggal', 'like', "%{$args['search']}%");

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

    public function generateKodeProyek()
    {
        $last = Proyek::withTrashed()
            ->where('kode', 'like', 'PRJ-%')
            ->orderBy('id', 'desc')
            ->first();

        $nextNumber = 1;
        if ($last && preg_match('/PRJ-(\d+)/', $last->kode, $matches)) {
            $nextNumber = ((int) $matches[1]) + 1;
        }

        return 'PRJ-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
    }
}
