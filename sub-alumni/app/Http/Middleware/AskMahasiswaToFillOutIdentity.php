<?php

namespace App\Http\Middleware;

use App\Models\Mahasiswa;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AskMahasiswaToFillOutIdentity
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if (session()->has('impersonate_original_user_id')) {
            return $next($request);
        }

        if (!$user->mahasiswa_id) return $next($request);

        $mahasiswa = Mahasiswa::where('id', $user->mahasiswa_id)
            ->where('verified', true)
            ->first();

        if ($mahasiswa) return $next($request);

        return redirect()->route('app.verify')->with('error', "Mohon lengkapi datadiri terlebih dahulu!");
    }
}
