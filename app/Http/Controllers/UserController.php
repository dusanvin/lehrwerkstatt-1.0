<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use Spatie\Permission\Models\Role;
use DB;
use Hash;
use Illuminate\Support\Arr;

use Illuminate\Support\Facades\Auth;

class UserController extends Controller

{
    // Verwaltung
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
        $user = User::find($id);
        $roles = Role::pluck('name', 'name')->all();
        $userRole = $user->roles->pluck('name', 'name')->all();

        return view('users.edit', compact('user', 'roles', 'userRole'));
    }


// wenn admin einen user editiert und submittet
public function update(Request $request, $id)
{
    $validated = $request->validate([
        'vorname' => ['required', 'string', 'max:255'],
        'nachname' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $id],
        'password' => ['nullable', 'same:confirm-password'],
        'roles' => ['required', 'array', 'min:1'],
        'roles.0' => ['required'],  // check ['roles' => [null]]
    ]);

    $user = User::findOrFail($id);

    $user->vorname = $validated['vorname'];
    $user->nachname = $validated['nachname'];
    $user->email = $validated['email'];

    if (!empty($validated['password'])) {
        $user->password = Hash::make($validated['password']);
    }

    // Nutzer soll genau eine Rolle haben (ID als int für Spatie v6)
    $roleValue = $request->input('roles')[0];
    $roleForSpatie = is_numeric($roleValue) ? (int) $roleValue : $roleValue;

    $user->role = $roleForSpatie;
    $user->syncRoles([$roleForSpatie]);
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

    
    // wenn man den survey submittet
    public function save(Request $request)
    {
        $user = Auth::user();

        $user->vorname = $request->survey['vorname'];
        // unset($request->survey['vorname']);
        $user->nachname = $request->survey['nachname'];
        // unset($request->survey['nachname']);
        $user->survey_data = $request->survey;

        
        if (!$user->is_evaluable) {
            $user->is_evaluable = true;
            $user->is_available = true;
        }

        $user->save();
    }
}
