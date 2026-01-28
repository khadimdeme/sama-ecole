<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
    'email' => ['required', 'string', 'lowercase', 'email', 'max:150', 'unique:utilisateurs,email'],
    'password' => ['required', 'confirmed', Rules\Password::defaults()],
    'nom' => ['nullable', 'string', 'max:100'],
    'prenom' => ['nullable', 'string', 'max:100'],
]);

$utilisateur = \App\Models\Utilisateur::create([
    'email' => $request->email,
    'password_hash' => bcrypt($request->password),
    'nom' => $request->nom,
    'prenom' => $request->prenom,
]);

event(new Registered($utilisateur));

Auth::login($utilisateur);

return redirect(route('dashboard', absolute: false));
    }
}
