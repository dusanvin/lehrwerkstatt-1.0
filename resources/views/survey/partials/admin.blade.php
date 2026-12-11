<input type=hidden value="{{ $attention }}" id="attention">
<input type=hidden value="{{ config('site_vars.host') }}" id="host">

<script>
    var attention = $('#attention').val();
    var host = $('#host').val();
</script>

@isset($user)
    <input type=hidden value="{{ $user }}" id="user">
    <script>
        var user = JSON.parse($('#user').val());
        var data = user.survey_data;
    </script>
@endisset

<div id="surveyElement"></div>
<script src="{{ asset('js/survey_admin.js') }}"></script>