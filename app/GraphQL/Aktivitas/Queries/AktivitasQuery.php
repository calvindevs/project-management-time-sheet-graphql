<?php

namespace App\GraphQL\Aktivitas\Queries;

use App\Models\Aktivitas\Aktivitas;
use App\Models\Bagian\Bagian;

final class AktivitasQuery
{
    public function allArsip()
    {
        return Aktivitas::onlyTrashed()->with('bagian')->get();
    }

    public function findArsip($_, array $args)
    {
        return Aktivitas::onlyTrashed()->with('bagian')->find($args['id']);
    }

    public function searchArsipByNama($_, array $args)
    {
        return Aktivitas::onlyTrashed()
            ->with('bagian')
            ->where(function ($builder) use ($args) {
                $builder->where('nama', 'like', "%{$args['nama']}%")
                    ->orWhere('no_wbs', 'like', "%{$args['nama']}%");
            })
            ->get();
    }

    public function allPaginate($_, array $args)
    {
        $query = Aktivitas::with('bagian');

        if (!empty($args['search'])) {
            $query->where(function ($builder) use ($args) {
                $builder->where('nama', 'like', "%{$args['search']}%")
                    ->orWhere('no_wbs', 'like', "%{$args['search']}%")
                    ->orWhereHas('bagian', function ($q) use ($args) {
                        $q->where('nama', 'like', "%{$args['search']}%");
                    });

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

    public function generateNoWbs($_, array $args)
    {
        $bagian = Bagian::findOrFail($args['bagian_id']);
        $words = preg_split('/\s+/', trim($bagian->nama));
        if (count($words) > 1) {
            $kodeBagian = '';
            foreach ($words as $word) {
                $kodeBagian .= strtoupper(substr($word, 0, 1));
            }
        } else {
            $kodeBagian = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $bagian->nama), 0, 4));
        }

        $prefix = "WBS-{$kodeBagian}-";
        $last = Aktivitas::withTrashed()
            ->where('bagian_id', $bagian->id)
            ->where('no_wbs', 'like', "{$prefix}%")
            ->orderBy('id', 'desc')
            ->first();

        $nextNumber = 1;
        if ($last && preg_match('/-(\d+)$/', $last->no_wbs, $matches)) {
            $nextNumber = ((int) $matches[1]) + 1;
        }

        return $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
    }
}
