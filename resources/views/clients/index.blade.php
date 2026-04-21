<x-app-layout>
    <x-slot name="title">Clientes</x-slot>

    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
        <div class="p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold">Lista de Clientes</h3>
                @if(auth()->user()->role === 'admin' || auth()->user()->role === 'employee')
                    <a href="{{ route('clients.create') }}" class="bg-fuchsia-600 text-white px-4 py-2 rounded hover:bg-fuchsia-700">Añadir Cliente</a>
                @endif
            </div>

            <table class="min-w-full bg-white">
                <thead>
            <tr>
                <th class="py-2 px-4 border-b">Nombre</th>
                <th class="py-2 px-4 border-b">Apellido</th> <th class="py-2 px-4 border-b">Teléfono</th>
                <th class="py-2 px-4 border-b">Cumpleaños</th> @if(auth()->user()->role === 'admin')
                <th class="py-2 px-4 border-b">Acciones</th>
            @endif
            </tr>
            </thead>
                <tbody>

                @foreach($clients as $client)

                <tr>

                    <td class="py-2 px-4 border-b">{{ $client->name }}</td>
                    <td class="py-2 px-4 border-b">{{ $client->last_name }}</td> {{-- Cambia 'last_name' por el nombre real en tu BD --}}
                    <td class="py-2 px-4 border-b">{{ $client->phone }}</td>
                    <td class="py-2 px-4 border-b">{{ $client->birthday }}</td> {{-- Cambia 'birthday' por el nombre real en tu BD --}}
            
                    @if(auth()->user()->role === 'admin')
                        <td class="py-2 px-4 border-b">

                            {{-- Aquí van tus botones de Editar y Eliminar --}}
                            <a href="{{ route('clients.edit', $client) }}" class="text-blue-600">Editar</a>
                            <form action="{{ route('clients.destroy', $client) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 ml-4" onclick="return confirm('¿Estás seguro de eliminar este cliente?')">Eliminar</button>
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

