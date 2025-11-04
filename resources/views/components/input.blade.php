@props(['disabled' => false])

@php
    $isPassword = ($attributes->get('type') ?? 'text') === 'password';
@endphp

@if ($isPassword)
<div x-data="{ show: false }" class="relative">
    <input x-bind:type="show ? 'text' : 'password'" {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm pr-10']) !!}>
    <button type="button" class="absolute inset-y-0 right-0 px-3 text-gray-600 hover:text-gray-800 focus:outline-none flex items-center" x-on:click="show = !show" x-bind:aria-label="show ? 'Ocultar contraseña' : 'Mostrar contraseña'">
        <i x-show="!show" data-lucide="eye" class="w-4 h-4"></i>
        <i x-show="show" data-lucide="eye-off" class="w-4 h-4"></i>
    </button>
</div>
@else
<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm']) !!}>
@endif
