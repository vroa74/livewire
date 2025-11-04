<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Componentes y Plugins Instalados
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Composer Packages -->
                    <div>
                        <h3 class="text-lg font-semibold mb-4 text-gray-900 dark:text-gray-100">
                            Laravel Boost y Paquetes Composer
                            <span class="ml-2 inline-flex items-center rounded-md bg-yellow-50 dark:bg-yellow-900/30 px-2 py-1 text-xs font-medium text-yellow-800 dark:text-yellow-300">
                                Boost ^1.6
                            </span>
                        </h3>
                        <div class="space-y-2">
                            <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300">Boost y Core:</h4>
                            <ul class="list-disc list-inside text-yellow-600 dark:text-yellow-400 ml-4 space-y-1">
                                <li>Laravel v{{ $laravelVersion = "12.36.1" }}</li>
                                <li>PHP v{{ $phpVersion = "8.3.26" }}</li>
                                <li>laravel/framework ^12.0</li>
                                <li>laravel/boost ^1.6 (Herramientas de desarrollo)</li>
                                <li>laravel/mcp ^0.3.2 (Model Context Protocol)</li>
                                <li>laravel/sanctum ^4.2.0</li>
                                <li>livewire/livewire ^3.6.4</li>
                            </ul>

                            <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mt-4">Utilidades:</h4>
                            <ul class="list-disc list-inside text-yellow-600 dark:text-yellow-400 ml-4 space-y-1">
                                <li>barryvdh/laravel-dompdf (PDF)</li>
                                <li>endroid/qr-code (Códigos QR)</li>
                            </ul>

                            <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300">Desarrollo y Testing:</h4>
                            <ul class="list-disc list-inside text-yellow-600 dark:text-yellow-400 ml-4 space-y-1">
                                <li>laravel/pint ^1.25.1 (Formateador de código)</li>
                                <li>laravel/sail ^1.47.0 (Docker)</li>
                                <li>pestphp/pest ^4.1.3 (Testing)</li>
                                <li>phpunit/phpunit ^12.4.1</li>
                                <li>fakerphp/faker ^1.23</li>
                            </ul>
                            
                            <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mt-4">Boost CLI Commands:</h4>
                            <div class="bg-gray-50 dark:bg-gray-900/50 rounded-md p-3 mt-2 font-mono text-sm">
                                <div class="text-emerald-600 dark:text-emerald-400">php artisan boost</div>
                                <div class="text-emerald-600/80 dark:text-emerald-400/80 ml-4">boost:check - Verificar estado del proyecto</div>
                                <div class="text-emerald-600/80 dark:text-emerald-400/80 ml-4">boost:install - Instalar nueva característica</div>
                                <div class="text-emerald-600/80 dark:text-emerald-400/80 ml-4">boost:update - Actualizar Boost</div>
                            </div>
                        </div>
                    </div>

                    <!-- NPM Packages -->
                    <div>
                        <h3 class="text-lg font-semibold mb-4 text-gray-900 dark:text-gray-100">
                            Paquetes NPM (JavaScript)
                            <span class="ml-2 inline-flex items-center rounded-md bg-green-50 dark:bg-green-900/30 px-2 py-1 text-xs font-medium text-green-700 dark:text-green-300">
                                npm
                            </span>
                        </h3>
                        <div class="space-y-2">
                            <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300">Dependencias:</h4>
                            <ul class="list-disc list-inside text-green-600 dark:text-green-400 ml-4 space-y-1">
                                <li>flowbite ^3.1.2</li>
                                <li>lucide ^0.552.0</li>
                                <li>remixicon ^4.7.0</li>
                                <li>sweetalert2 ^11.26.3</li>
                            </ul>

                            <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mt-4">Desarrollo:</h4>
                            <ul class="list-disc list-inside text-green-600 dark:text-green-400 ml-4 space-y-1">
                                <li>@tailwindcss/forms ^0.5.7</li>
                                <li>@tailwindcss/typography ^0.5.10</li>
                                <li>@tailwindcss/vite ^4.0.0</li>
                                <li>autoprefixer ^10.4.16</li>
                                <li>axios ^1.11.0</li>
                                <li>concurrently ^9.0.1</li>
                                <li>laravel-vite-plugin ^2.0.0</li>
                                <li>postcss ^8.4.32</li>
                                <li>tailwindcss ^3.4.0</li>
                                <li>vite ^7.0.7</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>