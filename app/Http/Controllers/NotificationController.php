<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Controller ini bertugas mengelola pemberitahuan (notifikasi) untuk pengguna yang sedang login.
 * Memungkinkan pengguna untuk melihat daftar notifikasi dan menandainya sebagai sudah dibaca.
 */
class NotificationController extends Controller
{
    /**
     * Menampilkan halaman daftar semua notifikasi milik pengguna saat ini.
     */
    public function index()
    {
        $notifications = Auth::user()->notifications()->paginate(15);
        return view('notifications.index', compact('notifications'));
    }

    /**
     * Menandai satu notifikasi spesifik sebagai sudah dibaca dan mengarahkan pengguna ke halaman terkait (misal: halaman pesanan).
     */
    public function read($id)
    {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        $targetUrl = $notification->data['url'] ?? route('orders.index');
        return redirect($targetUrl);
    }

    /**
     * Menandai semua notifikasi pengguna yang belum dibaca menjadi sudah dibaca secara sekaligus.
     */
    public function markAllRead()
    {
        Auth::user()->unreadNotifications->markAsRead();
        return back()->with('success', 'Semua notifikasi telah ditandai sebagai dibaca.');
    }
}
