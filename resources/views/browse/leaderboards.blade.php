@extends('layout')

@section('content')
    @include('partials.filters')
    @include('browse.discipline')

    <section>
        <p class="page-kicker">{{ $side === 'women' ? 'Women\'s T20 internationals' : 'Men\'s T20 internationals' }}</p>
        <h2 class="page-title">{{ $view === 'bowling' ? 'Most wickets' : 'Most runs' }}</h2>
        <p class="page-lead">
            @if ($competition === '' && $season === '')
                Full T20 international record from every match in this dataset.
            @else
                From the selected competition and season.
            @endif
            @if ($view === 'bowling')
                A player with no balls in these matches is left off the bowling list.
            @endif
        </p>
    </section>

    @include('browse.player-table')
@endsection
