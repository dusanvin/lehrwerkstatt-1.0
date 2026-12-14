<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use DB;
use Hash;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rule;
use App\Enums\UserRole;


class ProfileController extends Controller
{

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $user = User::find($id);
        if (isset($user->survey_data->faecher))
            $user->survey_data->faecher = implode(', ', $user->survey_data->faecher);
        if (isset($user->survey_data->landkreise))
            $user->survey_data->landkreise = implode(', ', $user->survey_data->landkreise);
        if (isset($user->survey_data->verkehrsmittel))
            $user->survey_data->verkehrsmittel = implode(', ', $user->survey_data->verkehrsmittel);
        if (isset($user->survey_data->praktika))
            $user->survey_data->praktika = implode(', ', $user->survey_data->praktika);
        if (isset($user->survey_data->freue_auf))
            $user->survey_data->freue_auf = implode(', ', $user->survey_data->freue_auf);
        if (!$user->survey_data) {
            $this->edit();
        } else {
            return view('profile.details', compact('user'));
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        $role = $user->role;

        $attention = '';

        if ($role === UserRole::Lehr || $role === UserRole::Stud) {
            if ($user->survey_data->bestaetigung ?? false) {
                $attention = 'Die Bewerbung für den aktuellen Jahrgang '.config('site_vars.jahrgang').' liegt uns vor. Sie können Angaben korrigieren, während Sie das Formular durchgehen. Bitte beachten Sie, dass Pflichtfelder weiterhin ausgefüllt sein und Änderungen anschließend bestätigt werden müssen, bevor diese wirksam werden können.';
            } else {
                $attention = 'Zum aktuellen Jahrgang '.config('site_vars.jahrgang').' liegt uns keine vollständige Bewerbung vor. Bitte füllen Sie das Bewerbungsformular vollständig aus und klicken Sie am Ende auf "Abschließen", um am Bewerbungsverfahren '.config('site_vars.jahrgang').' teilzunehmen. <br> <br> Falls Sie das Formular bereits ausgefüllt haben, ist ein Großteil Ihrer Daten noch gespeichert. Bitte ergänzen Sie die fehlenden Daten und Haken und klicken Sie auf "Abschließen", um das Formular erneut einzureichen.';
            }
        } elseif ($role === UserRole::Mod) {
            if (!isset($user->survey_data)) {
                $attention = 'Bitte vervollständigen Sie die Daten.';
            } elseif (!isset($user->survey_data->schulart)) {
                $attention = 'Bitte vervollständigen Sie die Daten und geben eine Schulart an.';
            } else {
                $attention = 'Hier können Sie Ihre Daten korrigieren.';
            }
        } elseif ($role === UserRole::Admin) {
            $attention = $user->survey_data ? 'Hier können Sie Ihre Daten korrigieren.' : 'Bitte vervollständigen Sie die Daten.';
        }

        return view('survey.edit', [
            'role' => $role,
            'attention' => $attention,
            'user' => $user,
        ]);
    }

    public function account()
    {
        return view('profile.account', ['user' => auth()->user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $this->validate($request, [
            'email' => [
                'required',
                'email:rfc,dns',
                'max:254',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => [
                'nullable', 
                'confirmed', 
                Password::min(10)
                    ->numbers()
                    ->symbols()
                    ->mixedCase()
                    ->letters(),
            ],
            'opt_out' => ['nullable', 'boolean'],
        ]);

        if ($request->input('email') != $user->email) {
            if ($user->role === UserRole::Stud) {
                $this->validate($request, [
                    'email' => ['regex:/^.+@(student.uni-augsburg|uni-a)\.de$/', 'max:254']
                ]);
            }
            $user->email_verified_at = null;
            $user->email = $request->input('email');
            $user->save();
            $user->sendEmailVerificationNotification();
        }

        if ($request->filled('password')) {
            $user->password = Hash::make($request->input('password'));
        }

        if ($request->boolean('opt_out')) {
            $user->is_evaluable = 0;
            $user->excludeFromMatching();
        }

        $user->save();

        session()->flash('success', 'true');
        return redirect()->route('profile.account');
    }

    public function matchings()
    {
        $user = auth()->user();
        
        foreach ($user->matchable as $m) {
            if (isset($m->survey_data->faecher))
                $m->survey_data->faecher = implode(', ', $m->survey_data->faecher);
            if (isset($m->survey_data->landkreise))
                $m->survey_data->landkreise = implode(', ', $m->survey_data->landkreise);
            if (isset($m->survey_data->verkehrsmittel))
                $m->survey_data->verkehrsmittel = implode(', ', $m->survey_data->verkehrsmittel);
        }

        return view('profile.matchings', compact('user'));
    }

}
