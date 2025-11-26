<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginUserRequest;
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

    public function store(LoginUserRequest $request)
    {
        $attributes = $request->validated();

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
