<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    // Colonnes autorisées pour le mass assignment
    protected $fillable = [
        'user_id',
        'type',
        'message',
        'is_read',
    ];

    // Relation vers l'utilisateur
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scope pour récupérer les notifications non lues
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }
    public function notifications()
{
    return $this->hasMany(\App\Models\Notification::class);
}

}
