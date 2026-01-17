<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'sender_id',
        'receiver_id',
        'sender_type',
        'receiver_type',
        'message',
        'lu',
    ];

    // 🔹 Relation avec l'utilisateur
    public function sender() {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver() {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    // 🔹 Scope pour les messages non lus
    public function scopeUnread($query) {
        return $query->where('lu', 0);
    }

    // 🔹 Scope pour récupérer les messages d'un utilisateur
    public function scopeForUser($query, $user) {
        return $query->where(function($q) use ($user){
            $q->where('sender_id', $user->id)
              ->orWhere('receiver_id', $user->id);
        });
    }
}
