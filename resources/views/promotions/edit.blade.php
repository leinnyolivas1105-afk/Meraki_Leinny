<x-app-layout>
    <x-slot name="title">Editar Promoción</x-slot>

    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
        <div class="p-6">
            <h3 class="text-lg font-semibold mb-4">Editar Promoción</h3>

            <form action="{{ route('promotions.update', $promotion) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="title" class="block text-sm font-medium text-gray-700">Título</label>
                    <input type="text" name="title" id="title" value="{{ old('title', $promotion->title) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    @error('title') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label for="description" class="block text-sm font-medium text-gray-700">Descripción</label>
                    <textarea name="description" id="description" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>{{ old('description', $promotion->description) }}</textarea>
                    @error('description') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label for="discount_percentage" class="block text-sm font-medium text-gray-700">Descuento (%)</label>
                    <input type="number" name="discount_percentage" id="discount_percentage" value="{{ old('discount_percentage', $promotion->discount_percentage) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" min="0" max="100">
                    @error('discount_percentage') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label for="start_date" class="block text-sm font-medium text-gray-700">Fecha Inicio</label>
                    <input type="date" name="start_date" id="start_date" value="{{ old('start_date', $promotion->start_date) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    @error('start_date') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label for="end_date" class="block text-sm font-medium text-gray-700">Fecha Fin</label>
                    <input type="date" name="end_date" id="end_date" value="{{ old('end_date', $promotion->end_date) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    @error('end_date') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="bg-fuchsia-600 text-white px-4 py-2 rounded hover:bg-fuchsia-700">Actualizar</button>
                <a href="{{ route('promotions.index') }}" class="ml-2 text-gray-600">Cancelar</a>
            </form>
        </div>
    </div>
</x-app-layout>