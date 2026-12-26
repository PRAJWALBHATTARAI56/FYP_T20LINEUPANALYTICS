@extends('layout')

@section('content')
    @include('partials.filters')
    @include('browse.discipline')

    <section class="card overflow-hidden">
        <div class="px-5 pt-5">
            <p class="page-kicker">{{ $view === 'bowling' ? 'Bowling' : 'Batting' }}</p>
            <h2 class="page-title">Players</h2>
            <p class="page-lead">
                @if ($competition === '' && $season === '')
                    Full T20 international record from every match in this dataset.
                @else
                    Counted from the selected competition and season.
                @endif
            </p>
        </div>
        <div class="mt-4">
            @include('browse.player-table')
        </div>
    </section>
@endsection
