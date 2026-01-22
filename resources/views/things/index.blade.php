<x-app-layout>
    <div class="max-w-5xl mx-auto p-6">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold">Things</h1>

            <a href="{{ route('things.create') }}" class="px-4 py-2 rounded bg-indigo-600 text-white hover:bg-indigo-700">
                + Create thing
            </a>
        </div>

        <div class="bg-white shadow rounded overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3">Name</th>
                        <th class="p-3">Warranty / Expiry</th>
                        <th class="p-3 w-48">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($things as $thing)
                        <tr class="border-t">
                            <td class="p-3">
                                <div class="font-medium">{{ $thing->name }}</div>
                                @if ($thing->description)
                                    <div class="text-sm text-gray-600">{{ $thing->description }}</div>
                                @endif
                            </td>
                            <td class="p-3">
                                {{ $thing->wrnt ? \Illuminate\Support\Carbon::parse($thing->wrnt)->format('Y-m-d') : '-' }}
                            </td>
                            <td class="p-3">
                                <div class="flex gap-2">
                                    <a href="{{ route('things.edit', $thing) }}"
                                        class="px-3 py-1 rounded bg-gray-200 hover:bg-gray-300">
                                        Edit
                                    </a>

                                    <form method="POST" action="{{ route('things.destroy', $thing) }}"
                                        onsubmit="return confirm('Delete this thing?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="px-3 py-1 rounded bg-red-600 text-white hover:bg-red-700">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="p-6 text-gray-600" colspan="3">No things yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="p-4">
                {{ $things->links() }}
            </div>
        </div>

        <div class="mt-6 text-sm text-gray-600">
            Tip: create a thing first, then go to <b>Usings</b> to give it to another user.
        </div>
    </div>
</x-app-layout>
