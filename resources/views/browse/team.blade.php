@extends('layout')

@section('content')
    <section>
        <p class="text-xs text-faint"><a href="{{ $side === 'women' ? route('teams', ['side' => 'women']) : route('teams') }}" class="hover:text-ink">Teams</a></p>
        <h2 class="mt-2 text-xl font-semibold leading-snug">{{ $team['name'] }}</h2>
    </section>

    @foreach ($team['played'] as $item)
        <section class="rounded-md border border-line bg-card p-5">
            <h3 class="text-lg font-semibold">
                <a href="{{ route('matchups', array_filter(['side' => $side === 'women' ? 'women' : null, 'match' => $item['match']['id'], 'team' => $team['name']])) }}" class="hover:text-link">{{ $item['match']['title'] }}</a>
            </h3>
            <p class="mt-1 text-sm text-faint">{{ $item['match']['date'] }} · {{ $item['match']['venue'] }}</p>
            <p class="mt-3 text-2xl font-semibold tabular-nums">
                @if ($item['innings'])
                    {{ $item['innings']['runs'] }}<span class="ml-2 text-base font-medium text-faint">for {{ $item['innings']['wickets'] }}</span>
                @else
                    <span class="text-base font-medium text-faint">Did not bat in this file.</span>
                @endif
            </p>
            <ol class="mt-4 list-decimal space-y-1.5 pl-6 text-sm leading-6 marker:text-faint">
                @foreach ($item['xi'] as $name)
                    <li>{{ $name }}</li>
                @endforeach
            </ol>
        </section>
    @endforeach
@endsection
