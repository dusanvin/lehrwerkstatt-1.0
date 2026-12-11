<input type=hidden value="{{ $attention }}" id="attention">
<input type=hidden value="{{ config('site_vars.jahrgang') }}" id="jahrgang">
<input type=hidden value="{{ config('site_vars.host') }}" id="host">
<input type=hidden value="{{ config('site_vars.datenschutzhinweise') }}" id="datenschutzhinweise">
<input type=hidden value="{{ config('site_vars.datenschutz_einwilligung') }}" id="datenschutz_einwilligung">
<input type=hidden value="{{ config('site_vars.teilnahmebedingungen') }}" id="teilnahmebedingungen">

<script>
    var attention = $('#attention').val();
    var jahrgang = $('#jahrgang').val();
    var host = $('#host').val();
    var datenschutzhinweise = $('#datenschutzhinweise').val();
    var datenschutz_einwilligung = $('#datenschutz_einwilligung').val();
    var teilnahmebedingungen = $('#teilnahmebedingungen').val();
</script>

@isset($user)
    <input type=hidden value="{{ $user }}" id="user">
    <script>
        var user = JSON.parse($('#user').val());
        var data = user.survey_data;
    </script>
@endisset

<div id="surveyElement"></div>
<script src="{{ asset('js/survey_lehr.js') }}"></script>