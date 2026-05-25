<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\ParentNotification;

class NotifikasiController extends Controller
{
    public function index()
    {
        $notifications = ParentNotification::where(function ($q) {
            $q->where('user_id', auth()->id())->orWhereNull('user_id');
        })
            ->latest()
            ->paginate(20);

        return view('parent.notifikasi.index', compact('notifications'));
    }

    public function markRead($id)
    {
        $notif = ParentNotification::where('id', $id)
            ->where(function ($q) {
                $q->where('user_id', auth()->id())->orWhereNull('user_id');
            })
            ->firstOrFail();

        $notif->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }

    public function unreadCount()
    {
        $count = ParentNotification::where(function ($q) {
            $q->where('user_id', auth()->id())->orWhereNull('user_id');
        })
            ->where('is_read', false)
            ->count();

        return response()->json(['count' => $count]);
    }
}
