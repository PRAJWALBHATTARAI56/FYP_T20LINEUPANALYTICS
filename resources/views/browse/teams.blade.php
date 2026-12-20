@extends('layout')

@section('content')
    @include('partials.filters')

    <section>
        <h2 class="text-xl font-semibold leading-snug">Teams</h2>
        <p class="mt-2 text-sm leading-6 text-faint">Runs and wickets are the innings totals in the selected files.</p>
    </section>

    @if ($rows === [])
        @include('browse.empty', ['message' => $side === 'women' ? 'No women\'s teams are in this folder.' : 'No teams match this filter.'])
    @else
        <section class="overflow-x-auto rounded-md border border-line bg-card">
            <table class="w-full min-w-[36rem] border-collapse text-sm">
                <thead>
                <tr class="border-b border-line text-left text-xs text-faint">
                    <th class="px-4 py-3 font-medium">Team</th>
                    <th class="px-4 py-3 text-right font-medium">Matches</th>
                    <th class="px-4 py-3 text-right font-medium">Innings</th>
                    <th class="px-4 py-3 text-right font-medium">Runs</th>
                    <th class="px-4 py-3 text-right font-medium">Wickets</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($rows as $row)
                    <tr class="border-b border-line last:border-b-0">
                        <td class="px-4 py-3">
                            <a href="{{ route('team', array_filter(['team' => $row['name'], 'side' => $side === 'women' ? 'women' : null, 'competition' => $competition, 'season' => $season])) }}" class="hover:text-link">{{ $row['name'] }}</a>
                        </td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ $row['matches'] }}</td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ $row['innings'] }}</td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ $row['runs'] }}</td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ $row['wickets'] }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </section>
    @endif
@endsection
