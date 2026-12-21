<?php

namespace App\GraphQL\UserProfile\Queries;

use App\Models\UserProfile\UserProfile;

final class UserProfileQuery
{
    public function allArsip()
    {
        return UserProfile::onlyTrashed()
            ->with(['user' => fn($q) => $q->withTrashed(), 'bagian', 'level', 'status'])
            ->get();
    }

    public function findArsip($_, array $args)
    {
        return UserProfile::onlyTrashed()
            ->with(['user' => fn($q) => $q->withTrashed(), 'bagian', 'level', 'status'])
            ->find($args['id']);
    }

    public function searchArsipByNama($_, array $args)
    {
        return UserProfile::onlyTrashed()
            ->with(['user' => fn($q) => $q->withTrashed(), 'bagian', 'level', 'status'])
            ->where(function ($builder) use ($args) {
                $builder->where('nama_lengkap', 'like', "%{$args['nama']}%")
                    ->orWhere('nrp', 'like', "%{$args['nama']}%");
            })
            ->get();
    }

    public function allPaginate($_, array $args)
    {
        $query = UserProfile::with(['user', 'bagian', 'level', 'status']);

        if (!empty($args['search'])) {
            $query->where(function ($builder) use ($args) {
                $builder->where('nama_lengkap', 'like', "%{$args['search']}%")
                    ->orWhere('nrp', 'like', "%{$args['search']}%")
                    ->orWhere('alamat', 'like', "%{$args['search']}%")
                    ->orWhereHas('user', fn($q) => $q->where('email', 'like', "%{$args['search']}%")->orWhere('name', 'like', "%{$args['search']}%"))
                    ->orWhereHas('bagian', fn($q) => $q->where('nama', 'like', "%{$args['search']}%"))
                    ->orWhereHas('level', fn($q) => $q->where('nama', 'like', "%{$args['search']}%"))
                    ->orWhereHas('status', fn($q) => $q->where('nama', 'like', "%{$args['search']}%"));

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
