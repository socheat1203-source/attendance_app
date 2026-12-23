<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // បង្ហាញទំព័រ Login
    public function showLogin()
    {
        return view('auth.login');
    }

    // ពិនិត្យ ឈ្មោះអ្នកប្រើ + អ៊ីមែល + ពាក្យសម្ងាត់ (ត្រូវត្រូវគ្នាទាំង 3)
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string|max:50',
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Auth::attempt() ស្វែងរកអ្នកប្រើដែល username និង email ត្រូវគ្នា ហើយប្រៀបធៀប Password ដែលបាន hash
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate(); // បង្កើត Session ថ្មី (សុវត្ថិភាព)

            return redirect()->intended(route('dashboard'));
        }

        // Login បរាជ័យ → ត្រឡប់ទៅវិញ ជាមួយសារកំហុស (មិនប្រាប់ថាខុសត្រង់ណា ដើម្បីសុវត្ថិភាព)
        return back()
            ->withErrors(['username' => 'ឈ្មោះអ្នកប្រើ អ៊ីមែល ឬពាក្យសម្ងាត់មិនត្រឹមត្រូវ។'])
            ->onlyInput('username', 'email');
    }

    // ចាកចេញ
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
