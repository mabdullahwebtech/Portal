<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Auth;

class AuthController extends Controller
{
    
    public function showRegistrationForm($referralCode = null)
{
    $referral_id = null;

    if ($referralCode) {
        $referral_id = base64_decode($referralCode);
    }

    return view('auth.register', compact('referral_id'));
}


    
    // Register user
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|in:user,admin', // Ensure role is either user or admin
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'pm',
            'manager_id' => 21,
            'status' => 1,
             'referral_id' => $request->referral_id, 
             
        ]);
        
      

        Auth::login($user);

        // Redirect based on role
        return redirect()->route($user->role . '.dashboard'); // Redirect to user or admin dashboard
    }

    // Login user
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            return redirect()->route(auth()->user()->role . '.dashboard'); // Redirect based on role
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function logout(Request $request)
    {
        // Log out the user
        Auth::logout();

        // Redirect to the desired page (e.g., homepage or login page)
        return redirect('/login');
    }


  public function welcome(){
        return redirect()->route('login');
    }


}
