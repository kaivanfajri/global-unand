@php
    $impersonateToken = session('impersonate_token');
    $isImpersonating = session()->has('impersonate_original_user_id');
    $activeSession = null;
    
    if ($impersonateToken) {
        $activeSession = \App\Models\AdminImpersonateLog::byToken($impersonateToken)->with('impersonatedUser', 'admin')->first();
    }
@endphp

@if($isImpersonating && $activeSession)
<div class="impersonate-banner alert alert-warning mb-0 rounded-0 py-2" style="position: sticky; top: 0; z-index: 1050;">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <i class="fa fa-user-secret fa-lg me-2"></i>
                <strong>Mode Penyamaran Aktif</strong>
                <span class="mx-2">|</span>
                Anda sedang melihat aplikasi sebagai 
                <strong>{{ $activeSession->impersonatedUser->username ?? 'Unknown' }}</strong>
                @if($activeSession->impersonatedUser)
                    ({{ $activeSession->impersonatedUser->roles ?? '-' }})
                @endif
            </div>
            <div>
                <form action="{{ route('app.admin.impersonate.stop') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-danger">
                        <i class="fa fa-sign-out"></i> Kembali ke Admin
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif
