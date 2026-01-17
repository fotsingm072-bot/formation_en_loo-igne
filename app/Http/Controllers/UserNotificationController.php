<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserNotificationController extends Controller
{
    public function index()
    {
        $notifications = Auth::user()->notifications()->latest()->get();
        return view('notifications.index', compact('notifications'));
    }

    public function markRead(Request $request)
    {
        $user = Auth::user();
        $user->notifications()->where('is_read', false)->update(['is_read' => true]);
        return back()->with('success', 'Toutes les notifications ont été marquées comme lues.');
    }
}

