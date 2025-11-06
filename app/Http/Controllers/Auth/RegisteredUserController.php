<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail; 
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use App\Mail\WelcomeEmail; 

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
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Tentukan role berdasarkan email
        $role = str_contains($request->email, 'admin') ? 'admin' : 'user';

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $role, // Set role
        ]);

        event(new Registered($user));

        Auth::login($user);

        // KIRIM EMAIL SELAMAT DATANG
        try {
            Mail::to($user->email)->send(new WelcomeEmail($user));
            
            // Optional: tambahkan flash message
            session()->flash('success', 'Registration successful! Welcome email has been sent to your inbox.');
            
        } catch (\Exception $e) {
            // Log error tapi tetap lanjutkan proses registrasi
            \Log::error('Failed to send welcome email: ' . $e->getMessage());
            
            session()->flash('warning', 'Registration successful! However, we could not send the welcome email.');
        }

        return redirect(route('dashboard', absolute: false));
    }
}