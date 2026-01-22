<x-app-layout>
    <div class="max-w-5xl mx-auto p-6">
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-2xl font-semibold">{{ $title }}</h1>

            <a href="{{ route('usings.index') }}" class="text-indigo-600 hover:underline">
                Back to Usings
            </a>
        </div>

        <div class="flex gap-3 mb-6">
            <a href="{{ route('usings.issued') }}" class="text-indigo-600 hover:underline">Issued</a>
        </div>

        <div class="bg-white shadow rounded overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3">Thing</th>
                        <th class="p-3">From (owner)</th>
                        <th class="p-3">Place</th>
                        <th class="p-3">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($usings as $u)
                        <tr class="border-t">
                            <td class="p-3 font-medium">{{ $u->thing?->name ?? '-' }}</td>
                            <td class="p-3">{{ $u->thing?->owner?->name ?? '-' }}</td>
                            <td class="p-3">{{ $u->place?->name ?? '-' }}</td>
                            <td class="p-3">{{ $u->amount }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="p-6 text-gray-600" colspan="4">Nothing received yet.</td>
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
