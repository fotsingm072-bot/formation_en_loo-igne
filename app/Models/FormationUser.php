<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class FormationUser extends Pivot
{
    protected $table = 'formation_user';

    protected $fillable = [
        'formation_id', 'user_id', 'is_paid', 'payment_date', 'progress'
    ];
    // Dans app/Models/Formation.php

public function apprenants()
{
    return $this->belongsToMany(User::class, 'formation_user')
                ->where('users.role', 'apprenant')
                ->withPivot('date_inscription', 'statut')
                ->withTimestamps();
}
}
