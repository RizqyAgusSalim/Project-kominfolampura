<?php

namespace App\Policies;

use App\Enums\StatusPermintaan;
use App\Models\Permintaan;
use App\Models\User;

class PermintaanPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function view(User $user, Permintaan $permintaan): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isDeveloper()) {
            return (int) $permintaan->developer_id === (int) $user->id;
        }

        if ($user->isOperator()) {
            return (int) $permintaan->perangkat_daerah_id === (int) $user->perangkat_daerah_id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isOperator() && $user->is_active;
    }

    public function update(User $user, Permintaan $permintaan): bool
    {
        return $user->isOperator()
            && (int) $permintaan->perangkat_daerah_id === (int) $user->perangkat_daerah_id
            && $permintaan->status === StatusPermintaan::Diajukan;
    }

    public function delete(User $user, Permintaan $permintaan): bool
    {
        return $this->update($user, $permintaan);
    }
}
