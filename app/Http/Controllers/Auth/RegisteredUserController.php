<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

use Illuminate\Validation\Rules\Password;

use Illuminate\Support\Facades\DB;

use Illuminate\Validation\Rule;


class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $role = $request->input('role');

        $emailRules = ['required', 'string', 'email:rfc,dns', 'max:255'];
        if ($role === 'Stud') {
            $emailRules[] = 'regex:/^.+@(student.uni-augsburg|uni-a)\.de$/';
        }

        $validated = $request->validate([
            'role' => ['required', 'string', Rule::in(['Lehr', 'Stud'])],
            'email' => $emailRules,
            'password' => [
                'required',
                'confirmed',
                Password::min(10)
                    ->numbers()
                    ->symbols()
                    ->mixedCase()
                    ->letters(),
            ],
            // 'user_agreement' => 'accepted',
            'privacy_statement' => ['accepted'],
        ]);

        User::where('email', $validated['email'])
            ->whereNull('email_verified_at')
            ->delete();

        $user = User::create([
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            // 'nutzungsbedingungen' => true,
            'datenschutz' => true,
        ]);

        $user->assignRole($validated['role']);

        event(new Registered($user));

        Auth::login($user);

        // Integration last_login_at
        $user->timestamps = false;
        $user->last_login_at = now();
        $user->save();

        return redirect(RouteServiceProvider::HOME);
    }
}
