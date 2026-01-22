<x-app-layout>
    <div class="max-w-5xl mx-auto p-6">
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-2xl font-semibold">{{ $title }}</h1>

            <a href="{{ route('usings.create') }}" class="px-4 py-2 rounded bg-indigo-600 text-white hover:bg-indigo-700">
                + Give thing
            </a>
        </div>

        <div class="flex gap-3 mb-6">
            <a href="{{ route('usings.index') }}" class="text-indigo-600 hover:underline">Back to Usings</a>
            <a href="{{ route('usings.received') }}" class="text-indigo-600 hover:underline">Received</a>
        </div>

        <div class="bg-white shadow rounded overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3">Thing</th>
                        <th class="p-3">To user</th>
                        <th class="p-3">Place</th>
                        <th class="p-3">Amount</th>
                        <th class="p-3 w-40">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($usings as $u)
                        <tr class="border-t">
                            <td class="p-3 font-medium">{{ $u->thing?->name ?? '-' }}</td>
                            <td class="p-3">{{ $u->user?->name ?? '-' }}</td>
                            <td class="p-3">{{ $u->place?->name ?? '-' }}</td>
                            <td class="p-3">{{ $u->amount }}</td>
                            <td class="p-3">
                                <form method="POST" action="{{ route('usings.destroy', $u) }}"
                                    onsubmit="return confirm('Revoke this using?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-3 py-1 rounded bg-red-600 text-white hover:bg-red-700">
                                        Revoke
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="p-6 text-gray-600" colspan="5">No issued usings yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="p-4">
                {{ $usings->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
