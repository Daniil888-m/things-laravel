<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Using;
use App\Models\Thing;
use Illuminate\Http\Request;

class UsingApiController extends Controller
{
    public function index()
    {
        return Using::with(['thing', 'user', 'place'])
            ->whereHas('thing', fn($q) => $q->where('master', auth()->id()))
            ->orderByDesc('id')
            ->paginate(10);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'thing_id' => ['required', 'exists:things,id'],
            'place_id' => ['required', 'exists:places,id'],
            'user_id' => ['required', 'exists:users,id'],
            'amount' => ['required', 'integer', 'min:1'],
        ]);

        $thing = Thing::where('id', $data['thing_id'])
            ->where('master', auth()->id())
            ->firstOrFail();

        $using = Using::create([
            'thing_id' => $thing->id,
            'place_id' => $data['place_id'],
            'user_id' => $data['user_id'],
            'amount' => (int)$data['amount'],
        ]);

        $using->load(['thing.owner', 'user', 'place']);

        // если хочешь — можешь тут же дергать email и broadcast как в web store()
        // event(new \App\Events\ThingGifted(...));

        return $using;
    }

    public function show(Using $using)
    {
        $using->load(['thing.owner', 'user', 'place']);

        // смотреть можно только если ты владелец вещи
        abort_unless($using->thing->master === auth()->id(), 403);

        return $using;
    }

    public function destroy(Using $using)
    {
        abort_unless($using->thing->master === auth()->id(), 403);

        $using->delete();

        return response()->json(['deleted' => true]);
    }
}
