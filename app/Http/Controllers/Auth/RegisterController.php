<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    // Mostrar o formulário
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    // Processar o registo
    public function register(Request $request)
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'between:3,20', 'regex:/^[A-Za-z0-9_.]+$/', 'unique:users,username'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'between:8,64', 'regex:/^(?=.*[A-Za-z])(?=.*\d).+$/', 'confirmed'],
        ]);

        $username = trim($validated['username']);
        $email = Str::lower(trim($validated['email']));

        // Criação do Utilizador
        $user = User::create([
            'username' => $username,
            'email' => $email,
            'password' => Hash::make($validated['password']),
            'created_at' => now(),
            'is_active' => true,
        ]);

        // Login automático e redirecionamento
        Auth::login($user);

        return redirect('/')->with('success', 'Conta criada com sucesso!');
    }
}