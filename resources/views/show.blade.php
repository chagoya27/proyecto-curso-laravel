<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard') }}
            </h2>

            <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                {{ __('Regresar') }}
            </a>
        </div>
    </x-slot>


    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <form method="POST" action="{{ route('peliculas.update',compact('pelicula')) }}" class="space-y-6">
                        @csrf
                        @method('PATCH')

                        <div>
                            <x-input-label for="name" :value="__('Nombre de la Película')" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" value="{{$pelicula->name}}" required autofocus />
                            <x-input-error class="mt-2" :messages="$errors->get('name')" />
                        </div>

                        <div>
                            <x-input-label for="director" :value="__('Director')" />
                            <x-text-input id="director" name="director" type="text" class="mt-1 block w-full" value="{{$pelicula->director}}" required />
                            <x-input-error class="mt-2" :messages="$errors->get('director')" />
                        </div>

                        <div class="max-w-xs">
                            <x-input-label for="tiempo" :value="__('Duración (minutos)')" />
                            <x-text-input id="tiempo" name="tiempo" type="number" class="mt-1 block w-full" value="{{$pelicula->tiempo}}" required />
                            <x-input-error class="mt-2" :messages="$errors->get('tiempo')" />
                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>
                                {{ __('Guardar Película') }}
                            </x-primary-button>
                        </div>
                    </form>

                    <br>
                    
                    <form method="POST" action="{{ route('peliculas.destroy', $pelicula) }}" onsubmit="return confirm('¿Estás seguro de que deseas eliminar esta película?');">
                        @csrf
                        @method('DELETE')
                        <x-danger-button type="submit">
                            {{ __('Eliminar Película') }}
                        </x-danger-button>
                    </form>

                </div>
            </div>
        </div>
    </div>


</x-app-layout>