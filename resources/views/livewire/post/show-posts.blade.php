<div>
    <p class="text-gray-900 dark:text-white p-2 m-2 text-center">
        hola mi mundo
    </p>

    <p class="text-gray-900 dark:text-white p-2 m-2 text-center">
        {{ $title }} 
    </p>
    
    <br>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 p-4">
        <!-- Columna Izquierda -->
    <div class="w-full bg-gray-50 dark:bg-gray-800 p-4 rounded-lg shadow min-h-0 border border-gray-200 dark:border-gray-700 min-h-0 overflow-hidden">
            {{ $searchu }} | {{ $trecodu }}  registros
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">users</h3>
            <input type="text" wire:model.live.debounce.400ms="searchu" class="bg-gray-800 text-xs mb-4 p-1 border border-gray-300 rounded-md w-full" placeholder="Buscar usuarios...">
            <div class="space-y-2 text-sm">
                @foreach ($users as $user)
                    <div class="p-2 bg-white dark:bg-gray-700 rounded-md shadow">
                        <p class="text-gray-900 dark:text-white">ID: {{ $user->id }} -
                        Name: {{ $user->name }} -
                        Email: {{ $user->email }} </p>
                            @if ($user->status)
                            <span class="text-green-300">{{ $user->status }}</span>
                            @else                          
                            <span class="text-red-300">{{ $user->status }}</span>
                                
                            @endif

                    </div>
                    
                @endforeach

                <div class="pt-2 w-full overflow-auto">
                    <div class="flex justify-center whitespace-nowrap text-sm">
                        {{-- Mostrar menos páginas alrededor y usar estilo compacto --}}
                        {{ $users->onEachSide(1)->links() }}
                    </div>
                </div>

            </div>
        </div>

    <!-- Columna Derecha -->
    <div class="w-full bg-gray-50 dark:bg-gray-800 p-4 rounded-lg shadow border border-gray-200 dark:border-gray-700 min-h-0 overflow-hidden">
                {{ $searchp }} | {{ $trecodp }} registros
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Post</h3>
                <input type="text" wire:model.live.debounce.400ms="searchp" 
                    class="bg-gray-800 text-xs mb-4 p-1 border border-gray-300 rounded-md w-full" 
                    placeholder="Buscar publicaciones...">

            <div class="space-y-2 text-xs">
                    @foreach($posts as $post)
                            <p>   {{ $post->id }} -
                            <span class="text-cyan-300">{{ $post->user->id }}</span>
                            <span class="text-blue-300 cursor-pointer animate__animated animate__rotateIn animate__repeat-1">
                                {{ $post->user->name }}
                            </span> -
                            <span class="text-lime-300">{{ $post->title }} </span>
                            <span x-data="{ expanded: false }" class="inline-flex items-center gap-1">
                                <span class="text-pink-500">
                                    <span x-show="!expanded">{{ \Illuminate\Support\Str::words($post->body, 4) }}</span>
                                    <span x-show="expanded" x-cloak>{{ $post->body }}</span>
                                </span>
                                @if (str_word_count($post->body) > 4)
                                    <button @click="expanded = !expanded" 
                                            x-text="expanded ? 'menos' : 'más'"
                                            class="text-xs px-1 rounded bg-gray-700 text-gray-300 hover:bg-gray-600">
                                    </button>
                                @endif
                            </span>
                            {{ $post->created_at }} - {{ $post->updated_at }}</p>
                    @endforeach
                <div class="pt-2 w-full overflow-auto">
                    <div class="flex justify-center whitespace-nowrap text-sm">
                        {{-- Mostrar menos páginas alrededor y usar estilo compacto --}}
                        {{ $posts->onEachSide(1)->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>


    <br>
    <div class="flow-root">
        <ul role="list" class="divide-y divide-gray-200 dark:divide-gray-700">


</div>
