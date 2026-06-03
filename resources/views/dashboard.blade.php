<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Portal de Noticias - Artículos Disponibles') }}
        </h2>
    </x-slot>

    <!-- Navbar de Filtros y Ordenamiento -->
    <div class="py-4 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <form action="{{ route('dashboard') }}" method="GET" class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                <!-- Sección de Ordenamiento -->
                <div class="flex items-center gap-2">
                    <label for="order" class="text-sm font-medium text-gray-700 dark:text-gray-300">Ordenar por:</label>
                    <select name="order" id="order" onchange="this.form.submit()" class="rounded-md shadow-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="desc" {{ request('order') == 'desc' ? 'selected' : '' }}>Más recientes primero</option>
                        <option value="asc" {{ request('order') == 'asc' ? 'selected' : '' }}>Más antiguas primero</option>
                    </select>
                </div>

                <!-- Sección de Filtros de Fecha -->
                <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                    <div class="flex items-center gap-2">
                        <label for="date_from" class="text-sm font-medium text-gray-700 dark:text-gray-300">Desde:</label>
                        <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}" class="rounded-md shadow-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div class="flex items-center gap-2">
                        <label for="date_to" class="text-sm font-medium text-gray-700 dark:text-gray-300">Hasta:</label>
                        <input type="date" name="date_to" id="date_to" value="{{ request('date_to') }}" class="rounded-md shadow-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        Filtrar
                    </button>

                    @if(request()->hasAny(['order', 'date_from', 'date_to']))
                        <a href="{{ route('dashboard') }}" class="text-sm text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300 underline">
                            Limpiar filtros
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Contenedor Principal de Noticias -->
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900 dark:text-gray-100">

                @if($publications->isEmpty())
                    <p class="text-center text-gray-500 dark:text-gray-400 py-8">No se encontraron noticias publicadas en el rango seleccionado.</p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($publications as $publication)
                            <article class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 shadow-sm flex flex-col justify-between bg-gray-50 dark:bg-gray-900">
                                <div>
                                    <span class="text-xs text-indigo-600 dark:text-indigo-400 font-semibold uppercase">Publicado</span>
                                    <!-- Acceso a los datos relacionados a través de la revisión y propuesta de contenido -->
                                    <h3 class="text-lg font-bold mt-1 text-gray-900 dark:text-white">
                                        {{ $publication->review->content->slogan ?? 'Sin título' }}
                                    </h3>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">
                                        Archivo fuente: {{ $publication->review->content->archive }}
                                    </p>
                                </div>
                                <div class="mt-4 pt-3 border-t border-gray-200 dark:border-gray-700 flex justify-between items-center text-xs text-gray-500">
                                    <span>Por: {{ $publication->review->content->editor->publicName ?? 'Redacción' }}</span>
                                    <span>{{ \Carbon\Carbon::parse($publication->datePublished)->format('d/m/Y H:i') }}</span>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <!-- Enlaces de paginación si se requiere -->
                    <div class="mt-6">
                        {{ $publications->appends(request()->query())->links() }}
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
