<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActionFormateur extends Model
{
    protected $fillable = ['formateur_id', 'action', 'details'];

    public function formateur()
    {
        return $this->belongsTo(User::class, 'formateur_id');
    }
}
