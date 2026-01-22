<?php

namespace App\Http\Controllers;

use App\Models\Thing;
use Illuminate\Http\Request;

class ThingController extends Controller
{
    public function index()
{
    $things = Thing::where('master', auth()->id())
        ->orderByDesc('id')
        ->paginate(10);

    return view('things.index', compact('things'));
}

    public function create()
    {
        return view('things.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'wrnt' => ['nullable', 'date'],
        ]);

        $thing = Thing::create([
    'name' => $request->name,
    'description' => $request->description,
    'wrnt' => $request->wrnt,
    'master' => auth()->id(),
]);

$thing->load('owner');

\Mail::to($thing->owner->email)->send(new \App\Mail\ThingCreatedMail($thing));

        return redirect()->route('things.index');
    }

    public function edit(Thing $thing)
    {
        abort_unless($thing->master === auth()->id(), 403);

        return view('things.edit', compact('thing'));
    }

    public function update(Request $request, Thing $thing)
    {
        abort_unless($thing->master === auth()->id(), 403);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'wrnt' => ['nullable', 'date'],
        ]);

        $thing->update([
            'name' => $request->name,
            'description' => $request->description,
            'wrnt' => $request->wrnt,
        ]);

        return redirect()->route('things.index');
    }

    public function destroy(Thing $thing)
    {
        abort_unless($thing->master === auth()->id(), 403);

        $thing->delete();

        return redirect()->route('things.index');
    }
}
