<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>T20 Lineup Analytics and Innings Comparison System</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-slate-100 text-slate-900 antialiased">
    <header class="bg-green-800 text-white">
        <div class="mx-auto max-w-5xl px-4 py-5">
            <h1 class="text-xl font-semibold leading-snug">T20 Lineup Analytics and Innings Comparison System</h1>
        </div>
    </header>

    <main class="mx-auto max-w-5xl space-y-4 px-4 py-5">
        <section class="border border-slate-300 bg-white p-4">
            <h2 class="text-base font-semibold leading-6 text-slate-900">Choose a match</h2>
            <p class="mt-1 text-sm leading-5 text-slate-600">
                {{ ($match['source'] ?? '') === 'cricsheet' ? 'Counted from the Cricsheet file.' : 'Saved example figures.' }}
            </p>
            <form method="get" action="{{ url('/') }}" class="mt-4 space-y-4">
                <div class="grid grid-cols-1 items-end gap-4 sm:grid-cols-2 lg:grid-cols-[minmax(19rem,1.65fr)_minmax(8.5rem,0.9fr)_minmax(11rem,1.15fr)_9.5rem]">
                    <div class="min-w-0">
                        <label for="match" class="mb-1.5 block h-5 text-sm font-medium leading-5 text-slate-800">Match</label>
                        <select id="match" name="match" onchange="document.getElementById('match-id').value=''; this.form.submit()" class="select-chevron box-border h-10 w-full min-w-0 appearance-none rounded-sm border border-slate-400 bg-white pl-2.5 pr-8 text-sm text-slate-900 focus:border-green-800 focus:outline-none focus:ring-2 focus:ring-green-800/25">
                            @foreach ($matches as $item)
                                <option value="{{ $item['id'] }}" @selected($item['id'] === $match['id'] && $typedId === '')>{{ $item['title'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="min-w-0">
                        <label for="team" class="mb-1.5 block h-5 text-sm font-medium leading-5 text-slate-800">Team</label>
                        <select id="team" name="team" onchange="this.form.submit()" class="select-chevron box-border h-10 w-full min-w-0 appearance-none rounded-sm border border-slate-400 bg-white pl-2.5 pr-8 text-sm text-slate-900 focus:border-green-800 focus:outline-none focus:ring-2 focus:ring-green-800/25">
                            @foreach ($teams as $name)
                                <option value="{{ $name }}" @selected($name === $team)>{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="min-w-0">
                        <label for="player" class="mb-1.5 block h-5 text-sm font-medium leading-5 text-slate-800">Player out</label>
                        <select id="player" name="player" onchange="this.form.submit()" class="select-chevron box-border h-10 w-full min-w-0 appearance-none rounded-sm border border-slate-400 bg-white pl-2.5 pr-8 text-sm text-slate-900 focus:border-green-800 focus:outline-none focus:ring-2 focus:ring-green-800/25">
                            @foreach ($match['xi'] as $item)
                                <option value="{{ $item['name'] }}" @selected($item['name'] === $player['name'])>{{ $item['name'] }}@if ($item['role'] !== '') ({{ $item['role'] }})@endif</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="min-w-0">
                        <div class="mb-1.5 hidden h-5 sm:block" aria-hidden="true"></div>
                        <button type="submit" class="box-border h-10 w-full rounded-sm border border-green-800 bg-green-800 px-3 text-sm font-medium text-white hover:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-800/25">Show comparison</button>
                    </div>
                </div>
                <div class="grid grid-cols-1 items-end gap-4 sm:grid-cols-2">
                    <div class="min-w-0">
                        <label for="match-id" class="mb-1.5 block text-sm font-medium leading-5 text-slate-800">Match id, if you already know it</label>
                        <input id="match-id" name="match_id" type="text" value="{{ $typedId }}" placeholder="SAMP-01" class="box-border h-10 w-full min-w-0 rounded-sm border border-slate-400 bg-white px-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-green-800 focus:outline-none focus:ring-2 focus:ring-green-800/25">
                    </div>
                    <div class="min-w-0">
                        <label for="ask" class="mb-1.5 block text-sm font-medium leading-5 text-slate-800">Ask: who comes in, runs, or wickets</label>
                        <input id="ask" name="ask" type="text" value="{{ $asked }}" class="box-border h-10 w-full min-w-0 rounded-sm border border-slate-400 bg-white px-2.5 text-sm text-slate-900 focus:border-green-800 focus:outline-none focus:ring-2 focus:ring-green-800/25">
                    </div>
                </div>
            </form>
            @if ($error)
                <p class="mt-4 text-sm leading-5 text-red-700">{{ $error }}</p>
            @endif
        </section>

        <section class="border border-slate-300 bg-white p-4">
            <h2 class="text-base font-semibold leading-6 text-slate-900">Score</h2>
            <p class="mt-3 text-sm leading-6 text-slate-800">{{ $reply }}</p>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full border-collapse border border-slate-300 text-sm">
                    <thead>
                    <tr class="bg-green-800 text-white">
                        <th class="px-4 py-3 text-left font-medium">Lineup</th>
                        <th class="w-24 px-4 py-3 text-right font-medium sm:w-32">Runs</th>
                        <th class="w-24 px-4 py-3 text-right font-medium sm:w-32">Wickets</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr class="border-t border-slate-300">
                        <td class="px-4 py-3">Original XI</td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ $match['base']['runs'] }}</td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ $match['base']['wickets'] }}</td>
                    </tr>
                    <tr class="border-t border-slate-300 bg-slate-50">
                        <td class="px-4 py-3">{{ $player['name'] }} removed</td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ $after['runs'] ?? '—' }}</td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ $after['wickets'] ?? '—' }}</td>
                    </tr>
                    <tr class="border-t border-slate-300 bg-slate-100 font-semibold">
                        <td class="px-4 py-3">Difference</td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ $difference === null ? '—' : ($difference['runs'] > 0 ? '+' : '').$difference['runs'] }}</td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ $difference === null ? '—' : ($difference['wickets'] > 0 ? '+' : '').$difference['wickets'] }}</td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <p class="mt-4 text-sm leading-6 text-slate-600">
                @if ($standIn)
                    Stand-in: {{ $standIn }}, the next listed {{ $player['role'] }}.
                @else
                    No bench is listed in this file, so the place stays empty.
                @endif
            </p>
        </section>

        <section class="grid grid-cols-1 gap-4 {{ empty($match['other_xi']) ? 'md:grid-cols-2' : 'md:grid-cols-3' }}">
            <div class="h-full border border-slate-300 bg-white p-4">
                <h2 class="text-base font-semibold leading-6 text-slate-900">{{ $match['batting'] ?? 'Original' }} XI</h2>
                <ol class="mt-4 list-decimal space-y-1.5 pl-6 text-sm leading-6">
                    @foreach ($original as $name)
                        <li @class(['text-red-700 line-through' => $name === $player['name']])>{{ $name }}</li>
                    @endforeach
                </ol>
            </div>
            <div class="h-full border border-slate-300 bg-white p-4">
                <h2 class="text-base font-semibold leading-6 text-slate-900">Edited XI</h2>
                <ol class="mt-4 list-decimal space-y-1.5 pl-6 text-sm leading-6">
                    @foreach ($edited as $name)
                        <li>{{ $name }}</li>
                    @endforeach
                </ol>
            </div>
            @if (!empty($match['other_xi']))
                <div class="h-full border border-slate-300 bg-white p-4">
                    <h2 class="text-base font-semibold leading-6 text-slate-900">{{ $match['bowling'] }} XI</h2>
                    <ol class="mt-4 list-decimal space-y-1.5 pl-6 text-sm leading-6">
                        @foreach ($match['other_xi'] as $name)
                            <li>{{ $name }}</li>
                        @endforeach
                    </ol>
                </div>
            @endif
        </section>

        @if (!empty($match['balls']))
            <section class="border border-slate-300 bg-white p-4">
                <h2 class="text-base font-semibold leading-6 text-slate-900">First six balls</h2>
                <p class="mt-3 text-sm leading-6 text-slate-600">{{ $match['ball_count'] }} balls in the innings. File from Cricsheet.</p>
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full table-fixed border-collapse border border-slate-300 text-sm">
                        <thead>
                        <tr class="bg-green-800 text-white">
                            <th class="w-20 px-4 py-3 text-left font-medium sm:w-28">Ball</th>
                            <th class="px-4 py-3 text-left font-medium">Batter</th>
                            <th class="px-4 py-3 text-left font-medium">Bowler</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($match['balls'] as $ball)
                            <tr class="border-t border-slate-300">
                                <td class="px-4 py-3 tabular-nums">{{ $ball['ball'] }}</td>
                                <td class="px-4 py-3">{{ $ball['batter'] }}</td>
                                <td class="px-4 py-3">{{ $ball['bowler'] }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @endif
    </main>
</body>
</html>
