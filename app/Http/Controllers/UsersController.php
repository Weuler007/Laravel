<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UsersController extends Controller
{
    /**
     * Mostra o formulário de cadastro.
     */
    public function create()
    {
        return view('startbootstrap.register');
    }

    /**
     * Valida os dados recebidos e cria uma nova conta de usuário.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            // Limites evitam entradas exageradas e mantêm os dados coerentes com a tabela.
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            // confirmed exige o campo password_confirmation no formulário.
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            // O cast "hashed" do model aplica o hash com segurança.
            'password' => $validated['password'],
            'active' => 1,
        ]);

        return redirect()->route('login')->with('success', 'Cadastro realizado com sucesso!');
    }

    /**
     * Mostra o formulário de login.
     */
    public function loginForm()
    {
        return view('startbootstrap.login');
    }

    /**
     * Autentica somente usuários ativos e regenera a sessão após o login.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt([...$credentials, 'active' => 1], $remember)) {
            $request->session()->regenerate();

            return redirect()->intended('/');
        }

        return back()
            ->withErrors(['email' => 'As credenciais informadas não conferem.'])
            ->onlyInput('email');
    }

    /**
     * Encerra a sessão autenticada e renova o token CSRF.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
