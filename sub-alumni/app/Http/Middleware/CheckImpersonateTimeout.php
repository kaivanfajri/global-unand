<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\ImpersonateService;
use Symfony\Component\HttpFoundation\Response;

class CheckImpersonateTimeout
{
    protected ImpersonateService $impersonateService;

    public function __construct(ImpersonateService $impersonateService)
    {
        $this->impersonateService = $impersonateService;
    }

    public function handle(Request $request, Closure $next): Response
    {
        if (session()->has('impersonate_original_user_id')) {
            $startedAt = session('impersonate_started_at');
            $elapsedMinutes = (now()->timestamp - $startedAt) / 60;

            if ($elapsedMinutes > ImpersonateService::IMPERSONATE_TIMEOUT_MINUTES) {
                $this->impersonateService->stopImpersonate();
                
                return redirect()->route('app.home')
                                ->with('warning', 'Session impersonate telah berakhir karena timeout (melebihi 2 jam).');
            }
        }

        return $next($request);
    }
}
