<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Affiche le formulaire de connexion
    public function showLogin()
    {
        return view('auth.login');
    }

    // Traite la connexion
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Redirection selon le rôle
            $role = strtolower(Auth::user()->role);

            return match($role) {
                'admin' => redirect()->route('admin.dashboard'),
              'formateur' => redirect()->route('formateur.dashboard'),
                'apprenant' => redirect()->route('apprenant.dashboard'),
                default => redirect('/'),
            };
        }

        return back()->withErrors([
            'email' => 'Email ou mot de passe incorrect.'
        ]);
    }

    // Déconnexion
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Déconnexion réussie !');
    }
   

    public function showSetPassword($token)
    {
        $user = User::where('password_token', $token)->firstOrFail();
        return view('auth.set-password', compact('token'));
    }

    public function storePassword(Request $request, $token)
    {
        $request->validate([
            'password' => 'required|confirmed|min:6',
        ]);

        $user = User::where('password_token', $token)->firstOrFail();

        $user->update([
            'password' => Hash::make($request->password),
            'password_token' => null,
        ]);

        return redirect('/login')->with('success', 'Mot de passe créé');
    }
 

}


