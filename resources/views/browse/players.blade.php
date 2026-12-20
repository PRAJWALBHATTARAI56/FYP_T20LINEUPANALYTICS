@extends('layout')

@section('content')
    @include('partials.filters')
    @include('browse.discipline')

    <section>
        <h2 class="text-xl font-semibold leading-snug">Players in these matches</h2>
        <p class="mt-2 max-w-2xl text-sm leading-6 text-faint">Each row is counted from the deliveries in the selected files. This is not a career list.</p>
    </section>

    @include('browse.player-table')
@endsection
