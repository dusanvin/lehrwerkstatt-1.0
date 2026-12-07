@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge([
    'class' => 'px-4 py-2 text-sm text-gray-900 bg-white rounded-lg shadow-sm border border-gray-300 focus:outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200 transition'
]) !!}>