@extends('layout')

@section('content')
    @include('partials.filters')
    @include('browse.discipline')

    <section>
        <h2 class="text-xl font-semibold leading-snug">{{ $view === 'bowling' ? 'Most wickets' : 'Most runs' }}</h2>
        <p class="mt-2 max-w-2xl text-sm leading-6 text-faint">Ranked from the same deliveries. A player with no balls in this folder is left off the bowling list.</p>
    </section>

    @include('browse.player-table')
@endsection
