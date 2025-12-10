<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// use Hash;
// use Session;
use App\Models\User;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

 

class CustomAuthController extends Controller
{

    public function index()
    {
        
        return view('login');
    }  
      

  
public function customLogin(Request $request)
{
    // 1. Validate user input
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ], [
        'email.required' => 'Email is required',
        'email.email' => 'Please enter a valid email address',
        'password.required' => 'Password is required',
    ]);

    // 2. Get only the email and password
    $credentials = $request->only('email', 'password');

    // 3. Attempt login using Laravel Auth
    if (Auth::attempt($credentials)) {
        // 4. Regenerate session to prevent fixation attacks
        $request->session()->regenerate();

        // 5. Get logged-in user
        $user = Auth::user();

        return redirect()->intended('/')->with('success', 'Logged in successfully!');
    }

    // 7. If login fails
    return back()->withErrors([
        'email' => 'Invalid email or password.',
    ])->onlyInput('email');
}


    public function registration()
    {
        return view('register');
    }
      

    public function customRegistration(Request $request)
    {  
        $request->validate([
            'name' => 'required|min:5|max:30',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
            'confirm_password' => 'required|min:8',
        ],
        [
            'name.required' => 'Username is required',
            'email.required' => 'Email is required',
            'password.required' => 'Password is required',
            'confirm_password.required' => 'Confrim Password is required',
        ]
    );
           
        $data = $request->all();
        $check = $this->create($data);
         
        return redirect("login")->withSuccess('You have signed-in');
    }


    public function create(array $data)
    {
      return User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'password' => Hash::make($data['password']),
        'confirm_password' => Hash::make($data['confirm_password'])
      ]);
    }    
    

    public function dashboard()
    {
        if(Auth::check()){
            return view('/');
        }
  
        return redirect("login")->withSuccess('You are not allowed to access');
    }
    

    public function signOut() {
        Session::flush();
        Auth::logout();
  
        return Redirect('login');
    }
}
