@if ($rows === [])
    @include('browse.empty', ['message' => $side === 'women' ? 'No women\'s players are in this folder.' : 'No players match this filter.'])
@else
    <section class="overflow-x-auto rounded-md border border-line bg-card">
        <table class="w-full min-w-[40rem] border-collapse text-sm">
            <thead>
            <tr class="border-b border-line text-left text-xs text-faint">
                <th class="px-4 py-3 font-medium">Player</th>
                <th class="px-4 py-3 font-medium">Team</th>
                <th class="px-4 py-3 text-right font-medium">Inns</th>
                @if ($view === 'bowling')
                    <th class="px-4 py-3 text-right font-medium">Wickets</th>
                    <th class="px-4 py-3 text-right font-medium">Balls</th>
                    <th class="px-4 py-3 text-right font-medium">Economy</th>
                @else
                    <th class="px-4 py-3 text-right font-medium">Runs</th>
                    <th class="px-4 py-3 text-right font-medium">Balls</th>
                    <th class="px-4 py-3 text-right font-medium">Strike rate</th>
                @endif
            </tr>
            </thead>
            <tbody>
            @foreach ($rows as $row)
                <tr class="border-b border-line last:border-b-0">
                    <td class="px-4 py-3">{{ $row['name'] }}</td>
                    <td class="px-4 py-3 text-faint">{{ $row['team'] }}</td>
                    <td class="px-4 py-3 text-right tabular-nums">{{ $row['inns'] }}</td>
                    @if ($view === 'bowling')
                        <td class="px-4 py-3 text-right tabular-nums">{{ $row['wickets'] }}</td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ $row['legal'] }}</td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ $row['economy'] === null ? '—' : $row['economy'] }}</td>
                    @else
                        <td class="px-4 py-3 text-right tabular-nums">{{ $row['runs'] }}</td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ $row['balls'] }}</td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ $row['strike'] === null ? '—' : $row['strike'] }}</td>
                    @endif
                </tr>
            @endforeach
            </tbody>
        </table>
    </section>
@endif
