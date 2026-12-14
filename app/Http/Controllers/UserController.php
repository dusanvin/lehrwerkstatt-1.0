<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use DB;
use Hash;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\Enums\UserRole;


class UserController extends Controller

{
    public function index(Request $request)
    {
        $data = User::orderByRaw('CASE WHEN nachname IS NULL THEN 1 ELSE 0 END')
            ->orderBy('nachname', 'asc')
            ->orderBy('vorname', 'asc')
            ->paginate(20);

        return view('users.index', compact('data'))
            ->with('i', ($request->input('page', 1) - 1) * 20);
    }


    public function show($id)
    {
        $user = User::find($id);
        return view('users.show', compact('user'));
    }


    public function edit($id)
    {
        $user = User::findOrFail($id);

        $roles = collect(UserRole::cases())
                ->mapWithKeys(fn (UserRole $role) => [$role->value => $role->label()])
                ->all();

        $userRole = $user->role->value;

        return view('users.edit', compact('user', 'roles', 'userRole'));
    }


    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'vorname' => ['required', 'string', 'max:255'],
            'nachname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $id],
            'password' => ['nullable', 'string', 'min:12', 'confirmed'],
            'role' => ['required', Rule::enum(UserRole::class)],
        ]);

        $user = User::findOrFail($id);

        $user->vorname = $validated['vorname'];
        $user->nachname = $validated['nachname'];
        $user->email = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->role = UserRole::from($validated['role']);
        $user->save();

        if ($user->survey_data) {
            $surveyData = $user->survey_data;
            $surveyData->vorname = $validated['vorname'];
            $surveyData->nachname = $validated['nachname'];

            $user->survey_data = $surveyData;
            $user->save();
        }

        return redirect()->route('users.index')
            ->with('success', 'Informationen erfolgreich aktualisiert.');
    }


    public function destroy($id)
    {
        User::find($id)->delete();
        return redirect()->route('users.index')->with('success', 'Person erfolgreich gelöscht.');
    }

    
    // survey submit
    public function save(Request $request)
    {
        $user = Auth::user();

        $user->vorname = $request->survey['vorname'];
        $user->nachname = $request->survey['nachname'];

        $user->survey_data = $request->survey;
        
        if (!$user->is_evaluable) {
            $user->is_evaluable = true;
            $user->is_available = true;
        }

        $user->save();
    }
}
