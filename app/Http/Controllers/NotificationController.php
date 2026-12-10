<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $user = Auth::guard('web')->user();
        $notifications = Notification::where('user_id', $user->id)
            ->latest()
            ->paginate(20);

        return view('notifications.index', compact('notifications'));
    }

    public function markRead($id)
    {
        $user = Auth::guard('web')->user();
        Notification::where('user_id', $user->id)->where('id', $id)->update(['is_read' => true]);
        return back();
    }

    public function markAllRead()
    {
        $user = Auth::guard('web')->user();
        Notification::where('user_id', $user->id)->update(['is_read' => true]);
        return back()->with('success', 'Semua notifikasi ditandai terbaca.');
    }
}