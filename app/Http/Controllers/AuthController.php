<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();
            
            if ($user->role === 'admin') {
                return redirect('/admin');
            } elseif ($user->role === 'author') {
                return redirect('/author');
            } elseif ($user->role === 'reviewer') {
                return redirect('/reviewer');
            } elseif ($user->role === 'editor') {
                return redirect('/editor');
            }

            return redirect('/');
        }

        return back()->with('error', 'Invalid email or password');
    }

   public function register(Request $request)
{
    // Validate
    $validated = $request->validate([
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8|confirmed',
        'role' => 'required|in:author,reviewer,editor',
        'affiliation' => 'required|string|max:255',
        'country' => 'required|string',
        'phone' => 'nullable|string|max:20',
    ]);

    // Create user manually
    $user = new User();
    $user->first_name = $request->first_name;
    $user->last_name = $request->last_name;
    $user->email = $request->email;
    $user->password = bcrypt($request->password); // Explicitly use bcrypt
    $user->role = $request->role;
    $user->affiliation = $request->affiliation;
    $user->country = $request->country;
    $user->phone = $request->phone;
    $user->save();

    // Login the user
    Auth::login($user);

    // Redirect based on role
    if ($user->role === 'author') {
        return redirect('/author');
    } elseif ($user->role === 'reviewer') {
        return redirect('/reviewer');
    } elseif ($user->role === 'editor') {
        return redirect('/editor');
    }

    return redirect('/');
}

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}