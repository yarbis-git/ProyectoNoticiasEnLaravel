<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Panel Editorial - Mis Propuestas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold">Historial de Documentos Enviados</h3>
                    <a href="{{ route('editor.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm shadow">
                        ✍️ Subir Nueva Propuesta
                    </a>
                </div>

                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="p-3 border">Fecha de Envío</th>
                            <th class="p-3 border">Eslogan / Título</th>
                            <th class="p-3 border">Archivo</th>
                            <th class="p-3 border">Versión</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($proposals as $proposal)
                            <tr>
                                <td class="p-3 border">{{ \Carbon\Carbon::parse($proposal->dateData)->format('d/m/Y H:i') }}</td>
                                <td class="p-3 border font-medium">{{ $proposal->slogan }}</td>
                                <td class="p-3 border">
                                    <a href="/uploads/pdf/{{ $proposal->archive }}" target="_blank" class="text-blue-600 hover:underline">
                                        📄 Ver PDF
                                    </a>
                                </td>
                                <td class="p-3 border"><span class="px-2 py-1 bg-gray-200 text-xs rounded">v{{ $proposal->version }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
