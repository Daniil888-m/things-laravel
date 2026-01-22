<x-app-layout>
    <div class="max-w-2xl mx-auto p-6">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold">Edit place</h1>
            <a href="{{ route('places.index') }}" class="text-indigo-600 hover:underline">Back</a>
        </div>

        <div class="bg-white shadow rounded p-6">
            <form method="POST" action="{{ route('places.update', $place) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm font-medium mb-1">Name</label>
                    <input name="name" required value="{{ $place->name }}"
                        class="w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Description</label>
                    <textarea name="description" rows="4"
                        class="w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">{{ $place->description }}</textarea>
                </div>

                <div class="flex items-center gap-6">
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="repair" class="rounded border-gray-300"
                            {{ $place->repair ? 'checked' : '' }}>
                        <span>Repair</span>
                    </label>

                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="work" class="rounded border-gray-300"
                            {{ $place->work ? 'checked' : '' }}>
                        <span>Work</span>
                    </label>
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="px-4 py-2 rounded bg-indigo-600 text-white hover:bg-indigo-700">
                        Update
                    </button>

                    <a href="{{ route('places.index') }}" class="px-4 py-2 rounded bg-gray-200 hover:bg-gray-300">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
