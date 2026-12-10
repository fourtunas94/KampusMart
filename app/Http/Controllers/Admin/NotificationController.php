<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $adminId = Auth::guard('admin')->id();
        $notifications = Notification::where('admin_id', $adminId)
            ->latest()
            ->paginate(20);

        return view('admin.notifications.index', compact('notifications'));
    }

    public function markRead($id)
    {
        Notification::where('admin_id', Auth::guard('admin')->id())
            ->whereKey($id)
            ->update(['is_read' => true]);

        return back();
    }

    public function markAllRead()
    {
        Notification::where('admin_id', Auth::guard('admin')->id())
            ->update(['is_read' => true]);

        return back()->with('success', 'Semua notifikasi ditandai terbaca.');
    }
}
