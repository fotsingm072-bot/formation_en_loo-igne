<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
protected function authenticated($request, $user)
{
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($user->role === 'formateur') {
        return redirect()->route('formateur.dashboard');
    } elseif ($user->role === 'apprenant') {
        return redirect()->route('apprenant.dashboard');
    }
    return redirect('/'); // fallback
}

}
