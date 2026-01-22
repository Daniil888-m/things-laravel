<p>Hello, {{ $thing->owner->name }}!</p>

<p>You created a new thing:</p>

<ul>
    <li><b>Name:</b> {{ $thing->name }}</li>
    <li><b>Description:</b> {{ $thing->description ?? '-' }}</li>
    <li><b>Warranty/Expiry:</b> {{ $thing->wrnt ?? '-' }}</li>
</ul>

<p>Storage App</p>
