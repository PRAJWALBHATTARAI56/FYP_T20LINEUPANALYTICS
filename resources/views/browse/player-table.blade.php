@if ($rows === [])
    @include('browse.empty', ['message' => $side === 'women' ? 'No women\'s players match this filter.' : 'No players match this filter.'])
@else
    <section class="{{ ($page ?? '') === 'players' ? '' : 'card' }} overflow-x-auto">
        <table class="data-table w-full min-w-[40rem] border-collapse text-sm">
            <thead>
            <tr class="table-head text-left text-xs">
                @if (($page ?? '') === 'leaderboards')
                    <th class="w-12 px-5 py-3.5">#</th>
                @endif
                <th class="px-5 py-3.5">Player</th>
                <th class="px-5 py-3.5">Team</th>
                <th class="px-5 py-3.5 text-right">Inns</th>
                @if ($view === 'bowling')
                    <th class="px-5 py-3.5 text-right">Wickets</th>
                    <th class="px-5 py-3.5 text-right">Balls</th>
                    <th class="px-5 py-3.5 text-right">Economy</th>
                @else
                    <th class="px-5 py-3.5 text-right">Runs</th>
                    <th class="px-5 py-3.5 text-right">Balls</th>
                    <th class="px-5 py-3.5 text-right">Strike rate</th>
                @endif
            </tr>
            </thead>
            <tbody>
            @foreach ($rows as $index => $row)
                <tr class="border-t border-line">
                    @if (($page ?? '') === 'leaderboards')
                        <td class="px-5 py-4 tabular-nums text-faint">{{ ($rankOffset ?? 0) + $index + 1 }}</td>
                    @endif
                    <td class="px-5 py-4 font-medium">{{ $row['name'] }}</td>
                    <td class="px-5 py-4 text-faint">
                        <span class="team-line">
                            @include('partials.team-mark', ['name' => $row['team'], 'size' => 'sm'])
                            <span>{{ $row['team'] }}</span>
                        </span>
                    </td>
                    <td class="px-5 py-4 text-right tabular-nums">{{ $row['inns'] }}</td>
                    @if ($view === 'bowling')
                        <td class="px-5 py-4 text-right tabular-nums">{{ $row['wickets'] }}</td>
                        <td class="px-5 py-4 text-right tabular-nums">{{ $row['legal'] }}</td>
                        <td class="px-5 py-4 text-right tabular-nums">{{ $row['economy'] === null ? '—' : $row['economy'] }}</td>
                    @else
                        <td class="px-5 py-4 text-right tabular-nums">{{ $row['runs'] }}</td>
                        <td class="px-5 py-4 text-right tabular-nums">{{ $row['balls'] }}</td>
                        <td class="px-5 py-4 text-right tabular-nums">{{ $row['strike'] === null ? '—' : $row['strike'] }}</td>
                    @endif
                </tr>
            @endforeach
            </tbody>
        </table>
    </section>
    @include('browse.pager')
@endif
