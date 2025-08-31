<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ---- PAGES ----
    public function showRegister()
    {
        return view('auth.register');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function home()
    {
        $user = Auth::user(); // currently logged in user
        return view('home', compact('user'));
    }

    // ---- ACTIONS ----
    public function register(Request $request)
    {
        $validated = $request->validate([
            'first_name' => ['required','string','max:255'],
            'last_name'  => ['required','string','max:255'],
            'email'      => ['required','email:rfc,dns','unique:users,email'],
            // PH format: 09xxxxxxxxx or +639xxxxxxxxx
            'phone'      => ['nullable','regex:/^(09\d{9}|\+639\d{9})$/'],
            'address'    => ['nullable','string','max:255'],
            'password'   => ['required','confirmed','min:8'],
        ]);

         $user = User::create([
            'first_name'     => $request->first_name,
            'last_name'      => $request->last_name,
            'email'          => $request->email,
            'phone'          => $request->phone,
            'region'         => $request->region,
            'city'           => $request->city,
            'barangay'       => $request->barangay,
            'password'       => Hash::make($request->password),
        ]);


        // Show alert in login page and redirect there
        return redirect()->route('login')->with('success', 'Registration successful! Please log in.');
    }

    public function login(Request $request)
{
    $request->validate([
        'email'    => ['required','email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($request->only('email','password'))) {
        $request->session()->regenerate();

        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('home');
    }

    // Send an error to trigger an alert in the login page
    return back()->withErrors(['email' => 'Invalid account'])->withInput();
}


   public function logout(Request $request)
{
    auth()->logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
}

}
