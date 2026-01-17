<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    // Liste des messages pour l'utilisateur connecté
    public function index()
    {
        $user = Auth::user();
        $messages = Message::forUser($user)->latest()->get();

        return view('messages.index', compact('messages'));
    }

    // Envoyer un message
    public function store(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'required|string',
        ]);

        Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'message' => $request->message,
            'lu' => 0,
        ]);

        return redirect()->back()->with('success', 'Message envoyé !');
    }

    // Marquer comme lu
    public function markAsRead(Message $message)
    {
        if ($message->receiver_id === Auth::id()) {
            $message->update(['lu' => 1]);
        }

        return redirect()->back();
    }
}
