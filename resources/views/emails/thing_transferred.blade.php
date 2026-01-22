@if ($role === 'owner')
    <p>Hello, {{ $using->thing->owner->name }}!</p>
    <p>You gave a thing to a user.</p>
@else
    <p>Hello, {{ $using->user->name }}!</p>
    <p>You received a thing from {{ $using->thing->owner->name }}.</p>
@endif

<ul>
    <li><b>Thing:</b> {{ $using->thing->name }}</li>
    <li><b>Place:</b> {{ $using->place->name }}</li>
    <li><b>Amount:</b> {{ $using->amount }}</li>
</ul>

<p>Storage App</p>
