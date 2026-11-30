<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'username' => $this->uniqueUsername($data['name']),
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'Cashier',
            'status' => 'Active',
        ]);

        Auth::login($user);

        return redirect()->route('home')->with('success', 'Your account is ready. Welcome to Counter POS.');
    }

    private function uniqueUsername(string $name): string
    {
        $base = Str::of($name)->lower()->replaceMatches('/[^a-z0-9]+/', '.')->trim('.')->value() ?: 'user';
        $username = $base;
        $suffix = 1;

        while (User::where('username', $username)->exists()) {
            $suffix++;
            $username = $base.'.'.$suffix;
        }

        return $username;
    }
}
