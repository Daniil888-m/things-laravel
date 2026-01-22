<?php

namespace App\Http\Controllers;

use App\Models\Using;
use App\Models\Thing;
use App\Models\Place;
use App\Models\User;
use Illuminate\Http\Request;

class UsingController extends Controller
{
    // список выдач ТОЛЬКО по моим вещам
    public function index()
    {
        $usings = Using::with(['thing', 'place', 'user'])
    ->whereHas('thing', fn ($q) => $q->where('master', auth()->id()))
    ->orderByDesc('id')
    ->paginate(10);

        return view('usings.index', [
            'title' => 'Usings (my things)',
            'usings' => $usings,
        ]);
    }

    // Я выдал
    public function issued()
    {
        $usings = Using::with(['thing', 'place', 'user'])
    ->whereHas('thing', fn ($q) => $q->where('master', auth()->id()))
    ->orderByDesc('id')
    ->paginate(10);

        return view('usings.list', [
            'title' => 'Issued (I gave)',
            'usings' => $usings,
        ]);
    }

    // Мне выдали
    public function received()
    {
        $usings = Using::with(['thing', 'place', 'user', 'thing.owner'])
    ->where('user_id', auth()->id())
    ->orderByDesc('id')
    ->paginate(10);

        return view('usings.received', [
            'title' => 'Received (given to me)',
            'usings' => $usings,
        ]);
    }

    public function create()
    {
        $things = Thing::where('master', auth()->id())->orderBy('name')->get();
        $places = Place::orderBy('name')->get();
        $users  = User::orderBy('name')->get();

        return view('usings.create', compact('things', 'places', 'users'));
    }

    public function store(Request $request)
{
    $request->validate([
        'thing_id' => ['required', 'exists:things,id'],
        'place_id' => ['required', 'exists:places,id'],
        'user_id'  => ['required', 'exists:users,id'],
        'amount'   => ['required', 'integer', 'min:1'],
    ]);

    // можно выдавать только свои вещи
    $thing = \App\Models\Thing::where('id', $request->thing_id)
        ->where('master', auth()->id())
        ->firstOrFail();

    // 1) создаём запись
    $using = \App\Models\Using::create([
        'thing_id' => $thing->id,
        'place_id' => $request->place_id,
        'user_id'  => $request->user_id,
        'amount'   => (int)$request->amount,
    ]);

    // 2) подгружаем связи для писем/ивента
    $using->load(['thing.owner', 'user', 'place']);

   if (!empty($using->thing->owner->email)) {
    \Mail::to($using->thing->owner->email)->send(new \App\Mail\ThingTransferredMail($using, 'owner'));
}

if (!empty($using->user->email)) {
    \Mail::to($using->user->email)->send(new \App\Mail\ThingTransferredMail($using, 'receiver'));
}

    // 4) broadcast всем онлайн (alert)
    event(new \App\Events\ThingGifted(
        $using->thing->name,
        $using->thing->owner->name,
        $using->user->name,
        (int)$using->amount
    ));

    return redirect()->route('usings.index');
}


    public function destroy(Using $using)
    {
        // удалять может только владелец вещи
        if ($using->thing->master !== auth()->id()) {
            abort(403);
        }

        $using->delete();
        return redirect()->route('usings.index');
    }
}
