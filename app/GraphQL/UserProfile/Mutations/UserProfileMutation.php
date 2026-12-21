<?php

namespace App\GraphQL\UserProfile\Mutations;

use App\Models\User;
use App\Models\UserProfile\UserProfile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

final class UserProfileMutation
{
    public function create($_, array $args)
    {
        return DB::transaction(function () use ($args) {
            $user = User::create([
                'name' => $args['name'],
                'email' => $args['email'],
                'password' => Hash::make($args['password']),
            ]);

            $fotoPath = null;
            if (!empty($args['foto']) && $args['foto'] instanceof UploadedFile) {
                $path = $args['foto']->store('profiles', 'public');
                $fotoPath = '/storage/' . $path;
            }

            $profile = UserProfile::create([
                'user_id' => $user->id,
                'nama_lengkap' => $args['nama_lengkap'],
                'nrp' => $args['nrp'],
                'alamat' => $args['alamat'] ?? null,
                'foto' => $fotoPath,
                'bagian_id' => $args['bagian_id'],
                'level_id' => $args['level_id'],
                'status_id' => $args['status_id'],
            ]);

            return $profile->load(['user', 'bagian', 'level', 'status']);
        });
    }

    public function update($_, array $args)
    {
        return DB::transaction(function () use ($args) {
            $profile = UserProfile::findOrFail($args['id']);
            $user = User::findOrFail($profile->user_id);

            $userData = [
                'name' => $args['name'],
                'email' => $args['email'],
            ];

            if (!empty($args['password'])) {
                $userData['password'] = Hash::make($args['password']);
            }

            $user->update($userData);

            $fotoPath = $profile->foto;
            if (!empty($args['foto']) && $args['foto'] instanceof UploadedFile) {
                // Hapus file foto lama jika ada
                if ($profile->foto && str_starts_with($profile->foto, '/storage/')) {
                    Storage::disk('public')->delete(str_replace('/storage/', '', $profile->foto));
                }
                $path = $args['foto']->store('profiles', 'public');
                $fotoPath = '/storage/' . $path;
            }

            $profile->update([
                'nama_lengkap' => $args['nama_lengkap'],
                'nrp' => $args['nrp'],
                'alamat' => $args['alamat'] ?? null,
                'foto' => $fotoPath,
                'bagian_id' => $args['bagian_id'],
                'level_id' => $args['level_id'],
                'status_id' => $args['status_id'],
            ]);

            return $profile->load(['user', 'bagian', 'level', 'status']);
        });
    }

    public function delete($_, array $args)
    {
        return DB::transaction(function () use ($args) {
            $profile = UserProfile::findOrFail($args['id']);
            $user = User::find($profile->user_id);
 
            $profile->delete();
            if ($user) {
                $user->delete();
            }

            return $profile;
        });
    }

    public function restore($_, array $args)
    {
        return DB::transaction(function () use ($args) {
            $profile = UserProfile::onlyTrashed()->findOrFail($args['id']);
            $user = User::withTrashed()->find($profile->user_id);

            if ($user && $user->trashed()) {
                $user->restore();
            }
            $profile->restore();

            return $profile->load(['user', 'bagian', 'level', 'status']);
        });
    }

    public function forceDelete($_, array $args)
    {
        return DB::transaction(function () use ($args) {
            $profile = UserProfile::onlyTrashed()->findOrFail($args['id']);
            $user = User::withTrashed()->find($profile->user_id);

            if ($profile->foto && str_starts_with($profile->foto, '/storage/')) {
                Storage::disk('public')->delete(str_replace('/storage/', '', $profile->foto));
            }

            $profile->forceDelete();
            if ($user) {
                $user->forceDelete();
            }

            return $profile;
        });
    }
}
