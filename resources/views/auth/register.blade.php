<x-guest-layout>

    <style>

        #Lehr, #Stud {
            background-color: rgb(31, 41, 55);
        }
        #Lehr:active, #Stud:active {
            background-color: rgb(107, 114, 128) !important;
        }
        #Lehr:focus, #Stud:focus {
            background-color: rgb(107, 114, 128) !important;
        }
        #Lehr:hover, #Stud:hover {
            background-color: rgb(107, 114, 128) !important;
        }
        #privacy_statement:checked, #user_agreement:checked {
            background-color: rgb(124, 58, 237) !important;
        }
        #privacy_statement:focus, #user_agreement:focus {
            background-color: rgb(124, 58, 237) !important;
            --tw-ring-color: rgb(124, 58, 237) !important;
        }

    </style>

    <script>

        const roleIds = @json([\App\Enums\UserRole::Lehr->value, \App\Enums\UserRole::Stud->value]);

        function setRole(id) {
            roleIds.forEach(roleId => document.getElementById(roleId).style.backgroundColor = null);
            document.getElementById(id).style.backgroundColor = 'rgb(107, 114, 128)';
            document.getElementById('role').value = id;
        }

        document.addEventListener('DOMContentLoaded', () => {
            const previousRole = @json(old('role'));
            if (previousRole) {
                setRole(previousRole);
            }
        });

    </script>

    <x-auth-card>

        <x-slot name="logo">

            <a href="/">

                <x-application-logo class="w-20 h-20 fill-current text-gray-500" />

            </a>

        </x-slot>

        <!-- Validation Errors -->

        <x-auth-validation-errors class="mb-4" :errors="$errors" />

        <!-- Validation Errors -->

        <!-- Registrierungsform -->

        <form method="POST" action="{{ route('register') }}">

            @csrf

            <!-- Email Addresse -->

            <div class="mt-4">

                <x-label for="email" :value="__('Email-Adresse**')" />

                <x-input id="email" class="block mt-2 w-full" type="email" name="email" :value="old('email')" required />

            </div>

            <!-- Email Addresse -->

            <!-- Passwort -->

            <div class="mt-4">

                <x-label for="password" :value="__('Passwort*')" />

                <x-input
                    id="password"
                    class="block mt-2 w-full"
                    type="password"
                    name="password"
                    required autocomplete="new-password"
                />

            </div>

            <!-- Passwort -->

            <!-- Confirm Password -->

            <div class="mt-4">

                <x-label for="password_confirmation" :value="__('Passwort bestätigen*')" />

                <x-input
                    id="password_confirmation"
                    class="block mt-2 w-full"
                    type="password"
                    name="password_confirmation" required
                />

            </div>

            <!-- Confirm Password -->

            <!-- Rolle -->

            <div class="mt-4">

                <x-label for="role" :value="__('Rolle*')" />

                <input id="role" type="hidden" name="role" value="{{ old('role') }}">

                <x-button id="Lehr" type="button" class="mt-2" onclick=setRole(this.id)>Lehrkraft</x-button>

                <x-button id="Stud" type="button" class="mt-2" onclick=setRole(this.id)>Studentin**</x-button>

            </div>

            <!-- Rolle -->

            <!-- Datenschutzerklärung -->

            <div class="mt-4">

                <div class="block text-sm text-gray-700">

                    <input id="privacy_statement" type="checkbox" name="privacy_statement">

                        Ich bestätige, dass ich die verlinkten <a href="{{ config('site_vars.datenschutzhinweise') }}" class="hover:underline text-yellow-600">Datenschutzhinweise</a> sowie die <a href="https://www.uni-augsburg.de/de/forschung/einrichtungen/institute/zlbib/lehrwerkstatt/datenschutzrechtliche-einwilligungserklarung/" class="hover:underline text-yellow-600">datenschutzrechtliche Einwilligungserklärung</a> zur Kenntnis genommen habe, und willige in die Verarbeitung und Speicherung meiner Daten im Rahmen der Lehr:werkstatt ein.*

                </div>

            </div>

            <!-- Datenschutzerklärung -->

            <!-- Hinweis -->

            <div class="mt-8 mb-8">

                <div class="block font-medium text-xs text-gray-700">

                    <p class="mb-1">* Alle Angaben sind zwingend für die Registrierung erforderlich.</p>
                    <p>**Als Student*in wird eine E-Mail mit Endung <em>@student.uni-augsburg.de</em> bzw. <em>@uni-a.de</em> benötigt.</p>

                </div>

            </div>

            <!-- Hinweis -->

            <div class="flex items-center justify-end mt-4">

                <a class="hover:underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('login') }}">

                    {{ __('Bereits registriert?') }}

                </a>

                <x-button class="ml-4">

                    {{ __('Registrieren') }}

                </x-button>

            </div>

            <!-- Hinweis -->

        </form>

        <!-- Registrierungsform -->

    </x-auth-card>
    
</x-guest-layout>
