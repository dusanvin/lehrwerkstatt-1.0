@extends ('layouts.app')

@section('content')
    <!DOCTYPE html>
    <html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'digi:match') }}</title>
        <style type="text/css">
            li:hover {
                /*background-color: #EDF2F7 !important;*/
            }
        </style>



        <script>
            var jahrgang = @json(config('site_vars.jahrgang'));
            var teilnahmebedingungen = @json(config('site_vars.teilnahmebedingungen'));
        </script>

        <script src="{{ asset('js/arrays_lehr.js') }}"></script>
        <script src="{{ asset('js/arrays_stud.js') }}"></script>
        <script src="{{ asset('js/arrays_matchings.js') }}"></script>

    </head>

    <body>

        <div class="flex flex-row h-full mx-0 sm:mx-5 mt-1 sm:mt-10 mb-1 sm:mb-10">

            <!-- Nav -->

            @include('layouts.navigation')

            <!-- Nav -->

            <!-- Inhalt -->

            <div class="px-1 md:px-8 py-8 md:py-8 text-gray-700 w-screen sm:rounded-r-lg bg-gray-900">

                <div class="overflow-hidden sm:rounded-lg">

                    <div class="grid justify-items-center sm:justify-items-start select-none">

                        <h2 class="font-semibold text-lg text-gray-200">

                            Statistiken

                        </h2>

                        <div class="mt-1 text-sm text-gray-300 text-center sm:text-left">

                            Erhalten Sie Einblicke in die Nutzungsstatistiken des Portals. Momentane Statistiken sind
                            hinsichtlich der Registrierungen, Abmeldungen, Nutzenden, Zuweisungen, Studiengänge und des
                            Betreuungsverhältnisses einsehbar. Kontaktieren Sie bei technischen Anregungen und Anliegen das
                            <a href="mailto:team@digillab.uni-augsburg.de" class="hover:underline text-yellow-500">
                                DigiLLab der Universität Augsburg</a>.

                        </div>

                    </div>

                    <div class="flex flex-wrap px-4 pt-4 pb-1 mx-1 mt-0 sm:mt-6 bg-gray-800 rounded-md">

                        <!-- Alle Nutzenden -->

                        <div class="flex-1 my-2 mx-4">

                            <div class="grid justify-items-center">

                                <div class="py-4 px-4 grid justify-items-center rounded-md">

                                    <h3 class="text-3xl leading-6 font-medium text-gray-200">

                                        {{ $user_count }}

                                    </h3>

                                    <div class="mt-4 text-sm text-gray-400">

                                        Registrierte Nutzer

                                    </div>

                                </div>

                            </div>

                        </div>

                        <!-- Alle Nutzenden -->

                        <!-- Administrierende -->

                        <div class="flex-1 my-2 mx-4">

                            <div class="grid justify-items-center">

                                <div class="py-4 px-4 grid justify-items-center rounded-md">

                                    <h3 class="text-3xl leading-6 font-medium text-gray-200">

                                        {{ $admin_count }}

                                    </h3>

                                    <div class="mt-4 text-sm text-gray-400">

                                        Administrierende

                                    </div>

                                </div>

                            </div>

                        </div>

                        <!-- Administrierende -->

                        <!-- Moderierende -->

                        <div class="flex-1 my-2 mx-4">

                            <div class="grid justify-items-center">

                                <div class="py-4 px-4 grid justify-items-center rounded-md">

                                    <h3 class="text-3xl leading-6 font-medium text-gray-200">

                                        {{ $mod_count }}

                                    </h3>

                                    <div class="mt-4 text-sm text-gray-400">

                                        Moderierende

                                    </div>

                                </div>

                            </div>

                        </div>

                        <!-- Moderierende -->

                        <!-- Lehrkräfte -->

                        <div class="flex-1 my-2 mx-4">

                            <div class="grid justify-items-center">

                                <div class="py-4 px-4 grid justify-items-center rounded-md">

                                    <h3 class="text-3xl leading-6 font-medium text-gray-200">

                                        {{ $lehr_count }}

                                    </h3>

                                    <div class="mt-4 text-sm text-gray-400">

                                        Lehrkräfte

                                    </div>

                                </div>

                            </div>

                        </div>

                        <!-- Lehrkräfte -->

                        <!-- Studierende -->

                        <div class="flex-1 my-2 mx-4">

                            <div class="grid justify-items-center">

                                <div class="py-4 px-4 grid justify-items-center rounded-md text-gray-200">

                                    <h3 class="text-3xl leading-6 font-medium">

                                        {{ $stud_count }}

                                    </h3>

                                    <div class="mt-4 text-sm text-gray-400">

                                        Studierende

                                    </div>

                                </div>

                            </div>

                        </div>

                        <!-- Studierende -->

                    </div>

                    <!-- Diagramme -->

                    <div class="grid grid-cols-1 md:grid-cols-2 pt-1 sm:pt-8 gap-1 sm:gap-4">

                        <!-- Registrierungen in den letzten 12 Monaten -->

                        <div class="mx-1 my-1 bg-gray-800 rounded-md ">

                            <div class="rounded-md p-6">

                                <div class="px-0 py-0 sm:p-8 rounded"
                                    style="background: linear-gradient(60deg,#7b1fa2,#913f9e);">

                                    <canvas id="second"></canvas>

                                </div>

                                <div class="text-left my-4">

                                    <h3 class="font-semibold text-lg text-gray-300">Jährliche Registrierungen</h3>

                                    <p class="text-sm text-gray-300">Die letzten {{ count($recent_month_names) }} Monate im
                                        Vergleich</p>

                                </div>

                            </div>

                        </div>

                        <!-- Registrierungen in den letzten 12 Monaten -->

                        <!-- Registrierungen diesen Monat -->

                        <div class="mx-1 my-1 bg-gray-800 rounded-md ">

                            <div class="rounded-md p-6">

                                <div class="px-0 py-0 sm:p-8 rounded"
                                    style="background: linear-gradient(60deg,#029eb1,#25b1c3);">

                                    <canvas id="third"></canvas>

                                </div>

                                <div class="text-left my-4">

                                    <h3 class="font-semibold text-lg text-gray-300">Monatliche Registrierungen</h3>

                                    <p class="text-sm text-gray-300">Vorkommen im aktuellen Monat {{ $current_month_name }}
                                    </p>

                                </div>

                            </div>

                        </div>

                        <!-- Registrierungen diesen Monat -->

                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 pt-1 sm:pt-8 gap-1 sm:gap-4">

                        <!-- Ausfüllstatus im absoluten Vergleich -->

                        <div class="mx-1 my-1 bg-gray-800 rounded-md ">

                            <div class="rounded-md p-6">

                                <div class="px-0 py-0 sm:p-8 rounded"
                                    style="background-image: linear-gradient(195deg,#42424a 0%,#191919 100%);">

                                    <canvas id="fourth"></canvas>

                                </div>

                                <div class="text-left my-4">

                                    <h3 class="font-semibold text-lg text-gray-300">Bewerbungsformulare</h3>

                                    <p class="text-sm text-gray-300">Ausfüllstatus im absoluten Vergleich in Bezug auf
                                        Rollen</p>

                                </div>

                            </div>

                        </div>

                        <!-- Ausfüllstatus im absoluten Vergleich -->

                        <!-- Ausgefüllte Bewerbungen im absoluten Vergleich -->

                        <div class="mx-1 my-1 bg-gray-800 rounded-md">

                            <div class="rounded-md p-6">

                                <div class="px-0 py-0 sm:p-8 rounded"
                                    style="background: linear-gradient(60deg,#d81b60,#ec407a);">

                                    <canvas id="fifth"></canvas>

                                </div>

                                <div class="text-left my-4">

                                    <h3 class="font-semibold text-lg text-gray-300">Bewerbungsformulare</h3>

                                    <p class="text-sm text-gray-300">Ausgefüllte Bewerbungsformulare im absoluten Vergleich
                                        in Bezug auf Schulart</p>

                                </div>

                            </div>

                        </div>

                        <!-- Ausgefüllte Bewerbungen im absoluten Vergleich -->

                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 pt-1 sm:pt-8 gap-1 sm:gap-4">

                        <!-- Angebotene Landkreise von Lehrkräften -->

                        <div class="mx-1 my-1 bg-gray-800 rounded-md">

                            <div class="rounded-md p-6 ">

                                <div class="px-0 py-0 sm:p-8 rounded"
                                    style="background: linear-gradient(60deg,#f5700c,#ff9800);">

                                    <canvas id="sixth"></canvas>

                                </div>

                                <div class="text-left my-4">

                                    <h3 class="font-semibold text-lg text-gray-300">Angebotene Landkreise</h3>

                                    <p class="text-sm text-gray-300">Angebotene Landkreise des Lehrkräfte</p>

                                </div>

                            </div>

                        </div>

                        <!-- Angebotene Landkreise von Lehrkräften -->

                        <!-- Von Student*innen bevorzugte Landkreise -->

                        <div class="mx-1 my-1 bg-gray-800 rounded-md">

                            <div class="rounded-md p-6">

                                <div class="px-0 py-0 sm:p-8 rounded"
                                    style="background: linear-gradient(60deg,#288c6c,#4ea752);">

                                    <canvas id="seventh" class="rounded"></canvas>

                                </div>

                                <div class="text-left my-4">

                                    <h3 class="font-semibold text-lg text-gray-300">Bevorzugte Landkreise</h3>

                                    <p class="text-sm text-gray-300">Bevorzugte Landkreise der Studierenden</p>

                                </div>

                            </div>

                        </div>

                        <!-- Von Student*innen bevorzugte Landkreise -->

                    </div>

                    <!-- Infos -->

                    <!-- Aktuelles Verfahren -->

                    <div class="grid grid-cols-1 pt-1 sm:pt-8 gap-1 sm:gap-4">

                        <div class="mx-1 px-6 my-1 bg-gray-800 rounded-md pb-10">

                            <!-- Alle Nutzenden -->

                            <div class="text-left my-4">

                                <h3 class="font-semibold text-lg text-gray-300">Am aktuellen Matchingverfahren mit ausgefülltem Formular teilnehmende
                                    Nutzende</h3>

                            </div>

                            <div class="grid grid-cols-2 gap-1 sm:gap-4">

                                @foreach ($available_users as $role => $schularten)
                                    <div class="min-w-full mr-4 shadow-sm">

                                        <p
                                            class="px-6 py-3 border-b border-gray-200 bg-gray-700 text-left text-xs leading-4 font-medium text-gray-400 rounded-t-lg tracking-wider uppercase font-bold">
                                            Auflistung der unvermittelten
                                            @if ($role == 'Lehr')
                                                Lehrkräfte
                                            @elseif ($role == 'Stud')
                                                Studierende
                                            @endif
                                        </p>

                                        @foreach ($schularten as $schulart => $users)
                                            <div class="border-b border-gray-200 bg-gray-700 flex justify-evenly">

                                                <div
                                                    class="w-1/8 hidden sm:table-cell text-sm text-center pl-6 py-4 text-gray-100">

                                                    {{ $users->count() }}

                                                </div>

                                                <div class="px-6 py-4">

                                                    <div class="text-xs sm:text-sm leading-5 text-white">

                                                        <p class="text-xs sm:text-sm leading-5 text-gray-400">

                                                            @if ($role == 'Lehr')
                                                                Lehrkräfte
                                                            @elseif ($role == 'Stud')
                                                                Studierende
                                                            @endif

                                                        </p>

                                                    </div>

                                                </div>

                                                <div class="hidden sm:table-cell px-6 py-4">

                                                    <div class="text-xs sm:text-sm leading-5 font-medium text-white">

                                                        {{ $schulart }}

                                                    </div>

                                                </div>

                                                <div class="hidden sm:table-cell px-6 py-4 grid justify-items-end">

                                                    <div class="text-xs sm:text-sm leading-5 font-medium text-white flex">

                                                        @php
                                                            $varName = 'available'.$role.$schulart;
                                                        @endphp

                                                        <script>
                                                            var {{ $varName }} = "{{ $users->toJson() }}";
                                                            var {{ $varName }} = {{ $varName }}.split('&quot;').join('\"');
                                                            var {{ $varName }} = {{ $varName }}.replaceAll("&#039;", "\'").replaceAll("&lt;", "\<").replaceAll("&gt;", "\>").replaceAll("\\", "");
                                                            var {{ $varName }} = JSON.parse({{ $varName }});
                                                        </script>

                                                        <a onclick="export{{ $role }}CSV('{{ $varName }}')"
                                                            id="{{ $varName }}" href="#"
                                                            class="text-sm flex items-center justify-center px-3 py-2 space-x-2 text-white transition-colors duration-200 transform bg-indigo-500 rounded-md dark:bg-indigo-600 dark:hover:bg-indigo-700 dark:focus:bg-indigo-700 hover:bg-indigo-600 focus:outline-none focus:bg-indigo-500 focus:ring focus:ring-indigo-300 focus:ring-opacity-50 max-h-9 transform duration-150 hover:scale-105 transition-colors">

                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke-width="1.5"
                                                                stroke="currentColor" class="w-6 h-6">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z">
                                                                </path>
                                                            </svg>

                                                            <p class="">CSV</p>

                                                            <span
                                                                class="tooltip rounded p-1 px-2 bg-gray-900 text-white -mt-20 -ml-6 text-xs font-normal"
                                                                style="font-size: 12px;">Exportieren</span>

                                                        </a>

                                                    </div>

                                                </div>

                                            </div>
                                        @endforeach

                                    </div>
                                @endforeach

                            </div>

                        </div>

                        <div class="mx-1 px-6 my-1 bg-gray-800 rounded-md pb-10">

                            <!-- Alle Nutzenden -->

                            <div class="text-left my-4">

                                <h3 class="font-semibold text-lg text-gray-300">Matchings</h3>

                            </div>

                            <div class="grid grid-cols-2 gap-1 sm:gap-4">

                                <div class="min-w-full mr-4 shadow-sm">

                                    <!-- Lehrkräfte -->

                                    <div class="border-b border-gray-200 bg-gray-700 flex justify-evenly">

                                        <div
                                            class="w-1/8 hidden sm:table-cell text-sm text-center pl-6 py-4 text-gray-100">

                                            {{ $accepted_matchings_count }} zustande gekommen

                                        </div>

                                        <div
                                            class="w-1/8 hidden sm:table-cell text-sm text-center pl-6 py-4 text-gray-100">

                                            {{ $notified_matchings_count }} unentschieden

                                        </div>

                                        <div
                                            class="w-1/8 hidden sm:table-cell text-sm text-center pl-6 py-4 text-gray-100">

                                            {{ $declined_matchings_count }} abgelehnt

                                        </div>

                                        <!-- <div class="px-6 py-4">

                                                <div class="text-xs sm:text-sm leading-5 text-white">

                                                    <p class="text-xs sm:text-sm leading-5 text-gray-400">

                                                        Lehrkräfte

                                                    </p>

                                                </div>

                                            </div> -->

                                        <div class="hidden sm:table-cell px-6 py-4 grid justify-items-end">

                                            <div class="text-xs sm:text-sm leading-5 font-medium text-white flex">

                                                <script>
                                                    var matchings = "{{ $matchings->toJson() }}";
                                                    var matchings = matchings.split('&quot;').join('\"');
                                                    var matchings = matchings.replaceAll("&#039;", "\'").replaceAll("&lt;", "\<").replaceAll("&gt;", "\>").replaceAll(
                                                        "\\", "");
                                                    // var matchings = matchings.replaceAll("\\", "");
                                                    var matchings = JSON.parse(matchings);
                                                    console.log(matchings);

                                                    var accepted_matchings_count = "{{ $accepted_matchings_count }}";
                                                    var notified_matchings_count = "{{ $notified_matchings_count }}";
                                                    var declined_matchings_count = "{{ $declined_matchings_count }}";
                                                </script>

                                                <a onclick="exportMatchingsCSV()" id="csv_link_matchings" href="#"
                                                    class="text-sm flex items-center justify-center px-3 py-2 space-x-2 text-white transition-colors duration-200 transform bg-indigo-500 rounded-md dark:bg-indigo-600 dark:hover:bg-indigo-700 dark:focus:bg-indigo-700 hover:bg-indigo-600 focus:outline-none focus:bg-indigo-500 focus:ring focus:ring-indigo-300 focus:ring-opacity-50 max-h-9 transform duration-150 hover:scale-105 transition-colors">

                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                        class="w-6 h-6">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z">
                                                        </path>
                                                    </svg>

                                                    <p class="">CSV</p>

                                                    <span
                                                        class="tooltip rounded p-1 px-2 bg-gray-900 text-white -mt-20 -ml-6 text-xs font-normal"
                                                        style="font-size: 12px;">Exportieren</span>

                                                </a>

                                            </div>

                                        </div>

                                    </div>

                                    <!-- Lehrkräfte -->

                                </div>

                            </div>

                        </div>

                        <div class="mx-1 px-6 my-1 bg-gray-800 rounded-md pb-10">

                            <!-- Alle Nutzenden -->

                            <div class="text-left my-4">

                                <h3 class="font-semibold text-lg text-gray-300">Registrierte Nutzende</h3>

                            </div>

                            <div class="grid grid-cols-2 gap-1 sm:gap-4">

                                @foreach ($registered_users as $role => $users)
                                    <div class="min-w-full mr-4 shadow-sm">

                                        <div class="border-b border-gray-200 bg-gray-700 flex justify-evenly">

                                            <div
                                                class="w-1/8 hidden sm:table-cell text-sm text-center pl-6 py-4 text-gray-100">

                                                {{ $users->count() }}

                                            </div>

                                            <div class="px-6 py-4">

                                                <div class="text-xs sm:text-sm leading-5 text-white">

                                                    <p class="text-xs sm:text-sm leading-5 text-gray-400">

                                                        @if ($role == 'Lehr')
                                                            Lehrkräfte
                                                        @elseif ($role == 'Stud')
                                                            Studierende
                                                        @endif

                                                    </p>

                                                </div>

                                            </div>

                                            <div class="hidden sm:table-cell px-6 py-4 grid justify-items-end">

                                                <div class="text-xs sm:text-sm leading-5 font-medium text-white flex">

                                                    @php
                                                        $varName = 'registered'.$role;
                                                    @endphp

                                                    <script>
                                                        var {{ $varName }} = "{{ $users->toJson() }}";
                                                        var {{ $varName }} = {{ $varName }}.split('&quot;').join('\"');
                                                        var {{ $varName }} = {{ $varName }}.replaceAll("&#039;", "\'").replaceAll("&lt;", "\<").replaceAll("&gt;", "\>").replaceAll("\\", "");
                                                        var {{ $varName }} = JSON.parse({{ $varName }});
                                                    </script>

                                                    <a onclick="export{{ $role }}CSV('{{ $varName }}')"
                                                        id="{{ $varName }}" href="#"
                                                        class="text-sm flex items-center justify-center px-3 py-2 space-x-2 text-white transition-colors duration-200 transform bg-indigo-500 rounded-md dark:bg-indigo-600 dark:hover:bg-indigo-700 dark:focus:bg-indigo-700 hover:bg-indigo-600 focus:outline-none focus:bg-indigo-500 focus:ring focus:ring-indigo-300 focus:ring-opacity-50 max-h-9 transform duration-150 hover:scale-105 transition-colors">

                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                            class="w-6 h-6">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z">
                                                            </path>
                                                        </svg>

                                                        <p class="">CSV</p>

                                                        <span
                                                            class="tooltip rounded p-1 px-2 bg-gray-900 text-white -mt-20 -ml-6 text-xs font-normal"
                                                            style="font-size: 12px;">Exportieren</span>

                                                    </a>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                @endforeach

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- Aktuelles Verfahren -->

        </div>

        </div>

        <!-- Diagramme -->

        </div>

        @vite(['resources/js/app.js'])
        <script type="text/javascript">

            document.addEventListener('DOMContentLoaded', () => {

                // SECOND

                data = {
                    labels: [
                        @for ($i = 12; $i > 0; $i--)
                            '{{ $recent_month_names[$i] }}',
                        @endfor
                    ],
                    datasets: [{
                            label: 'Lehrkräfte',
                            data: [
                                @for ($i = 12; $i > 0; $i--)
                                    {{ $lehr_registrations_recent_months[$i] }},
                                @endfor
                            ],
                            backgroundColor: 'rgba(255,255,255, 0.6)',
                            borderColor: "rgba(255,255,255, 0.6)",
                            tension: 0.3,
                            pointStyle: 'line',
                            fill: false
                        },
                        {
                            label: 'Studierende',
                            data: [
                                @for ($i = 12; $i > 0; $i--)
                                    {{ $stud_registrations_recent_months[$i] }},
                                @endfor
                            ],
                            backgroundColor: 'rgba(88, 28, 135, 173, 0.8)',
                            borderColor: "rgba(88, 28, 135, 0.8)",
                            tension: 0.3,
                            pointStyle: 'line',
                            fill: false,
                            stack: 'Stack 1',
                        },
                    ]
                };

                config = {
                    type: 'line',
                    data: data,
                    options: {
                        responsive: true,
                        labels: {
                            color: "white",
                        },
                        plugins: {
                            title: {
                                display: false
                            },
                            legend: {
                                position: 'top',
                                labels: {
                                    color: 'rgba(255, 255, 255, 0.7)',
                                }
                            }
                        },
                        interaction: {
                            intersect: false,
                        },
                        scales: {
                            x: {
                                ticks: {
                                    color: 'rgba(255, 255, 255, 0.7)'
                                },
                                stacked: true,
                                grid: {
                                    color: 'rgba(255, 255, 255, 0.2)'
                                }
                            },
                            y: {
                                stacked: true,
                                min: 0,
                                ticks: {
                                    color: 'rgba(255, 255, 255, 0.7)',
                                    stepSize: 1,
                                    beginAtZero: true
                                },
                                grid: {
                                    color: 'rgba(255, 255, 255, 0.2)'
                                }
                            }
                        }
                    }
                };

                var myChart = new Chart(
                    document.getElementById('second'),
                    config
                );



                // THIRD

                data = {
                    labels: ['Lehrkräfte', 'Studierende'],
                    datasets: [{
                        label: 'Registrierte Nutzer (laufender Monat)',
                        data: [{{ $lehr_registrations_current_month }}, {{ $stud_registrations_current_month }}],
                        backgroundColor: ['rgba(255, 255, 255, 0.7)', 'rgba(12, 74, 110, 0.6)']
                    }]
                };

                config = {
                    type: 'bar',
                    data: data,
                    options: {
                        responsive: true,
                        labels: {
                            color: "white",
                        },
                        plugins: {
                            title: {
                                display: false
                            },
                            legend: {
                                position: 'top',
                                labels: {
                                    color: 'rgba(255, 255, 255, 0.7)',
                                }
                            }
                        },
                        interaction: {
                            intersect: false,
                        },
                        scales: {
                            x: {
                                ticks: {
                                    color: 'rgba(255, 255, 255, 0.7)'
                                },
                                stacked: true,
                                grid: {
                                    color: 'rgba(255, 255, 255, 0.2)'
                                }
                            },
                            y: {
                                stacked: true,
                                min: 0,
                                ticks: {
                                    color: 'rgba(255, 255, 255, 0.7)',
                                    beginAtZero: true
                                },
                                grid: {
                                    color: 'rgba(255, 255, 255, 0.2)'
                                }
                            }
                        }
                    }
                };

                var myChart = new Chart(
                    document.getElementById('third'),
                    config
                );


                // FOURTH

                data = {
                    labels: ['Lehrkräfte', 'Studierende'],
                    datasets: [{
                            label: 'Unvollständig',
                            data: [{{ $lehr_incomplete_form }}, {{ $stud_incomplete_form }}],
                            backgroundColor: 'rgba(255, 255, 255, 0.7)',
                            borderColor: "rgba(255,255,255, 0.6)",
                            borderWidth: 2,
                            borderRadius: 2,
                            stack: 'Stack 0',
                        },
                        {
                            label: 'Vollständig',
                            data: [{{ $lehr_complete_form }}, {{ $stud_complete_form }}],
                            backgroundColor: 'rgba(0, 0, 0, 0.7)',
                            borderColor: 'rgba(0, 0, 0, 0.7)',
                            borderWidth: 2,
                            borderRadius: 2,
                            stack: 'Stack 1',
                        },
                    ]
                };

                config = {
                    type: 'bar',
                    data: data,
                    options: {
                        plugins: {
                            title: {
                                display: false
                            },
                            legend: {
                                position: 'top',
                                labels: {
                                    color: 'rgba(255, 255, 255, 0.7)',
                                }
                            }
                        },
                        labels: {
                            color: "white", // not 'fontColor:' anymore
                            // fontSize: 18  // not 'fontSize:' anymore
                        },
                        responsive: true,
                        interaction: {
                            intersect: false,
                        },
                        scales: {
                            x: {
                                stacked: true,
                                ticks: {
                                    color: 'rgba(255, 255, 255, 0.7)',
                                },
                                grid: {
                                    color: 'rgba(255, 255, 255, 0.2)'
                                }
                            },
                            y: {
                                stacked: true,
                                min: 0,
                                ticks: {
                                    stepSize: 1,
                                    color: 'rgba(255, 255, 255, 0.7)'
                                },
                                grid: {
                                    color: 'rgba(255, 255, 255, 0.2)'
                                }
                            }
                        }
                    }
                };

                var myChart = new Chart(
                    document.getElementById('fourth'),
                    config
                );


                // FIFTH

                data = {
                    labels: ['Grundschule', 'Mittelschule', 'Realschule', 'Gymnasium'],
                    datasets: [{
                            label: 'Lehrkräfte',
                            data: [{{ $lehr_grundschule }}, {{$lehr_mittelschule}}, {{ $lehr_realschule }}, {{ $lehr_gymnasium }}],
                            stack: 'Stack 0',
                            backgroundColor: 'rgba(255, 255, 255, 0.8)',
                            borderColor: 'rgba(255,255,255,0.8)',
                            borderWidth: 2,
                            borderRadius: 2,
                        },
                        {
                            label: 'Studierende',
                            data: [{{ $stud_grundschule }}, {{$stud_mittelschule}}, {{ $stud_realschule }}, {{ $stud_gymnasium }}],
                            stack: 'Stack 1',
                            backgroundColor: 'rgba(131, 24, 67, 1)',
                            borderColor: 'rgba(131, 24, 67, 1)',
                            borderWidth: 2,
                            borderRadius: 2,
                        },
                    ]
                };

                config = {
                    type: 'bar',
                    data: data,
                    options: {
                        plugins: {
                            title: {
                                display: false
                            },
                        },
                        labels: {
                            color: "white", // not 'fontColor:' anymore
                            // fontSize: 18  // not 'fontSize:' anymore
                        },
                        responsive: true,
                        interaction: {
                            intersect: false,
                        },
                        scales: {
                            x: { // not 'xAxes: [{' anymore (not an array anymore)

                                ticks: {
                                    color: 'rgba(255, 255, 255, 0.7)',
                                    stepSize: 1,
                                    beginAtZero: true
                                },
                                grid: {
                                    color: 'rgba(255, 255, 255, 0.2)'
                                }
                            },
                            y: {
                                ticks: {
                                    color: 'rgba(255, 255, 255, 0.7)',
                                    stepSize: 1,
                                    beginAtZero: true
                                },
                                grid: {
                                    color: 'rgba(255, 255, 255, 0.2)'
                                }
                            }
                        }
                    }
                };

                var myChart = new Chart(
                    document.getElementById('fifth'),
                    config
                );


                // SIXTH - Landkreise (Studierende)

                data = {
                    labels: [
                        @foreach ($lehr_landkreise as $landkreis => $value)
                            '{{ $landkreis }}',
                        @endforeach
                    ],
                    datasets: [{
                        label: 'Lehrkräfte',
                        data: [
                            @foreach ($lehr_landkreise as $lehr_landkreis)
                                {{ $lehr_landkreis }},
                            @endforeach
                        ],
                        backgroundColor: 'rgba(255,255,255,0.8)',
                        borderColor: 'rgba(255,255,255,0.8)',
                        borderWidth: 2,
                        borderRadius: 2,
                    }, ]
                };

                config = {
                    type: 'bar',
                    data: data,
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    color: "white", // not 'fontColor:' anymore
                                    // fontSize: 18  // not 'fontSize:' anymore
                                }
                            }
                        },
                        scales: {
                            y: { // not 'yAxes: [{' anymore (not an array anymore)
                                ticks: {
                                    color: "white", // not 'fontColor:' anymore
                                    // fontSize: 18,
                                    stepSize: 1,
                                    beginAtZero: true
                                },
                                grid: {
                                    color: 'rgba(255, 255, 255, 0.2)'
                                }
                            },
                            x: { // not 'xAxes: [{' anymore (not an array anymore)
                                ticks: {
                                    color: "white",
                                    barThickness: 2,
                                    stepSize: 1,
                                    beginAtZero: true
                                },
                                grid: {
                                    color: 'rgba(255, 255, 255, 0.2)'
                                }
                            }
                        }
                    }
                };

                var myChart = new Chart(
                    document.getElementById('sixth'),
                    config
                );

                // SEVENTH - Landkreise (Studierende)

                data = {
                    labels: [
                        @foreach ($stud_landkreise as $landkreis => $value)
                            '{{ $landkreis }}',
                        @endforeach
                    ],
                    datasets: [{
                        label: 'Studierende',
                        data: [
                            @foreach ($stud_landkreise as $stud_landkreis)
                                {{ $stud_landkreis }},
                            @endforeach
                        ],
                        backgroundColor: 'rgba(255, 255, 255, 0.8)',
                        borderColor: 'rgba(255,255,255,0.8)',
                        borderWidth: 2,
                        borderRadius: 2,
                    }]
                };

                config = {
                    type: 'bar',
                    data: data,
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    color: 'rgba(255, 255, 255, 0.7)',
                                }
                            }
                        },
                        scales: {
                            y: { // not 'yAxes: [{' anymore (not an array anymore)
                                ticks: {
                                    color: 'rgba(255, 255, 255, 0.7)',
                                    stepSize: 1,
                                    beginAtZero: true
                                },
                                grid: {
                                    color: 'rgba(255, 255, 255, 0.2)'
                                }
                            },
                            x: { // not 'xAxes: [{' anymore (not an array anymore)

                                ticks: {
                                    color: 'rgba(255, 255, 255, 0.7)',
                                    stepSize: 1,
                                    beginAtZero: true
                                },
                                grid: {
                                    color: 'rgba(255, 255, 255, 0.2)'
                                }
                            }
                        }
                    }
                };

                var myChart = new Chart(
                    document.getElementById('seventh'),
                    config
                );

            });
            
        </script>

    </body>

    </html>
@endsection
