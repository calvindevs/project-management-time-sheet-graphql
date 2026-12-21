<?php

namespace App\GraphQL\Proyek\Mutations;

use App\Models\Proyek\Proyek;
use App\Models\ProyekUser\ProyekUser; // sesuaikan namespace jika ada di App\Models\Proyek\ProyekUser
use App\Models\Keterangan\Keterangan; // sesuaikan namespace jika ada di App\Models\Proyek\Keterangan
use Illuminate\Support\Facades\DB;

final class ProyekMutation
{
    public function create($_, array $args)
    {
        return DB::transaction(function () use ($args) {
            $proyek = Proyek::create([
                'kode' => $args['kode'],
                'nama' => $args['nama'],
                'tanggal' => $args['tanggal'],
                'nama_sekolah' => $args['nama_sekolah'],
            ]);

            $this->syncRelations($proyek, $args);

            return $proyek->load(['proyekUser.userProfile.bagian', 'keterangan.bagian']);
        });
    }

    public function update($_, array $args)
    {
        return DB::transaction(function () use ($args) {
            $proyek = Proyek::findOrFail($args['id']);

            $proyek->update(array_filter([
                'kode' => $args['kode'] ?? null,
                'nama' => $args['nama'] ?? null,
                'tanggal' => $args['tanggal'] ?? null,
                'nama_sekolah' => $args['nama_sekolah'] ?? null,
            ], fn($v) => $v !== null));

            $this->syncRelations($proyek, $args);

            return $proyek->load(['proyekUser.userProfile.bagian', 'keterangan.bagian']);
        });
    }

    private function syncRelations(Proyek $proyek, array $args): void
    {
        // 1. Sinkronisasi Tim Proyek (proyek_user) jika dikirim
        if (array_key_exists('user_profile_ids', $args)) {
            $userIds = array_unique($args['user_profile_ids'] ?? []);
            ProyekUser::where('proyek_id', $proyek->id)
                ->whereNotIn('user_profile_id', $userIds)
                ->delete();

            foreach ($userIds as $profileId) {
                $existing = ProyekUser::withTrashed()
                    ->where('proyek_id', $proyek->id)
                    ->where('user_profile_id', $profileId)
                    ->first();

                if ($existing) {
                    if ($existing->trashed()) {
                        $existing->restore();
                    }
                } else {
                    ProyekUser::create([
                        'proyek_id' => $proyek->id,
                        'user_profile_id' => $profileId,
                    ]);
                }
            }
        }

        // 2. Sinkronisasi Keterangan Bagian & Tanggal (keterangan) jika dikirim
        if (array_key_exists('keterangans', $args)) {
            $proyek->keterangan()->forceDelete();
            foreach ($args['keterangans'] ?? [] as $item) {
                if (!empty($item['bagian_id']) && !empty($item['tanggal'])) {
                    Keterangan::create([
                        'proyek_id' => $proyek->id,
                        'bagian_id' => $item['bagian_id'],
                        'tanggal' => $item['tanggal'],
                    ]);
                }
            }
        }
    }

    public function delete($_, array $args)
    {
        return DB::transaction(function () use ($args) {
            $proyek = Proyek::findOrFail($args['id']);
            $proyek->proyekUser()->delete();
            $proyek->keterangan()->delete();
            $proyek->delete();

            return $proyek;
        });
    }

    public function restore($_, array $args)
    {
        return DB::transaction(function () use ($args) {
            $proyek = Proyek::onlyTrashed()->findOrFail($args['id']);
            $proyek->restore();
            ProyekUser::onlyTrashed()->where('proyek_id', $proyek->id)->restore();
            Keterangan::onlyTrashed()->where('proyek_id', $proyek->id)->restore();

            return $proyek->load(['proyekUser.userProfile.bagian', 'keterangan.bagian']);
        });
    }

    public function forceDelete($_, array $args)
    {
        return DB::transaction(function () use ($args) {
            $proyek = Proyek::onlyTrashed()->findOrFail($args['id']);
            ProyekUser::withTrashed()->where('proyek_id', $proyek->id)->forceDelete();
            Keterangan::withTrashed()->where('proyek_id', $proyek->id)->forceDelete();
            $proyek->forceDelete();

            return $proyek;
        });
    }
}
