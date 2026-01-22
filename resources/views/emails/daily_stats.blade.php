<h2>Daily stats for {{ $date }}</h2>

<ul>
    <li><b>Things created:</b> {{ $thingsCreated }}</li>
    <li><b>Places created:</b> {{ $placesCreated }}</li>
    <li><b>Transfers (usings) created:</b> {{ $usingsCreated }}</li>
</ul>

<h3>Top givers</h3>
<ul>
    @forelse($topGivers as $u)
        <li>{{ $u->name }} — {{ $u->cnt }}</li>
    @empty
        <li>None</li>
    @endforelse
</ul>

<h3>Top receivers</h3>
<ul>
    @forelse($topReceivers as $u)
        <li>{{ $u->name }} — {{ $u->cnt }}</li>
    @empty
        <li>None</li>
    @endforelse
</ul>

<p>Storage App</p>
