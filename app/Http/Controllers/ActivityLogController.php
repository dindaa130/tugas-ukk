<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    /**
     * Menampilkan catatan aktivitas terbaru beserta pengguna yang melakukannya.
     */
    public function index(): View
    {
        return view('admin.activity-logs.index', [
            'activityLogs' => ActivityLog::with('user')->latest('occurred_at')->get(),
        ]);
    }
}
