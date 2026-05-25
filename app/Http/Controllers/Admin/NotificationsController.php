<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class NotificationsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function readAll()
    {
        auth()->user()->unreadNotifications->markAsRead();

        session()->flash('success', 'Semua notifikasi telah ditandai sudah dibaca.');

        return redirect()->back();
    }
}
