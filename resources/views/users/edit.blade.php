@extends('layouts.app')

@push('styles')
<style type="text/css">
    [type="text"], [type="email"], select, [type="password"] {
        border-width: 0 !important;
    }
    [type="text"]:focus, [type="email"]:focus, select:focus, [type="password"]:focus {
        border-width: 0 !important;
        border-color: white !important;
        --tw-ring-color: white !important;
        border-bottom-color: black !important;
    }

    @unlessrole('Admin')
    option[value="Admin"] {
        display: none;
    }
    @endunlessrole
</style>
@endpush

@section('content')
    <div class="flex flex-col md:flex-row min-h-screen mx-5 mt-10 mb-10 gap-4">
        <!-- Nav -->
        <div class="shrink-0">
            @include('layouts.navigation')
        </div>

        <div class="flex-1 min-w-0 px-8 py-8 text-gray-700 bg-white rounded-lg shadow border border-gray-200">
            <div class="bg-white overflow-hidden sm:rounded-lg mb-4">
                <!-- Navbar für Admin -->
                @include('layouts.admin_navigation_users')

                <div class="px-4 py-5 sm:px-6">
                    <h2 class="text-lg leading-6 font-medium text-gray-900">
                        Personen - Informationen bearbeiten
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Bearbeiten Sie die Informationen einer Personen. Die Daten sind für <strong>Moderierende</strong> und <strong>Administrierende</strong> einseh- und bearbeitbar.
                    </p>
                </div>

                <div class="min-width-full block">
                    @if ($message = Session::get('success'))
                        <div class="alert alert-success mb-4 px-4 py-3 rounded bg-green-100 text-green-800">
                            <p>{{ $message }}</p>
                        </div>
                    @endif

                    <div>
                        <!-- Fehlerbehandlung -->
                        @if (count($errors) > 0)
                            <div class="alert alert-danger mb-4">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li class="text-white px-6 py-4 border-0 rounded relative mb-4 bg-red-500">
                                            <span class="text-xl inline-block mr-2 align-middle">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                    <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z" />
                                                </svg>
                                            </span>
                                            <span class="inline-block align-middle">
                                                {{ $error }}
                                            </span>
                                            <button type="button" class="absolute bg-transparent text-2xl font-semibold leading-none right-0 top-0 mt-4 mr-6 outline-none focus:outline-none">
                                                <span>×</span>
                                            </button>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <!-- Fehlerbehandlung -->

                        <!-- Informationsanzeige sowie -bearbeitung -->
                        <form action="{{ route('users.update', $user->id) }}" method="POST">
                            @csrf
                            @method('PATCH')

                            <div>
                                <dl>
                                    <div class="px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                                        <dt class="text-sm font-medium text-gray-500 py-2">
                                            Bearbeiten Sie den <strong>Vornamen</strong> der Person
                                        </dt>
                                        <dd class="mt-1 text-sm text-gray-700 hover:text-gray-900 sm:mt-0 sm:col-span-2 flex items-center border-b-2 border-gray-200 transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 text-gray-500 hover:text-gray-800 transition-colors" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                                                <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" />
                                            </svg>
                                            <input
                                                type="text"
                                                name="vorname"
                                                value="{{ old('vorname', $user->vorname) }}"
                                                placeholder="Vorname"
                                                class="w-full px-2 py-2 ml-2 text-gray-900 placeholder-gray-400 bg-transparent border-b-2 border-gray-200 focus:outline-none focus:text-gray-900 transition ease-in-out duration-300"
                                            >
                                        </dd>
                                    </div>

                                    <div class="px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                                        <dt class="text-sm font-medium text-gray-500 py-2">
                                            Bearbeiten Sie den <strong>Nachnamen</strong> der Person
                                        </dt>
                                        <dd class="mt-1 text-sm text-gray-700 hover:text-gray-900 sm:mt-0 sm:col-span-2 flex items-center border-b-2 border-gray-200 transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 text-gray-500 hover:text-gray-800 transition-colors" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                                                <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" />
                                            </svg>
                                            <input
                                                type="text"
                                                name="nachname"
                                                value="{{ old('nachname', $user->nachname) }}"
                                                placeholder="Nachname"
                                                class="w-full px-2 py-2 ml-2 text-gray-900 placeholder-gray-400 bg-transparent border-b-2 border-gray-200 focus:outline-none focus:text-gray-900 transition ease-in-out duration-300"
                                            >
                                        </dd>
                                    </div>

                                    <div class="px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                                        <dt class="text-sm font-medium text-gray-500 py-2">
                                            Bearbeiten Sie die <strong>E-Mail-Adresse</strong> der Person
                                        </dt>
                                        <dd class="mt-1 text-sm text-gray-700 hover:text-gray-900 sm:mt-0 sm:col-span-2 flex items-center border-b-2 border-gray-200 transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 text-gray-500 hover:text-gray-800 transition-colors" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                                                <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" />
                                            </svg>
                                            <input
                                                type="email"
                                                name="email"
                                                value="{{ old('email', $user->email) }}"
                                                placeholder="Email"
                                                class="w-full px-2 py-2 ml-2 text-gray-900 placeholder-gray-400 bg-transparent border-b-2 border-gray-200 focus:outline-none focus:text-gray-900 transition ease-in-out duration-300"
                                            >
                                        </dd>
                                    </div>

                                    <div class="px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                                        <dt class="text-sm font-medium text-gray-500 py-2">
                                            Vergeben Sie ein neues <strong>Passwort</strong> für die Person
                                        </dt>
                                        <dd class="mt-1 text-sm text-gray-700 hover:text-gray-900 sm:mt-0 sm:col-span-2 flex items-center border-b-2 border-gray-200 transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 text-gray-500 hover:text-gray-800 transition-colors" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                                                <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" />
                                            </svg>
                                            <input
                                                type="password"
                                                name="password"
                                                placeholder="Passwort"
                                                class="w-full px-2 py-2 ml-2 text-gray-900 placeholder-gray-400 bg-transparent border-b-2 border-gray-200 focus:outline-none focus:text-gray-900 transition ease-in-out duration-300"
                                            >
                                        </dd>
                                    </div>

                                    <div class="px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                                        <dt class="text-sm font-medium text-gray-500 py-2">
                                            <strong>Bestätigen</strong> Sie das <strong>neue Passwort</strong> der Person
                                        </dt>
                                        <dd class="mt-1 text-sm text-gray-700 hover:text-gray-900 sm:mt-0 sm:col-span-2 flex items-center border-b-2 border-gray-200 transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 text-gray-500 hover:text-gray-800 transition-colors" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                                                <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" />
                                            </svg>
                                            <input
                                                type="password"
                                                name="confirm-password"
                                                placeholder="Passwort bestätigen"
                                                class="w-full px-2 py-2 ml-2 text-gray-900 placeholder-gray-400 bg-transparent border-b-2 border-gray-200 focus:outline-none focus:text-gray-900 transition ease-in-out duration-300"
                                            >
                                        </dd>
                                    </div>

                                    <div class="px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                                        <dt class="text-sm font-medium text-gray-500 py-2">
                                            <strong>Wählen</strong> Sie die <strong>Rolle</strong> der Person aus
                                        </dt>
                                        <dd class="mt-1 text-sm text-gray-700 hover:text-gray-900 sm:mt-0 sm:col-span-2 flex items-center border-b-2 border-gray-200 transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 text-gray-500 hover:text-gray-800 transition-colors" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                                                <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" />
                                            </svg>

                                            @php
                                                $selectedRoles = collect(old('roles', $userRole ?? []))
                                                    ->map(fn ($r) => (string) $r)
                                                    ->all();
                                            @endphp

                                            <select
                                                name="roles[]"
                                                multiple
                                                class="w-full px-2 py-2 ml-2 text-gray-900 bg-white border-b-2 border-gray-200 focus:outline-none focus:text-gray-900 transition ease-in-out duration-300"
                                            >
                                                @foreach($roles as $roleKey => $roleLabel)
                                                    <option
                                                        value="{{ $roleKey }}"
                                                        @selected(in_array((string) $roleKey, $selectedRoles, true))
                                                    >
                                                        {{ $roleLabel }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </dd>
                                    </div>
                                </dl>
                            </div>

                            <!-- Zurück oder Bestätigen -->
                            <div class="flex flex-wrap items-center justify-between gap-4 mx-4 mt-6 mb-2">
                                <a href="{{ route('users.index') }}" class="bg-transparent hover:bg-purple-600 text-purple-600 font-semibold text-sm hover:text-white focus:outline-none focus:ring ring-purple-300 focus:border-purple-300 py-2 pr-4 pl-3 border border-purple-600 hover:border-transparent rounded flex items-center transition ease-in-out duration-150">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                    </svg>
                                    <span class="pl-3">Abbrechen</span>
                                </a>

                                <button type="submit" class="bg-transparent hover:bg-green-600 text-green-600 font-semibold text-sm hover:text-white py-2 pr-4 pl-3 border border-green-600 hover:border-transparent focus:outline-none focus:ring ring-green-300 focus:border-green-300 rounded flex items-center transition ease-in-out duration-150">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                    <span>Änderungen bestätigen</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection