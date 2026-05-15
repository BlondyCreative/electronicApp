<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Muestra el formulario de login.
     */
    public function showLoginForm()
    {
        return view('products.login');
    }

    /**
     * Muestra el formulario de registro.
     */
    public function showSignupForm()
    {
        return view('products.signup');
    }

    /**
     * Maneja el registro de un nuevo usuario.
     */
    public function signup(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // Redirigimos al login para que el usuario ingrese sus credenciales manualmente
        return redirect()->route('products.login')
            ->with('success', 'Cuenta creada con éxito. Por favor, inicia sesión.');
    }

    /**
     * Maneja la autenticación del usuario.
     */
    public function login(Request $request)
    {
        // Validamos solo email y password (el 'name' no es necesario para Auth::attempt)
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();

            // Redirigir dinámicamente a tu App de React pasando el email por la URL
            // Esto quita el error de "Sesión no detectada" en el Dashboard
                    return redirect()->route('products.index');
        }

        // Si falla, volvemos atrás con error y manteniendo el email escrito
        return back()->withErrors([
            'email' => 'Las credenciales no coinciden con nuestros registros.',
        ])->onlyInput('email');
    }

    /**
     * Maneja el cierre de sesión.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('products.login');
    }
}
