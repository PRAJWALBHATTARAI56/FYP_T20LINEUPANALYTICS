@extends('layout')

@section('content')
    <section>
        <p class="page-kicker"><a href="{{ $side === 'women' ? route('teams', ['side' => 'women']) : route('teams') }}" class="text-link">Teams</a></p>
        <h2 class="page-title team-line">
            @include('partials.team-mark', ['name' => $team['name'], 'size' => 'lg'])
            <span>{{ $team['name'] }}</span>
        </h2>
        <p class="page-lead">Each card is one match, with the XI used in that game.</p>
    </section>

    @foreach ($team['played'] as $item)
        <section class="card tilt p-5">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h3 class="text-lg font-semibold">
                        <a href="{{ route('matchups', array_filter(['side' => $side === 'women' ? 'women' : null, 'match' => $item['match']['id'], 'team' => $team['name']])) }}" class="team-line text-link">
                            @include('partials.team-mark', ['name' => $item['match']['teams'][0], 'size' => 'sm'])
                            @include('partials.team-mark', ['name' => $item['match']['teams'][1], 'size' => 'sm'])
                            <span>{{ $item['match']['title'] }}</span>
                        </a>
                    </h3>
                    <p class="mt-1 text-sm text-faint">{{ $item['match']['date'] }} · {{ $item['match']['venue'] }}</p>
                </div>
                <p class="text-2xl font-semibold tabular-nums tracking-tight">
                    @if ($item['innings'])
                        {{ $item['innings']['runs'] }}/{{ $item['innings']['wickets'] }}
                    @else
                        <span class="text-base font-medium text-faint">Did not bat</span>
                    @endif
                </p>
            </div>
            <ol class="mt-4 grid list-decimal grid-cols-1 gap-x-8 gap-y-1.5 pl-6 text-sm leading-6 marker:text-faint sm:grid-flow-col sm:grid-cols-2 sm:grid-rows-6">
                @foreach ($item['xi'] as $name)
                    <li>{{ $name }}</li>
                @endforeach
            </ol>
        </section>
    @endforeach
    @include('browse.pager')
@endsection
