@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'focus:border-indigo-500 focus:ring-indigo-500 rounded-2xl bg-white shadow-inner border border-gray-600 shadow-md']) !!}>
