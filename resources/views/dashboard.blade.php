<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xs text-gray-300 leading-tight">
            {{ __('Dashboard') }} - 
            <span class="text-green-300">
            {{ config('app.name') }}</span> - 
            <span>{{ config('app.faker_locale') }}</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                {{-- <x-welcome /> --}}
                @livewire('post.ShowPosts', ['title' => 'Listado de Posts'])
            </div>
        </div>
    </div>
</x-app-layout>
