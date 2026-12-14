@extends('layouts.app')

@section('content')
    <link href="{{ asset('css/defaultV2.min.css') }}" type="text/css" rel="stylesheet" />

    <style>
        /* .sd-title {
            display: none !important;
        } */
        .sd-body {
            background-color: rgb(31 41 55) !important;
        }
        .sd-container-modern__title {
            background-color: rgb(31 41 55) !important;
        }
        .sd-panel {
            background-color: rgb(55 65 81) !important;
        }
        .sv-string-viewer {
            color: white !important;
        }
        .sd-btn {
            background-color: rgb(55 65 81) !important;
            color: white !important;
        }
        .sd-progress__bar {
            display: none !important;
        }
        .sd-input {
            background-color: rgb(17, 24, 39);
            color: white;
        }
        .sd-dropdown {
            color: white !important;
        }
        option {
            color: #fff !important;
        }
    </style>

    <div class="flex flex-row h-full mx-0 sm:mx-5 mt-1 sm:mt-10 mb-1 sm:mb-10">
        @include('layouts.navigation')

        <div class="px-3 sm:px-8 py-3 sm:py-8 text-gray-700 w-screen sm:rounded-r-lg bg-gray-900">
            <div class="overflow-hidden sm:rounded-lg">

                <input type="hidden" value="{{ $attention }}" id="attention">
                <input type="hidden" value="{{ config('site_vars.host') }}" id="host">

                @isset($user)
                    <input type="hidden" value="{{ $user }}" id="user">
                @endisset

                <div id="surveyElement"></div>

                <script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>
                <script src="{{ asset('js/survey.jquery.min.js') }}"></script>
                <script src="{{ asset('js/jquery.inputmask.min.js') }}"></script>
                <script src="{{ asset('js/surveyjs-widgets.min.js') }}"></script>
                <script src="{{ asset('js/showdown.min.js') }}"></script>

                <script>
                    var attention = $('#attention').val();
                    var host = $('#host').val();

                    @isset($user)
                        var user = JSON.parse($('#user').val());
                        var data = user.survey_data;
                    @endisset
                </script>

                @includeIf('survey.partials.' . lcfirst($user->role->value))

            </div>
        </div>
    </div>
@endsection