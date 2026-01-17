<?php

use Illuminate\Support\Facades\Auth;

if (!function_exists('user_role')) {
    function user_role()
    {
        return Auth::check() ? Auth::user()->role : null;
    }
}

if (!function_exists('is_admin')) {
    function is_admin()
    {
        return user_role() === 'admin';
    }
}

if (!function_exists('is_formateur')) {
    function is_formateur()
    {
        return user_role() === 'formateur';
    }
}

if (!function_exists('is_apprenant')) {
    function is_apprenant()
    {
        return user_role() === 'apprenant';
    }
}
