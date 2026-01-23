<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Place;
use Illuminate\Http\Request;

class PlaceApiController extends Controller
{
    public function index()
    {
        return Place::orderByDesc('id')->paginate(10);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'repair' => ['boolean'],
            'work' => ['boolean'],
        ]);

        $place =  Place::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'repair' => (bool)($data['repair'] ?? false),
            'work' => (bool)($data['work'] ?? false),
        ]);

		event(new PlaceCreated($place));

		return $place;
    }

    public function show(Place $place)
    {
        return $place;
    }

    public function update(Request $request, Place $place)
    {
        $data = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'repair' => ['boolean'],
            'work' => ['boolean'],
        ]);

        $place->update([
            'name' => $data['name'] ?? $place->name,
            'description' => array_key_exists('description', $data) ? $data['description'] : $place->description,
            'repair' => array_key_exists('repair', $data) ? (bool)$data['repair'] : $place->repair,
            'work' => array_key_exists('work', $data) ? (bool)$data['work'] : $place->work,
        ]);

        return $place;
    }

    public function destroy(Place $place)
    {
        $place->delete();
        return response()->json(['deleted' => true]);
    }
}
