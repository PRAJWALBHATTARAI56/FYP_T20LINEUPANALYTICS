@extends('layout')

@section('content')
    @include('partials.filters')

    @if ($matches === [])
        @include('browse.empty', ['message' => $side === 'women' ? 'No women\'s matches are in this folder.' : 'No matches match this filter.'])
    @else
        <section>
            <p class="text-xs text-faint">{{ $competition !== '' ? $competition : 'All competitions' }}{{ $season !== '' ? ' · '.$season : '' }}</p>
            <h2 class="mt-2 text-xl font-semibold leading-snug">Competitions in this folder</h2>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-faint">Match totals and XIs counted from the Cricsheet files stored with this project.</p>
        </section>

        <section class="grid grid-cols-2 gap-3 lg:grid-cols-4">
            @foreach ([
                'Matches' => $glance['matches'],
                'Teams' => $glance['teams'],
                'Players' => $glance['players'],
                'Average 1st innings' => $glance['average'] === null ? '—' : $glance['average'],
            ] as $label => $value)
                <div class="rounded-md border border-line bg-card px-5 py-4">
                    <p class="text-xs text-faint">{{ $label }}</p>
                    <p class="mt-2 text-3xl font-semibold tabular-nums leading-none">{{ $value }}</p>
                </div>
            @endforeach
        </section>

        <section class="overflow-x-auto rounded-md border border-line bg-card">
            <table class="w-full min-w-[40rem] border-collapse text-sm">
                <thead>
                <tr class="border-b border-line text-left text-xs text-faint">
                    <th class="px-4 py-3 font-medium">Date</th>
                    <th class="px-4 py-3 font-medium">Match</th>
                    <th class="px-4 py-3 font-medium">Competition</th>
                    <th class="px-4 py-3 text-right font-medium">1st innings</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($matches as $match)
                    <tr class="border-b border-line last:border-b-0">
                        <td class="px-4 py-3 tabular-nums text-faint">{{ $match['date'] }}</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('matchups', array_filter(['side' => $side === 'women' ? 'women' : null, 'match' => $match['id']])) }}" class="hover:text-link">{{ $match['title'] }}</a>
                            <p class="text-xs text-faint">{{ $match['venue'] }}</p>
                        </td>
                        <td class="px-4 py-3">{{ $match['event'] }}</td>
                        <td class="px-4 py-3 text-right tabular-nums">
                            @if (isset($match['innings'][0]))
                                {{ $match['innings'][0]['runs'] }} for {{ $match['innings'][0]['wickets'] }}
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </section>
    @endif
@endsection
