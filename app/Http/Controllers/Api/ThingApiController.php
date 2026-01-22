<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Thing;
use Illuminate\Http\Request;

class ThingApiController extends Controller
{
    public function index()
    {
        return Thing::where('master', auth()->id())
            ->orderByDesc('id')
            ->paginate(10);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'wrnt' => ['nullable', 'date'],
        ]);

        $data['master'] = auth()->id();

        return Thing::create($data);
    }

    public function show(Thing $thing)
    {
        abort_unless($thing->master === auth()->id(), 403);
        return $thing;
    }

    public function update(Request $request, Thing $thing)
    {
        abort_unless($thing->master === auth()->id(), 403);

        $data = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'wrnt' => ['nullable', 'date'],
        ]);

        $thing->update($data);

        return $thing;
    }

    public function destroy(Thing $thing)
    {
        abort_unless($thing->master === auth()->id(), 403);
        $thing->delete();

        return response()->json(['deleted' => true]);
    }
}
