@extends('layout')

@section('content')
    @include('partials.filters')

    <section>
        <p class="page-kicker">{{ $side === 'women' ? 'Women\'s sides' : 'Men\'s sides' }}</p>
        <h2 class="page-title">Teams</h2>
        <p class="page-lead">Runs and wickets are the innings totals in the selected matches.</p>
    </section>

    @if ($rows === [])
        @include('browse.empty', ['message' => $side === 'women' ? 'No women\'s teams match this filter.' : 'No teams match this filter.'])
    @else
        <section class="card overflow-x-auto">
            <table class="data-table w-full min-w-[36rem] border-collapse text-sm">
                <thead>
                <tr class="table-head text-left text-xs">
                    <th class="px-5 py-3.5">Team</th>
                    <th class="px-5 py-3.5 text-right">Matches</th>
                    <th class="px-5 py-3.5 text-right">Innings</th>
                    <th class="px-5 py-3.5 text-right">Runs</th>
                    <th class="px-5 py-3.5 text-right">Wickets</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($rows as $row)
                    <tr class="border-t border-line">
                        <td class="px-5 py-4">
                            <a href="{{ route('team', array_filter(['team' => $row['name'], 'side' => $side === 'women' ? 'women' : null, 'competition' => $competition, 'season' => $season])) }}" class="team-line text-link">
                                @include('partials.team-mark', ['name' => $row['name'], 'size' => 'md'])
                                <span>{{ $row['name'] }}</span>
                            </a>
                        </td>
                        <td class="px-5 py-4 text-right tabular-nums">{{ $row['matches'] }}</td>
                        <td class="px-5 py-4 text-right tabular-nums">{{ $row['innings'] }}</td>
                        <td class="px-5 py-4 text-right tabular-nums">{{ $row['runs'] }}</td>
                        <td class="px-5 py-4 text-right tabular-nums">{{ $row['wickets'] }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </section>
    @endif
@endsection
