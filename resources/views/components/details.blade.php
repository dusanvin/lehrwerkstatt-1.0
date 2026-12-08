<div x-data="{ modalOpen: false }" @keydown.escape.window="modalOpen = false" class="inline-block mr-2 mb-2">

    <button type="button" @click="modalOpen = true"
        class="text-sm flex items-center justify-center px-3 py-2 space-x-2 text-white transition duration-150 bg-indigo-500 rounded-md hover:bg-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-300">

        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
            class="w-5 h-5">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607zM10.5 7.5v6m3-3h-6" />
        </svg>

        <span>{{ $text }}</span>
    </button>

    <div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">

        <div class="flex items-center justify-center min-h-screen px-4 py-8 text-center">

            {{-- Backdrop --}}
            <div x-show="modalOpen"
                x-transition:enter="transition-opacity ease-out duration-200"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition-opacity ease-in duration-150"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                @click="modalOpen = false"
                class="fixed inset-0 bg-gray-900/60"
                aria-hidden="true">
            </div>

            {{-- Modal Box (heller Kasten mit dunkler Schrift) --}}
            <div x-show="modalOpen"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                class="relative z-10 w-full max-w-xl p-6 overflow-hidden text-left bg-white text-gray-800 rounded-lg shadow-xl">

                <h3 class="text-xs font-semibold text-gray-500 uppercase mt-2">
                    Student*in ({{ $stud->survey_data->schulart }})
                </h3>

                <div class="mt-2 text-sm text-gray-700 space-y-1">
                    <p class="font-medium text-gray-900">{{ $stud->vorname }} {{ $stud->nachname }}</p>
                    <p>
                        <a href="mailto:{{ $stud->email }}" class="text-indigo-600 hover:underline break-all">
                            {{ $stud->email }}
                        </a>
                    </p>

                    @if ($stud->survey_data->schulart != 'Grundschule')
                        <p class="pt-2">
                            <span class="font-medium">Fächerauswahl:</span><br>
                            {{ isset($stud->survey_data->faecher) ? implode(', ', $stud->survey_data->faecher) : '-' }}
                        </p>
                    @endif

                    <p class="pt-2">Wunschtandem: {{ $stud->wunschtandem ?? '-' }}</p>
                    <p>Wunschorte: {{ $stud->survey_data->wunschorte ?? '-' }}</p>
                    <p>Ehem. Schulort: {{ $stud->survey_data->ehem_schulort ?? '-' }}</p>
                    <p class="pt-2">Anmerkungen: {{ $stud->survey_data->anmerkungen ?? '-' }}</p>
                </div>

                <h3 class="text-xs font-semibold text-gray-500 uppercase mt-6">
                    Lehrer*in ({{ $lehr->survey_data->schulart }})
                </h3>

                <div class="mt-2 text-sm text-gray-700 space-y-1">
                    <p class="font-medium text-gray-900">{{ $lehr->vorname }} {{ $lehr->nachname }}</p>
                    <p>
                        <a href="mailto:{{ $lehr->email }}" class="text-indigo-600 hover:underline break-all">
                            {{ $lehr->email }}
                        </a>
                    </p>

                    @if ($lehr->survey_data->schulart != 'Grundschule')
                        <p class="pt-2">
                            <span class="font-medium">Angebotene Fächer:</span><br>
                            {{ isset($lehr->survey_data->faecher) ? implode(', ', $lehr->survey_data->faecher) : '-' }}
                        </p>
                    @endif

                    <p class="pt-2">Wunschtandem: {{ $lehr->wunschtandem ?? '-' }}</p>
                    <p>Bereits teilgenommen: {{ $lehr->survey_data->bereits_teilgenommen ?? '-' }}</p>
                    <p class="pt-2 font-medium">Name der Schule:</p>
                    <p>{{ $lehr->survey_data->schulname ?? '-' }}</p>
                    <p>Ort: {{ $lehr->survey_data->ort ?? '-' }}</p>
                    <p>Landkreis: {{ $lehr->survey_data->landkreis ?? '-' }}</p>
                    <p class="pt-2">Anmerkungen: {{ $lehr->survey_data->anmerkungen ?? '-' }}</p>
                </div>

                <div class="mt-6">
                    <h3 class="text-xs font-semibold text-gray-500 uppercase">
                        Mean Square Error (MSE)
                    </h3>
                    <div class="mt-1 text-sm font-medium text-gray-900">
                        {{ $mse }}
                    </div>

                    <h3 class="text-xs font-semibold text-gray-500 uppercase mt-4">
                        Attribute zur Berechnung des MSE
                    </h3>
                    <div class="mt-2 text-sm text-gray-700 space-y-1">
                        <p>Feedback Lehrkraft zu Student*in [Abweichung 0 bis 5]: {{ abs($lehr->survey_data->feedback_an - $stud->survey_data->feedback_von) }}</p>
                        <p>Feedback Student*in zu Lehrkraft [Abweichung 0 bis 5]: {{ abs($lehr->survey_data->feedback_von - $stud->survey_data->feedback_an) }}</p>
                        <p>Eigenstaendigkeit [Abweichung 0 bis 5]**: {{ abs($lehr->survey_data->eigenstaendigkeit - $stud->survey_data->eigenstaendigkeit) }}</p>
                        <p>Improvisation [Abweichung 0 bis 5]: {{ abs($lehr->survey_data->improvisation - $stud->survey_data->improvisation) }}</p>
                        <p>Freiraum [Abweichung 0 bis 3]: {{ abs($lehr->survey_data->freiraum - $stud->survey_data->freiraum) }}</p>
                        <p>Innovationsoffenheit [Abweichung 0 bis 5]: {{ abs($lehr->survey_data->innovationsoffenheit - $stud->survey_data->innovationsoffenheit) }}</p>
                        <p>Belastbarkeit [Abweichung 0 bis 5]**: {{ abs($lehr->survey_data->belastbarkeit - $stud->survey_data->belastbarkeit) }}</p>
                    </div>

                    <p class="text-gray-500 text-xs mt-3">
                        Umso kleiner der Wert, umso geringer die Abweichung. Attribute mit ** fließen stärker in die Gewichtung mit ein.
                    </p>
                </div>

                <div class="flex justify-end mt-6">
                    <button type="button" @click="modalOpen = false"
                        class="text-sm flex items-center justify-center px-4 py-2 text-white transition duration-150 bg-green-700 rounded-md hover:bg-green-800 focus:outline-none focus:ring-2 focus:ring-green-300">
                        Schließen
                    </button>
                </div>

            </div>

        </div>

    </div>

</div>