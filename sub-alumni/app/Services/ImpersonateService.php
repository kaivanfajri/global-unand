<?php

namespace App\Services;

use App\Models\User;
use App\Models\AdminImpersonateLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Exception;

class ImpersonateService
{
    const IMPERSONATE_TIMEOUT_MINUTES = 120;
    const TOKEN_LENGTH = 64;

    public function startImpersonate(User $admin, User $targetUser, string $reason = null): array
    {
        try {
            if (!$this->canImpersonate($admin, $targetUser)) {
                throw new Exception('Admin tidak memiliki izin untuk menyamar sebagai user ini');
            }

            $existingLog = AdminImpersonateLog::where('admin_id', $admin->id)
                ->whereNull('ended_at')
                ->where('action', 'started')
                ->first();

            if ($existingLog) {
                throw new Exception('Admin sudah memiliki session impersonate yang aktif');
            }

            $token = $this->generateSecureToken();

            $log = DB::transaction(function () use ($admin, $targetUser, $token, $reason) {
                $userAgent = Str::limit(request()->userAgent(), 255, '');

                $log = AdminImpersonateLog::create([
                    'admin_id' => $admin->id,
                    'impersonated_user_id' => $targetUser->id,
                    'impersonate_token' => $token,
                    'action' => 'started',
                    'result' => 'success',
                    'started_at' => now(),
                    'ip_address' => request()->ip(),
                    'user_agent' => $userAgent,
                    'reason' => $reason,
                ]);

                session([
                    'impersonate_original_user_id' => $admin->id,
                    'impersonate_token' => $token,
                    'impersonate_started_at' => now()->timestamp,
                ]);

                return $log;
            });

            auth()->login($targetUser);

            Log::channel('daily')->info('Impersonate session started', [
                'admin_id' => $admin->id,
                'target_user_id' => $targetUser->id,
                'log_id' => $log->id,
            ]);

            return [
                'success' => true,
                'message' => "Berhasil menyamar sebagai {$targetUser->username}",
                'log_id' => $log->id,
            ];

        } catch (Exception $e) {
            $this->logImpersonateError($admin, $targetUser, $e);
            
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    public function stopImpersonate(): array
    {
        try {
            $token = session('impersonate_token');
            $originalAdminId = session('impersonate_original_user_id');

            if (!$token || !$originalAdminId) {
                throw new Exception('Session impersonate tidak valid');
            }

            $log = AdminImpersonateLog::byToken($token)->first();

            if (!$log) {
                throw new Exception('Log impersonate tidak ditemukan');
            }

            $duration = $log->started_at->diffInMinutes(now());

            DB::transaction(function () use ($log, $duration) {
                $log->update([
                    'action' => 'ended',
                    'ended_at' => now(),
                    'duration_minutes' => $duration,
                ]);
            });

            $admin = User::find($originalAdminId);

            session()->forget([
                'impersonate_original_user_id',
                'impersonate_token',
                'impersonate_started_at',
            ]);

            auth()->login($admin);

            Log::channel('daily')->info('Impersonate session ended', [
                'admin_id' => $originalAdminId,
                'impersonated_user_id' => $log->impersonated_user_id,
                'duration_minutes' => $duration,
            ]);

            return [
                'success' => true,
                'message' => 'Berhasil kembali ke akun admin',
                'duration' => $duration,
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    public function canImpersonate(User $admin, User $targetUser): bool
    {
        if (!$admin->is_superadmin) {
            return false;
        }

        if ($admin->id === $targetUser->id) {
            return false;
        }

        if ($targetUser->is_superadmin) {
            return false;
        }

        return true;
    }

    private function generateSecureToken(): string
    {
        return hash('sha256', Str::random(self::TOKEN_LENGTH) . now()->timestamp);
    }

    private function logImpersonateError(User $admin, User $targetUser, Exception $e): void
    {
        AdminImpersonateLog::create([
            'admin_id' => $admin->id,
            'impersonated_user_id' => $targetUser->id,
            'impersonate_token' => $this->generateSecureToken(),
            'action' => 'error',
            'result' => 'failed_authorization',
            'started_at' => now(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'error_message' => $e->getMessage(),
        ]);
    }

    public function timeoutExpiredSessions(): int
    {
        $expired = AdminImpersonateLog::where('action', '=', 'started')
            ->whereNull('ended_at')
            ->where('started_at', '<', now()->subMinutes(self::IMPERSONATE_TIMEOUT_MINUTES))
            ->get();

        $count = 0;
        foreach ($expired as $log) {
            $log->update([
                'action' => 'timeout',
                'result' => 'timeout',
                'ended_at' => now(),
                'duration_minutes' => $log->started_at->diffInMinutes(now()),
            ]);
            $count++;
        }

        return $count;
    }

    public function getActiveSession(): ?AdminImpersonateLog
    {
        $token = session('impersonate_token');
        
        if (!$token) {
            return null;
        }

        return AdminImpersonateLog::byToken($token)->first();
    }

    public function isImpersonating(): bool
    {
        return session()->has('impersonate_original_user_id');
    }
}
