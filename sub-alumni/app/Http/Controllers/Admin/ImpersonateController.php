<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AdminImpersonateLog;
use App\Services\ImpersonateService;
use Illuminate\Http\Request;

class ImpersonateController extends Controller
{
    protected ImpersonateService $impersonateService;

    public function __construct(ImpersonateService $impersonateService)
    {
        $this->impersonateService = $impersonateService;
    }

    public function index(Request $request)
    {
        $users = User::where('is_superadmin', false)
                     ->where('id', '!=', auth()->id())
                     ->when($request->search, function ($query) use ($request) {
                         return $query->where(function ($q) use ($request) {
                             $q->where('username', 'like', "%{$request->search}%")
                               ->orWhere('email', 'like', "%{$request->search}%");
                         });
                     })
                     ->with(['admin', 'mahasiswa'])
                     ->orderBy('created_at', 'desc')
                     ->paginate(15);

        $activeSession = $this->impersonateService->getActiveSession();

        return view('app.pages.admin.impersonate.index', [
            'users' => $users,
            'activeSession' => $activeSession,
        ]);
    }

    public function start(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'reason' => 'nullable|string|max:255',
        ]);

        $targetUser = User::findOrFail($request->user_id);
        $admin = auth()->user();

        $result = $this->impersonateService->startImpersonate(
            $admin,
            $targetUser,
            $request->reason
        );

        if (!$result['success']) {
            return redirect()->back()->with('error', $result['message']);
        }

        return redirect()->route('app.home')
                        ->with('success', $result['message']);
    }

    public function stop()
    {
        if (!$this->impersonateService->isImpersonating()) {
            return redirect()->route('app.home')
                            ->with('error', 'Anda tidak sedang dalam mode impersonate');
        }

        $result = $this->impersonateService->stopImpersonate();

        if (!$result['success']) {
            return redirect()->back()->with('error', $result['message']);
        }

        return redirect()->route('app.home')
                        ->with('success', $result['message']);
    }

    public function logs(Request $request)
    {
        $logs = AdminImpersonateLog::query()
                ->when($request->admin_id, function ($query) use ($request) {
                    return $query->where('admin_id', $request->admin_id);
                })
                ->when($request->user_id, function ($query) use ($request) {
                    return $query->where('impersonated_user_id', $request->user_id);
                })
                ->when($request->date_from && $request->date_to, function ($query) use ($request) {
                    return $query->dateRange($request->date_from, $request->date_to);
                })
                ->orderBy('created_at', 'desc')
                ->with(['admin', 'impersonatedUser'])
                ->paginate(25);

        $admins = User::where('is_superadmin', true)->get();

        return view('app.pages.admin.impersonate.logs', [
            'logs' => $logs,
            'admins' => $admins,
        ]);
    }
}
