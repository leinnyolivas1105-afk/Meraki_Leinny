<x-app-layout>
    <x-slot name="title">Promociones</x-slot>

    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
        <div class="p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold">Lista de Promociones</h3>
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('promotions.create') }}" class="bg-fuchsia-600 text-white px-4 py-2 rounded hover:bg-fuchsia-700">Añadir Promoción</a>
                @endif
            </div>

            <table class="min-w-full bg-white">
                <thead>
                    <tr>
                        <th class="py-2 px-4 border-b">Título</th>
                        <th class="py-2 px-4 border-b">Descripción</th>
                        <th class="py-2 px-4 border-b">Descuento (%)</th>
                        <th class="py-2 px-4 border-b">Fecha Inicio</th>
                        <th class="py-2 px-4 border-b">Fecha Fin</th>
                        @if(auth()->user()->role === 'admin')
                            <th class="py-2 px-4 border-b">Acciones</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($promotions as $promotion)
                        <tr>
                            <td class="py-2 px-4 border-b">{{ $promotion->title }}</td>
                            <td class="py-2 px-4 border-b">{{ $promotion->description }}</td>
                            <td class="py-2 px-4 border-b">{{ $promotion->discount_percentage }}%</td>
                            <td class="py-2 px-4 border-b">{{ $promotion->start_date }}</td>
                            <td class="py-2 px-4 border-b">{{ $promotion->end_date }}</td>
                            @if(auth()->user()->role === 'admin')
                                <td class="py-2 px-4 border-b">
                                    <a href="{{ route('promotions.edit', $promotion) }}" class="text-blue-600 hover:text-blue-800">Editar</a>
                                    <form action="{{ route('promotions.destroy', $promotion) }}" method="POST" class="inline" onsubmit="return confirm('¿Estás seguro de eliminar esta promoción?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 ml-2">Eliminar</button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>