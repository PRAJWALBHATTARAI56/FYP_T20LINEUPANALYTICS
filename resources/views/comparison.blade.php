@extends('layout')

@section('content')
        <section>
            <p class="page-kicker">{{ ($match['source'] ?? '') === 'cricsheet' ? ($match['event'] ?? 'T20 international') : 'Saved example' }}</p>
            <h2 class="page-title team-line">
                @if (!empty($match['sides']) && count($match['sides']) === 2)
                    @foreach (array_keys($match['sides']) as $sideName)
                        @include('partials.team-mark', ['name' => $sideName, 'size' => 'lg'])
                    @endforeach
                @endif
                <span>{{ $match['title'] }}</span>
            </h2>
            <p class="page-lead">
                @if (($match['source'] ?? '') === 'cricsheet')
                    {{ $match['date'] ?? '' }}@if (!empty($match['venue'])) · {{ $match['venue'] }}@endif.
                    {{ $player['name'] }} is taken out{{ $standIn ? ', and '.$standIn.' comes in' : '' }}.
                @else
                    Saved example figures. {{ $player['name'] }} is taken out{{ $standIn ? ', and '.$standIn.' comes in' : '' }}.
                @endif
            </p>
        </section>

        @if (!empty($match['scoreboard']))
            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                @foreach ($match['scoreboard'] as $innings)
                    <div class="card tilt px-5 py-4 {{ ($innings['team'] ?? '') === $team ? 'ring-1 ring-link/30' : '' }}">
                        <p class="text-xs font-medium uppercase tracking-wide text-faint">{{ $innings['innings_no'] === 1 ? '1st innings' : ($innings['innings_no'] === 2 ? '2nd innings' : 'Innings '.$innings['innings_no']) }}</p>
                        <p class="mt-2 team-line text-lg font-semibold">
                            @include('partials.team-mark', ['name' => $innings['team'], 'size' => 'md'])
                            <span>{{ $innings['team'] }}</span>
                        </p>
                        <p class="mt-1 text-[28px] font-semibold tabular-nums leading-none tracking-tight">{{ $innings['runs'] }}/{{ $innings['wickets'] }}</p>
                    </div>
                @endforeach
            </section>
        @endif

        <section class="card px-5 py-4">
            <form method="post" action="{{ route('matchups') }}" class="space-y-3">
                @csrf
                @if (($side ?? 'men') === 'women')
                    <input type="hidden" name="side" value="women">
                @endif
                <div class="grid grid-cols-1 items-end gap-3 sm:grid-cols-2 lg:grid-cols-[minmax(0,1.2fr)_minmax(0,0.7fr)]">
                    <div class="min-w-0">
                        <label for="competition" class="mb-1 block text-xs font-medium text-faint">Competition</label>
                        <select id="competition" name="competition" onchange="this.form.submit()" class="select-chevron field pr-8">
                            <option value="">All competitions</option>
                            @foreach ($events as $event)
                                <option value="{{ $event }}" @selected($event === $competition)>{{ $event }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="min-w-0">
                        <label for="season" class="mb-1 block text-xs font-medium text-faint">Season</label>
                        <select id="season" name="season" onchange="this.form.submit()" class="select-chevron field pr-8">
                            <option value="">All seasons</option>
                            @foreach ($seasons as $item)
                                <option value="{{ $item }}" @selected($item === $season)>{{ $item }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 items-end gap-3 sm:grid-cols-2 lg:grid-cols-[minmax(19rem,1.65fr)_minmax(8.5rem,0.9fr)_minmax(11rem,1.15fr)_10.5rem]">
                    <div class="min-w-0">
                        <label for="match" class="mb-1 block text-xs font-medium text-faint">Match</label>
                        <select id="match" name="match" onchange="this.form.submit()" class="select-chevron field pr-8">
                            @php
                                $groups = [];
                                foreach ($matches as $item) {
                                    $label = $item['season'] ?? 'Samples';
                                    if ($label === '') {
                                        $label = 'Samples';
                                    }
                                    $groups[$label][] = $item;
                                }
                            @endphp
                            @foreach ($groups as $label => $items)
                                <optgroup label="{{ $label }}">
                                    @foreach ($items as $item)
                                        <option value="{{ $item['id'] }}" @selected($item['id'] === $match['id'])>{{ $item['title'] }}@if (!empty($item['date'])), {{ $item['date'] }}@endif</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </div>
                    <div class="min-w-0">
                        <label for="team" class="mb-1 block text-xs font-medium text-faint">Team</label>
                        <select id="team" name="team" onchange="this.form.submit()" class="select-chevron field pr-8">
                            @foreach ($teams as $name)
                                <option value="{{ $name }}" @selected($name === $team)>{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="min-w-0">
                        <label for="player" class="mb-1 block text-xs font-medium text-faint">Player out</label>
                        <select id="player" name="player" onchange="this.form.submit()" class="select-chevron field pr-8">
                            @foreach ($match['xi'] as $item)
                                <option value="{{ $item['name'] }}" @selected($item['name'] === $player['name'])>{{ $item['name'] }}@if ($item['role'] !== '') ({{ $item['role'] }})@endif</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="min-w-0">
                        <div class="mb-1 hidden h-4 sm:block" aria-hidden="true"></div>
                        <button type="submit" class="btn w-full">Show comparison</button>
                    </div>
                </div>
                <div class="min-w-0 sm:max-w-sm">
                    <label for="ask" class="mb-1 block text-xs font-medium text-faint">Show</label>
                    <select id="ask" name="ask" onchange="this.form.submit()" class="select-chevron field pr-8">
                        <option value="" @selected($asked === '')>The full comparison</option>
                        <option value="who" @selected($asked === 'who')>Who comes in</option>
                        <option value="runs" @selected($asked === 'runs')>Runs</option>
                        <option value="wickets" @selected($asked === 'wickets')>Wickets</option>
                    </select>
                </div>
            </form>
            @if ($error)
                <p class="mt-3 text-sm text-red-700">{{ $error }}</p>
            @endif
        </section>

        <section class="card px-5 py-5">
            @if ($match['batted'] ?? true)
                <p class="text-[28px] font-semibold tabular-nums leading-none tracking-tight">
                    {{ $match['batting'] }} {{ $match['base']['runs'] }} for {{ $match['base']['wickets'] }}
                </p>
            @else
                <p class="text-lg font-semibold">{{ $match['batting'] }} did not bat.</p>
            @endif
            <p class="mt-3 text-sm leading-6 text-faint">{{ $reply }}</p>
            <div class="mt-4 overflow-x-auto rounded-xl border border-line">
                <table class="data-table w-full border-collapse text-sm">
                    <thead>
                    <tr class="table-head text-left text-xs">
                        <th class="px-4 py-3">Scenario</th>
                        <th class="w-24 px-4 py-3 text-right sm:w-32">Total</th>
                        <th class="w-24 px-4 py-3 text-right sm:w-32">Wickets</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr class="border-t border-line">
                        <td class="px-4 py-3">Original XI</td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ $match['base']['runs'] }}</td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ $match['base']['wickets'] }}</td>
                    </tr>
                    <tr class="border-t border-line">
                        <td class="px-4 py-3">{{ $player['name'] }} removed</td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ $after['runs'] ?? '—' }}</td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ $after['wickets'] ?? '—' }}</td>
                    </tr>
                    <tr class="border-t border-line bg-chip font-semibold">
                        <td class="px-4 py-3">Difference</td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ $difference === null ? '—' : ($difference['runs'] > 0 ? '+' : '').$difference['runs'] }}</td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ $difference === null ? '—' : ($difference['wickets'] > 0 ? '+' : '').$difference['wickets'] }}</td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <p class="mt-3 text-sm leading-6 text-faint">
                @if ($standIn)
                    Stand-in: {{ $standIn }}, the next listed {{ $player['role'] }}.
                @elseif (($match['source'] ?? '') === 'cricsheet')
                    No bench is listed in this match, so the place stays empty and the after-figure stays blank.
                @else
                    No bench is listed for this example.
                @endif
            </p>
        </section>

        <section class="grid grid-cols-1 gap-4 {{ empty($match['other_xi']) ? 'md:grid-cols-2' : 'md:grid-cols-3' }}">
            <div class="card tilt px-5 py-4">
                <h2 class="team-line text-lg font-semibold">
                    @include('partials.team-mark', ['name' => $match['batting'] ?? 'Original', 'size' => 'sm'])
                    <span>{{ str_ends_with($match['batting'] ?? 'Original', 'XI') ? ($match['batting'] ?? 'Original') : ($match['batting'] ?? 'Original').' XI' }}</span>
                </h2>
                <ol class="mt-3 list-decimal space-y-1.5 pl-5 text-sm leading-6 marker:text-faint">
                    @foreach ($original as $name)
                        <li @class(['text-faint line-through decoration-faint' => $name === $player['name']])>{{ $name }}</li>
                    @endforeach
                </ol>
            </div>
            <div class="card tilt px-5 py-4">
                <h2 class="text-lg font-semibold">Edited XI</h2>
                <ol class="mt-3 list-decimal space-y-1.5 pl-5 text-sm leading-6 marker:text-faint">
                    @foreach ($edited as $name)
                        <li @class(['-ml-1 rounded-md bg-chip px-2 py-0.5 font-medium text-link' => $standIn && $name === $standIn])>{{ $name }}</li>
                    @endforeach
                </ol>
            </div>
            @if (!empty($match['other_xi']))
                <div class="card tilt px-5 py-4">
                    <h2 class="team-line text-lg font-semibold">
                        @include('partials.team-mark', ['name' => $match['bowling'], 'size' => 'sm'])
                        <span>{{ $match['bowling'] }} XI</span>
                    </h2>
                    <ol class="mt-3 list-decimal space-y-1.5 pl-5 text-sm leading-6 marker:text-faint">
                        @foreach ($match['other_xi'] as $name)
                            <li>{{ $name }}</li>
                        @endforeach
                    </ol>
                </div>
            @endif
        </section>

        @if (!empty($match['innings_cards']))
            @foreach ($match['innings_cards'] as $innings)
                <section>
                    <p class="page-kicker">{{ $innings['innings_no'] === 1 ? '1st innings' : ($innings['innings_no'] === 2 ? '2nd innings' : 'Innings '.$innings['innings_no']) }}</p>
                    <h2 class="mt-1 team-line text-xl font-semibold tracking-tight">
                        @include('partials.team-mark', ['name' => $innings['team'], 'size' => 'md'])
                        <span>{{ $innings['team'] }} {{ $innings['runs'] }}/{{ $innings['wickets'] }}</span>
                    </h2>
                </section>
                @if (!empty($innings['batting']) || !empty($innings['bowling']))
                    <section class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                        @if (!empty($innings['batting']))
                            <div class="card tilt overflow-hidden">
                                <div class="px-5 pt-4">
                                    <h2 class="team-line text-lg font-semibold">
                                        @include('partials.team-mark', ['name' => $innings['team'], 'size' => 'sm'])
                                        <span>{{ $innings['team'] }} batting</span>
                                    </h2>
                                    <p class="mt-1 text-xs text-faint">{{ $innings['innings_no'] === 1 ? '1st innings' : ($innings['innings_no'] === 2 ? '2nd innings' : 'Innings '.$innings['innings_no']) }}.</p>
                                </div>
                                <div class="mt-3 overflow-x-auto">
                                    <table class="data-table w-full border-collapse text-sm">
                                        <thead>
                                        <tr class="table-head text-left text-xs">
                                            <th class="px-5 py-3">Batter</th>
                                            <th class="px-4 py-3 text-right">R</th>
                                            <th class="px-4 py-3 text-right">B</th>
                                            <th class="px-5 py-3 text-right">SR</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach ($innings['batting'] as $row)
                                            <tr class="border-t border-line {{ $row['name'] === $player['name'] ? 'bg-chip' : '' }}">
                                                <td class="px-5 py-3">
                                                    <span class="font-medium">{{ $row['name'] }}</span>
                                                    <span class="ml-1 text-xs text-faint">{{ $row['how'] }}</span>
                                                </td>
                                                <td class="px-4 py-3 text-right tabular-nums">{{ $row['runs'] }}</td>
                                                <td class="px-4 py-3 text-right tabular-nums">{{ $row['balls'] }}</td>
                                                <td class="px-5 py-3 text-right tabular-nums">{{ $row['strike'] === null ? '—' : $row['strike'] }}</td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif
                        @if (!empty($innings['bowling']))
                            <div class="card tilt overflow-hidden">
                                <div class="px-5 pt-4">
                                    <h2 class="team-line text-lg font-semibold">
                                        @include('partials.team-mark', ['name' => $innings['bowling_team'], 'size' => 'sm'])
                                        <span>{{ $innings['bowling_team'] }} bowling</span>
                                    </h2>
                                    <p class="mt-1 text-xs text-faint">Against the {{ $innings['innings_no'] === 1 ? '1st' : ($innings['innings_no'] === 2 ? '2nd' : $innings['innings_no'].'th') }} innings.</p>
                                </div>
                                <div class="mt-3 overflow-x-auto">
                                    <table class="data-table w-full border-collapse text-sm">
                                        <thead>
                                        <tr class="table-head text-left text-xs">
                                            <th class="px-5 py-3">Bowler</th>
                                            <th class="px-4 py-3 text-right">O</th>
                                            <th class="px-4 py-3 text-right">R</th>
                                            <th class="px-4 py-3 text-right">W</th>
                                            <th class="px-5 py-3 text-right">Econ</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach ($innings['bowling'] as $row)
                                            <tr class="border-t border-line {{ $row['name'] === $player['name'] ? 'bg-chip' : '' }}">
                                                <td class="px-5 py-3 font-medium">{{ $row['name'] }}</td>
                                                <td class="px-4 py-3 text-right tabular-nums">{{ $row['overs'] }}</td>
                                                <td class="px-4 py-3 text-right tabular-nums">{{ $row['runs'] }}</td>
                                                <td class="px-4 py-3 text-right tabular-nums">{{ $row['wickets'] }}</td>
                                                <td class="px-5 py-3 text-right tabular-nums">{{ $row['economy'] === null ? '—' : $row['economy'] }}</td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif
                    </section>
                @elseif (!($innings['batted'] ?? true))
                    <section class="card px-5 py-4">
                        <p class="text-sm leading-6 text-faint">{{ $innings['team'] }} did not bat in this innings.</p>
                    </section>
                @endif
            @endforeach
        @elseif (($match['source'] ?? '') !== 'cricsheet')
            <section class="card px-5 py-4">
                <p class="text-sm leading-6 text-faint">This saved example only has the innings total. The batting and bowling cards are on the real matches.</p>
            </section>
        @endif
@endsection
