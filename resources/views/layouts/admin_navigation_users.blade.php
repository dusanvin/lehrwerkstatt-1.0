@if(in_array(auth()->user()->role, [\App\Enums\UserRole::Admin, \App\Enums\UserRole::Mod], true))

    <ul id="tabs" class="inline-flex w-full">

        <li class="px-4 py-2 -mb-px font-medium text-xs sm:text-sm text-gray-800 border-b-2 border-gray-700 rounded-t opacity-50 bg-white border-b-4 -mb-px opacity-100"><a href="{{ route('users.index') }}">Personen verwalten</a></li>

    </ul>

@endif