<?php

namespace App\Http\Controllers;

use App\Models\Place;
use Illuminate\Http\Request;
use App\Events\PlaceCreated;

class PlaceController extends Controller
{
    public function index()
{
    $places = Place::orderByDesc('id')->paginate(10);
    return view('places.index', compact('places'));
}

    public function create()
    {
        return view('places.create');
    }

    public function store(Request $request)
    {
        $place = Place::create([
            'name' => $request->name,
            'description' => $request->description,
            'repair' => $request->has('repair'),
            'work' => $request->has('work'),
        ]);

		event(new PlaceCreated($place));

        return redirect()->route('places.index');
    }

    public function edit(Place $place)
    {
        return view('places.edit', compact('place'));
    }

    public function update(Request $request, Place $place)
    {
        $place->update([
            'name' => $request->name,
            'description' => $request->description,
            'repair' => $request->has('repair'),
            'work' => $request->has('work'),
        ]);

        return redirect()->route('places.index');
    }

    public function destroy(Place $place)
    {
        $place->delete();
        return redirect()->route('places.index');
    }
}
