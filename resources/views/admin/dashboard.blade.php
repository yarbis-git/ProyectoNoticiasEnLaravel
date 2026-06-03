<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Módulo de Administración - Control de Calidad') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-6 text-gray-700">Propuestas de Noticias Pendientes de Evaluar</h3>

                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if($pendingProposals->isEmpty())
                    <p class="text-gray-500 text-center py-4">No hay propuestas pendientes de revisión en este momento.</p>
                @else
                    <div class="space-y-6">
                        @foreach($pendingProposals as $proposal)
                            <div class="border rounded-lg p-4 bg-gray-50 shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center">
                                <div class="mb-4 md:mb-0 max-w-xl">
                                    <span class="text-xs font-bold text-blue-600 uppercase tracking-wider">Editor: {{ $proposal->editor_name }}</span>
                                    <h4 class="text-base font-semibold text-gray-900 mt-1">{{ $proposal->slogan }}</h4>
                                    <p class="text-xs text-gray-500 mt-1">Enviado el: {{ \Carbon\Carbon::parse($proposal->dateData)->format('d/m/Y H:i') }}</p>
                                    <a href="/uploads/pdf/{{ $proposal->archive }}" target="_blank" class="inline-block mt-2 text-sm text-red-600 hover:underline font-medium">
                                        📥 Examinar Adjunto PDF
                                    </a>
                                </div>

                                <form action="{{ route('admin.review', $proposal->idContent) }}" method="POST" class="w-full md:w-auto bg-white p-3 rounded border">
                                    @csrf
                                    <div class="mb-2">
                                        <label class="block text-xs font-bold text-gray-700">Comentarios u Observaciones:</label>
                                        <input type="text" name="comments" placeholder="Ej. Datos validados." class="text-xs border rounded w-full p-1 mt-1">
                                    </div>
                                    <div class="flex gap-2">
                                        <button type="submit" name="approve" value="1" class="bg-green-600 hover:bg-green-700 text-white text-xs font-bold py-1.5 px-3 rounded shadow">
                                            ✅ Aprobar y Publicar
                                        </button>
                                        <button type="submit" name="approve" value="0" class="bg-red-600 hover:bg-red-700 text-white text-xs font-bold py-1.5 px-3 rounded shadow">
                                            ❌ Rechazar
                                        </button>
                                    </div>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
