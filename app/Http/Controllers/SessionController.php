<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class SessionController extends Controller
{
    public function create()
    {
        return view('tasks.login');
    }

    public function store()
    {
        $attributes = request()->validate([
    'email' => ['required', 'email', 'exists:users,email'],
    'password' => ['required', 'min:4']
], [
    'email.exists' => 'This email is not registered',
]);


        if (!Auth::attempt($attributes)) {
            return back()->withErrors([
                'password' => 'Incorrect password',
            ]);
        }

        request()->session()->regenerate();

        return redirect('/tasks');
    }

    public function destroy()
    {
        Auth::logout();

        return redirect('/');
    }
}
