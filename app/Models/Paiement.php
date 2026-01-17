<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    use HasFactory;

   
    protected $fillable = [
        'user_id',
        'formation_id',
        'amount',
        'method',
        'status',
        'transaction_id',
        'paid_at',
    ];

    // 🔹 Relation avec l’apprenant
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 🔹 Relation avec la formation
    public function formation()
    {
        return $this->belongsTo(Formation::class);
    }
}
