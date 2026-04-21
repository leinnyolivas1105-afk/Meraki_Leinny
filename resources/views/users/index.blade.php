<x-app-layout>
    <x-slot name="title">Usuarios</x-slot>

    @if(auth()->user()->role === 'admin')
        <div class="bg-white overflow-hidden shadow-sm rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold">Lista de Usuarios</h3>
                    <a href="{{ route('users.create') }}" class="bg-fuchsia-600 text-white px-4 py-2 rounded hover:bg-fuchsia-700">Añadir Usuario</a>
                </div>

                <table class="min-w-full bg-white">
                    <thead>
                        <tr>
                            <th class="py-2 px-4 border-b">Nombre</th>
                            <th class="py-2 px-4 border-b">Email</th>
                            <th class="py-2 px-4 border-b">Rol</th>
                            <th class="py-2 px-4 border-b">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td class="py-2 px-4 border-b">{{ $user->name }}</td>
                                <td class="py-2 px-4 border-b">{{ $user->email }}</td>
                                <td class="py-2 px-4 border-b">{{ ucfirst($user->role) }}</td>
                                <td class="py-2 px-4 border-b">
                                    <a href="{{ route('users.edit', $user) }}" class="text-blue-600 hover:text-blue-800">Editar</a>
                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline" onsubmit="return confirm('¿Estás seguro de eliminar este usuario?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 ml-2">Eliminar</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="space-y-6">
            <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Mi perfil</h3>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="rounded-3xl border border-fuchsia-100 bg-fuchsia-50 p-5">
                        <p class="text-sm font-medium text-fuchsia-700">Nombre</p>
                        <p class="mt-2 text-slate-900">{{ $user->name }}</p>
                    </div>
                    <div class="rounded-3xl border border-fuchsia-100 bg-fuchsia-50 p-5">
                        <p class="text-sm font-medium text-fuchsia-700">Email</p>
                        <p class="mt-2 text-slate-900">{{ $user->email }}</p>
                    </div>
                    <div class="rounded-3xl border border-fuchsia-100 bg-fuchsia-50 p-5 sm:col-span-2">
                        <p class="text-sm font-medium text-fuchsia-700">Rol</p>
                        <p class="mt-2 text-slate-900">{{ ucfirst($user->role) }}</p>
                    </div>
                </div>
                <div class="mt-6">
                    <a href="{{ route('users.edit', $user) }}" class="inline-flex items-center rounded-full bg-fuchsia-600 px-4 py-2 text-white hover:bg-fuchsia-700">Editar mi perfil</a>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Promociones disponibles</h3>
                <table class="min-w-full bg-white">
                    <thead>
                        <tr>
                            <th class="py-2 px-4 border-b">Título</th>
                            <th class="py-2 px-4 border-b">Descripción</th>
                            <th class="py-2 px-4 border-b">Descuento (%)</th>
                            <th class="py-2 px-4 border-b">Inicio</th>
                            <th class="py-2 px-4 border-b">Fin</th>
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
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</x-app-layout>
