<x-app-layout>
    <div class="max-w-2xl mx-auto p-6">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold">Give thing to user</h1>
            <a href="{{ route('usings.index') }}" class="text-indigo-600 hover:underline">Back</a>
        </div>

        <div class="bg-white shadow rounded p-6">
            <form method="POST" action="{{ route('usings.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium mb-1">Thing (only yours)</label>
                    <select name="thing_id" required
                        class="w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        @foreach ($things as $t)
                            <option value="{{ $t->id }}">{{ $t->name }}</option>
                        @endforeach
                    </select>
                    @if ($things->isEmpty())
                        <p class="text-sm text-red-600 mt-2">You have no things yet. Create a thing first.</p>
                    @endif
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">User</label>
                    <select name="user_id" required
                        class="w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Place</label>
                    <select name="place_id" required
                        class="w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        @foreach ($places as $p)
                            <option value="{{ $p->id }}">{{ $p->name }}</option>
                        @endforeach
                    </select>
                    @if ($places->isEmpty())
                        <p class="text-sm text-red-600 mt-2">No places yet. Create a place first.</p>
                    @endif
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Amount</label>
                    <input type="number" name="amount" value="1" min="1" required
                        class="w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="px-4 py-2 rounded bg-indigo-600 text-white hover:bg-indigo-700"
                        {{ $things->isEmpty() || $places->isEmpty() ? 'disabled' : '' }}>
                        Save
                    </button>

                    <a href="{{ route('usings.index') }}" class="px-4 py-2 rounded bg-gray-200 hover:bg-gray-300">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
