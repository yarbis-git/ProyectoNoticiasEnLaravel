<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Portal de Noticias - Artículos Disponibles') }}
        </h2>
    </x-slot>

    <div class="py-4 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <form action="{{ route('dashboard') }}" method="GET" class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                <div class="flex items-center gap-2">
                    <label for="order" class="text-sm font-medium text-gray-700 dark:text-gray-300">Ordenar por:</label>
                    <select name="order" id="order" onchange="this.form.submit()" class="rounded-md shadow-sm border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="desc" {{ request('order') == 'desc' ? 'selected' : '' }}>Más recientes primero</option>
                        <option value="asc" {{ request('order') == 'asc' ? 'selected' : '' }}>Más antiguas primero</option>
                    </select>
                </div>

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

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(Auth::user()->role === 'editor')
                <div class="mb-6 p-4 bg-blue-50 dark:bg-blue-950/40 border-l-4 border-blue-600 rounded-r shadow-sm flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div>
                        <h3 class="text-sm font-bold text-blue-800 dark:text-blue-300 flex items-center gap-1.5">
                            <span>Herramientas Periodísticas</span>
                            <span class="px-2 py-0.5 bg-blue-100 dark:bg-blue-900 text-blue-700 dark:text-blue-300 text-[10px] rounded-full uppercase tracking-wider font-extrabold">Editor</span>
                        </h3>
                        <p class="text-xs text-blue-600 dark:text-blue-400 mt-0.5">Gestión de publicaciones de prensa y carga de evidencias en formato digital PDF.</p>
                    </div>
                    <div class="flex gap-3 w-full sm:w-auto">
                        <a href="{{ route('editor.index') }}" class="w-full sm:w-auto text-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-1.5 px-4 rounded text-xs shadow transition-colors">
                            📁 Ver Mis Propuestas
                        </a>
                        <a href="{{ route('editor.create') }}" class="w-full sm:w-auto text-center bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-1.5 px-4 rounded text-xs shadow transition-colors">
                            ✍️ Nueva Propuesta
                        </a>
                    </div>
                </div>
            @endif

            @if(Auth::user()->role === 'admin')
                <div class="mb-6 p-4 bg-red-50 dark:bg-red-950/30 border-l-4 border-red-600 rounded-r shadow-sm flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div>
                        <h3 class="text-sm font-bold text-red-800 dark:text-red-300 flex items-center gap-1.5">
                            <span>Consola de Control de Calidad</span>
                            <span class="px-2 py-0.5 bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-300 text-[10px] rounded-full uppercase tracking-wider font-extrabold">Admin</span>
                        </h3>
                        <p class="text-xs text-red-600 dark:text-red-400 mt-0.5">Auditoría perimetral de documentos pendientes y dictamen de publicaciones oficiales.</p>
                    </div>
                    <a href="{{ route('admin.index') }}" class="w-full sm:w-auto text-center bg-red-600 hover:bg-red-700 text-white font-bold py-1.5 px-4 rounded text-xs shadow transition-colors">
                        🔍 Evaluar Propuestas Pendientes
                    </a>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900 dark:text-gray-100">

                @if($publications->isEmpty())
                    <p class="text-center text-gray-500 dark:text-gray-400 py-8">No se encontraron noticias publicadas en el rango seleccionado.</p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($publications as $publication)
                            <article class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 shadow-sm flex flex-col justify-between bg-gray-50 dark:bg-gray-900">
                                <div>
                                    <span class="text-xs text-indigo-600 dark:text-indigo-400 font-semibold uppercase">Publicado</span>
                                    <h3 class="text-lg font-bold mt-1 text-gray-900 dark:text-white">
                                        {{ $publication->review->content->slogan ?? 'Sin título' }}
                                    </h3>

                                    <p class="text-sm mt-3">
                                        <button
                                            type="button"
                                            onclick="openPdfModal('{{ asset('uploads/pdf/' . $publication->review->content->archive) }}', '{{ addslashes($publication->review->content->slogan ?? 'Visualización de Documento') }}')"
                                            class="text-indigo-600 dark:text-indigo-400 hover:underline inline-flex items-center gap-1.5 font-medium text-left break-all"
                                        >
                                            <span>📄 Archivo fuente:</span>
                                            <span class="underline">{{ $publication->review->content->archive }}</span>
                                        </button>
                                    </p>
                                </div>
                                <div class="mt-4 pt-3 border-t border-gray-200 dark:border-gray-700 flex justify-between items-center text-xs text-gray-500">
                                    <span>Por: {{ $publication->review->content->editor->publicName ?? 'Redacción' }}</span>
                                    <span>{{ \Carbon\Carbon::parse($publication->datePublished)->format('d/m/Y H:i') }}</span>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="mt-6">
                        {{ $publications->appends(request()->query())->links() }}
                    </div>
                @endif

            </div>
        </div>
    </div>

    <div id="pdfModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity bg-gray-900 bg-opacity-75 dark:bg-opacity-85" onclick="closePdfModal()"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white dark:bg-gray-800 rounded-lg shadow-xl sm:my-8 sm:align-middle sm:max-w-5xl sm:w-full">

                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50">
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white truncate pr-6" id="modalPdfTitle">
                        Visualización de Documento
                    </h3>
                    <button type="button" onclick="closePdfModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 focus:outline-none text-2xl font-semibold">
                        &times;
                    </button>
                </div>

                <div class="bg-gray-100 dark:bg-gray-900 p-1" style="height: 78vh;">
                    <object
                        id="pdfObject"
                        data=""
                        type="application/pdf"
                        class="w-full h-full rounded shadow-inner"
                    >
                        <div class="flex flex-col items-center justify-center h-full text-center p-6 bg-white dark:bg-gray-800">
                            <svg class="w-12 h-12 text-red-500 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                            <p class="text-sm text-gray-700 dark:text-gray-300 font-medium mb-4">El visor de PDF integrado no es compatible con el navegador.</p>
                            <a id="pdfFallbackLink" href="" target="_blank" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition">
                                Abrir en Ventana Externa
                            </a>
                        </div>
                    </object>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openPdfModal(pdfUrl, slogan) {
            const modal = document.getElementById('pdfModal');
            const pdfObject = document.getElementById('pdfObject');
            const pdfFallbackLink = document.getElementById('pdfFallbackLink');
            const modalTitle = document.getElementById('modalPdfTitle');

            // Inyectar datos dinámicos en los atributos HTML
            modalTitle.textContent = slogan;
            pdfObject.data = pdfUrl;
            pdfFallbackLink.href = pdfUrl;

            // Renderizar quitando la propiedad de ocultación
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden'; // Evitar scroll del dashboard al leer
        }

        function closePdfModal() {
            const modal = document.getElementById('pdfModal');
            const pdfObject = document.getElementById('pdfObject');

            modal.classList.add('hidden');

            // Vaciar data remueve el recurso de la RAM de inmediato para agilizar el rendimiento
            pdfObject.data = '';
            document.body.style.overflow = 'auto'; // Devolver control al scroll de la página
        }

        // Evento global para cerrar el visor al presionar la tecla Escape (ESC)
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closePdfModal();
            }
        });
    </script>
</x-app-layout>
