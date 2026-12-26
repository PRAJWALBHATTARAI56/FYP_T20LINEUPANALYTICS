@extends('layout')

@section('content')
    @include('partials.filters')

    @if ($matches === [])
        @include('browse.empty', ['message' => $side === 'women' ? 'No women\'s matches match this filter.' : 'No matches match this filter.'])
    @else
        <section>
            <p class="page-kicker">{{ $side === 'women' ? 'Women\'s T20 internationals' : 'Men\'s T20 internationals' }}</p>
            <h2 class="page-title">Competition</h2>
            <p class="page-lead">Recent matches, with the innings totals from each game.</p>
        </section>

        <section class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            @foreach ([
                'Matches' => $glance['matches'],
                'Teams' => $glance['teams'],
                'Players' => $glance['players'],
                'Average 1st innings' => $glance['average'] === null ? '—' : $glance['average'],
            ] as $label => $value)
                <div class="card tilt px-5 py-4">
                    <p class="text-sm text-faint">{{ $label }}</p>
                    <p class="mt-2 text-[32px] font-semibold tabular-nums leading-none tracking-tight">{{ $value }}</p>
                </div>
            @endforeach
        </section>

        <section class="card overflow-x-auto">
            <table class="data-table w-full min-w-[44rem] border-collapse text-sm">
                <thead>
                <tr class="table-head text-left text-xs">
                    <th class="px-5 py-3.5">Date</th>
                    <th class="px-5 py-3.5">Match</th>
                    <th class="px-5 py-3.5">Competition</th>
                    <th class="px-5 py-3.5 text-right">Score</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($pageMatches as $match)
                    <tr class="border-t border-line">
                        <td class="px-5 py-4 tabular-nums text-faint">{{ $match['date'] }}</td>
                        <td class="px-5 py-4">
                            <a href="{{ route('matchups', array_filter(['side' => $side === 'women' ? 'women' : null, 'match' => $match['id']])) }}" class="team-line text-link">
                                @include('partials.team-mark', ['name' => $match['teams'][0], 'size' => 'sm'])
                                @include('partials.team-mark', ['name' => $match['teams'][1], 'size' => 'sm'])
                                <span>{{ $match['title'] }}</span>
                            </a>
                            <p class="mt-0.5 text-xs text-faint">{{ $match['venue'] }}</p>
                        </td>
                        <td class="px-5 py-4 text-faint">{{ $match['event'] }}</td>
                        <td class="px-5 py-4 text-right tabular-nums">
                            @if ($match['innings'] === [])
                                —
                            @else
                                @foreach ($match['innings'] as $innings)
                                    <p class="team-line justify-end">
                                        @include('partials.team-mark', ['name' => $innings['team'], 'size' => 'sm'])
                                        <span>{{ $innings['team'] }} {{ $innings['runs'] }}/{{ $innings['wickets'] }}</span>
                                    </p>
                                @endforeach
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </section>
        @include('browse.pager')
    @endif
@endsection
