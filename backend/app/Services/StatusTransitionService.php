<?php

namespace App\Services;

use App\Enums\Prioritas;
use App\Enums\Role;
use App\Enums\StatusPermintaan;
use App\Exceptions\InvalidTransitionException;
use App\Models\Permintaan;
use App\Models\RiwayatStatus;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StatusTransitionService
{
    /**
     * Peta transisi sah (T2-T6) sesuai PRD §4.1.
     *
     * @var array<string, array<string, string>>
     */
    private const ALLOWED_TRANSITIONS = [
        'diajukan' => [
            'diverifikasi' => Role::Admin->value,
            'ditolak' => Role::Admin->value,
        ],
        'diverifikasi' => [
            'disetujui' => Role::Admin->value,
        ],
        'disetujui' => [
            'dikerjakan' => Role::Developer->value,
        ],
        'dikerjakan' => [
            'selesai' => Role::Developer->value,
        ],
    ];

    /**
     * Menjalankan transisi status secara atomik dan mencatat riwayat_status.
     *
     * @throws AuthorizationException
     * @throws InvalidTransitionException
     * @throws ValidationException
     */
    public function transition(
        Permintaan $permintaan,
        StatusPermintaan $ke,
        User $aktor,
        array $input = []
    ): Permintaan {
        $dari = $permintaan->status;
        $allowedTargets = self::ALLOWED_TRANSITIONS[$dari->value] ?? [];

        if (! array_key_exists($ke->value, $allowedTargets)) {
            throw new InvalidTransitionException(
                "Transisi status dari '{$dari->value}' ke '{$ke->value}' tidak diizinkan."
            );
        }

        $requiredRole = $allowedTargets[$ke->value];
        if ($aktor->role?->value !== $requiredRole) {
            throw new AuthorizationException('Anda tidak memiliki akses ke sumber daya ini.');
        }

        if ($requiredRole === Role::Developer->value && (int) $permintaan->developer_id !== (int) $aktor->id) {
            throw new AuthorizationException('Anda tidak memiliki akses ke sumber daya ini.');
        }

        $catatan = isset($input['catatan']) ? trim((string) $input['catatan']) : null;
        $alasan = isset($input['alasan']) ? trim((string) $input['alasan']) : null;

        if ($ke === StatusPermintaan::Ditolak) {
            if ($alasan === null || $alasan === '') {
                throw ValidationException::withMessages([
                    'alasan' => ['Alasan penolakan wajib diisi.'],
                ]);
            }
            $catatan = $alasan;
        }

        if ($ke === StatusPermintaan::Selesai) {
            if ($catatan === null || $catatan === '') {
                throw ValidationException::withMessages([
                    'catatan' => ['Catatan penyelesaian wajib diisi.'],
                ]);
            }
        }

        $developerId = $permintaan->developer_id;
        $prioritas = $permintaan->prioritas;

        if ($ke === StatusPermintaan::Disetujui) {
            $devIdInput = $input['developer_id'] ?? null;
            $prioritasInput = $input['prioritas'] ?? null;

            $errors = [];
            if (empty($devIdInput)) {
                $errors['developer_id'] = ['Developer wajib ditetapkan sebelum menyetujui.'];
            } else {
                $dev = User::query()
                    ->where('id', $devIdInput)
                    ->where('role', Role::Developer->value)
                    ->where('is_active', true)
                    ->first();
                if (! $dev) {
                    $errors['developer_id'] = ['Developer tidak valid atau tidak aktif.'];
                } else {
                    $developerId = $dev->id;
                }
            }

            $prioritasEnum = $prioritasInput instanceof Prioritas
                ? $prioritasInput
                : Prioritas::tryFrom((string) $prioritasInput);

            if (! $prioritasEnum) {
                $errors['prioritas'] = ['Prioritas wajib ditetapkan sebelum menyetujui.'];
            } else {
                $prioritas = $prioritasEnum;
            }

            if ($errors !== []) {
                throw ValidationException::withMessages($errors);
            }
        }

        return DB::transaction(function () use ($permintaan, $dari, $ke, $aktor, $catatan, $alasan, $developerId, $prioritas) {
            $permintaan->status = $ke;
            $permintaan->developer_id = $developerId;
            $permintaan->prioritas = $prioritas;

            if ($ke === StatusPermintaan::Ditolak) {
                $permintaan->alasan_penolakan = $alasan;
            }

            $permintaan->save();

            RiwayatStatus::create([
                'permintaan_id' => $permintaan->id,
                'dari_status' => $dari,
                'ke_status' => $ke,
                'diubah_oleh' => $aktor->id,
                'catatan' => $catatan !== '' ? $catatan : null,
                'created_at' => now(),
            ]);

            return $permintaan->fresh(['pemohon', 'perangkatDaerah', 'developer', 'riwayatStatus.pengubah', 'lampiran']);
        });
    }
}
