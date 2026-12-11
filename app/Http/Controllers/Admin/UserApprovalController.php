<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserApprovalController extends Controller
{
    /**
     * Menampilkan akun yang perlu diproses dan akun yang sudah disetujui.
     */
    public function index(Request $request): View
    {
        $users = User::where('role', 'user')
            ->whereIn('approval_status', ['pending', 'rejected'])
            ->latest()
            ->get();

        $approvedUsers = User::where('role', 'user')
            ->where('approval_status', 'approved')
            ->latest()
            ->get();

        return view('admin.users.index', compact('users', 'approvedUsers'));
    }

    /**
     * Menyetujui akun peminjam dan mencatat tindakan admin.
     */
    public function approve(Request $request, User $user): RedirectResponse
    {
        abort_if($user->isAdmin(), 403);

        $user->update(['approval_status' => 'approved']);
        ActivityLog::record('Akun disetujui', $user->name, $request->user());

        return back()->with('success', 'Akun '.$user->name.' telah disetujui.');
    }

    /**
     * Menolak pendaftaran peminjam dan mencatat tindakan admin.
     */
    public function reject(Request $request, User $user): RedirectResponse
    {
        abort_if($user->isAdmin(), 403);

        $user->update(['approval_status' => 'rejected']);
        ActivityLog::record('Pendaftaran ditolak', $user->name, $request->user());

        return back()->with('success', 'Pendaftaran '.$user->name.' telah ditolak.');
    }
}
