<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>T20 Lineup Analytics and Innings Comparison System</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-slate-100 text-slate-900 antialiased">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl items-baseline justify-between gap-4 px-4 py-3">
            <p class="text-sm font-semibold tracking-tight">T20 Lineup</p>
            <p class="truncate text-xs text-slate-500">{{ $match['title'] }}</p>
        </div>
    </header>

    <main class="mx-auto max-w-6xl space-y-3 px-4 py-4">
        <section class="rounded-lg border border-slate-200 bg-white px-4 py-4">
            <div class="flex items-baseline justify-between gap-3">
                <h2 class="text-sm font-semibold">Choose a match</h2>
                <p class="text-xs text-slate-500">
                    {{ ($match['source'] ?? '') === 'cricsheet' ? 'Counted from the Cricsheet file.' : 'Saved example figures.' }}
                </p>
            </div>
            <form method="post" action="/" class="mt-3 space-y-3">
                @csrf
                <div class="grid grid-cols-1 items-end gap-3 sm:grid-cols-2 lg:grid-cols-[minmax(19rem,1.65fr)_minmax(8.5rem,0.9fr)_minmax(11rem,1.15fr)_9.5rem]">
                    <div class="min-w-0">
                        <label for="match" class="mb-1 block text-xs font-medium text-slate-600">Match</label>
                        <select id="match" name="match" onchange="document.getElementById('match-id').value=''; this.form.submit()" class="select-chevron box-border h-10 w-full min-w-0 appearance-none rounded-md border border-slate-300 bg-white pl-2.5 pr-8 text-sm text-slate-900 focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-600/20">
                            @foreach ($matches as $item)
                                <option value="{{ $item['id'] }}" @selected($item['id'] === $match['id'] && $typedId === '')>{{ $item['title'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="min-w-0">
                        <label for="team" class="mb-1 block text-xs font-medium text-slate-600">Team</label>
                        <select id="team" name="team" onchange="this.form.submit()" class="select-chevron box-border h-10 w-full min-w-0 appearance-none rounded-md border border-slate-300 bg-white pl-2.5 pr-8 text-sm text-slate-900 focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-600/20">
                            @foreach ($teams as $name)
                                <option value="{{ $name }}" @selected($name === $team)>{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="min-w-0">
                        <label for="player" class="mb-1 block text-xs font-medium text-slate-600">Player out</label>
                        <select id="player" name="player" onchange="this.form.submit()" class="select-chevron box-border h-10 w-full min-w-0 appearance-none rounded-md border border-slate-300 bg-white pl-2.5 pr-8 text-sm text-slate-900 focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-600/20">
                            @foreach ($match['xi'] as $item)
                                <option value="{{ $item['name'] }}" @selected($item['name'] === $player['name'])>{{ $item['name'] }}@if ($item['role'] !== '') ({{ $item['role'] }})@endif</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="min-w-0">
                        <div class="mb-1 hidden h-4 sm:block" aria-hidden="true"></div>
                        <button type="submit" class="box-border h-10 w-full rounded-md bg-blue-600 px-3 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-600/30">Show comparison</button>
                    </div>
                </div>
                <div class="grid grid-cols-1 items-end gap-3 sm:grid-cols-2">
                    <div class="min-w-0">
                        <label for="match-id" class="mb-1 block text-xs font-medium text-slate-600">Match id, if you already know it</label>
                        <input id="match-id" name="match_id" type="text" value="{{ $typedId }}" placeholder="SAMP-01" class="box-border h-10 w-full min-w-0 rounded-md border border-slate-300 bg-white px-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-600/20">
                    </div>
                    <div class="min-w-0">
                        <label for="ask" class="mb-1 block text-xs font-medium text-slate-600">Ask: who comes in, runs, or wickets</label>
                        <input id="ask" name="ask" type="text" value="{{ $asked }}" class="box-border h-10 w-full min-w-0 rounded-md border border-slate-300 bg-white px-2.5 text-sm text-slate-900 focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-600/20">
                    </div>
                </div>
            </form>
            @if ($error)
                <p class="mt-3 text-sm text-red-700">{{ $error }}</p>
            @endif
        </section>

        <section class="rounded-lg border border-slate-200 bg-white px-4 py-4">
            <h2 class="text-sm font-semibold">Score</h2>
            @if ($match['batted'] ?? true)
                <p class="mt-3 text-xs text-slate-500">Innings on the file</p>
                <p class="mt-1 text-3xl font-semibold tabular-nums leading-none tracking-tight">
                    {{ $match['base']['runs'] }}<span class="ml-2 text-lg font-medium text-slate-500">for {{ $match['base']['wickets'] }}</span>
                </p>
            @endif
            <p class="mt-3 text-sm leading-6 text-slate-700">{{ $reply }}</p>
            <div class="mt-3 overflow-x-auto">
                <table class="w-full border-collapse text-sm">
                    <thead>
                    <tr class="border-b border-slate-200 text-left text-[11px] font-semibold uppercase tracking-wide text-slate-500">
                        <th class="py-2 pr-4 font-semibold">Lineup</th>
                        <th class="w-24 py-2 text-right font-semibold sm:w-32">Runs</th>
                        <th class="w-24 py-2 pl-4 text-right font-semibold sm:w-32">Wickets</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr class="border-b border-slate-100">
                        <td class="py-2.5 pr-4">Original XI</td>
                        <td class="py-2.5 text-right tabular-nums">{{ $match['base']['runs'] }}</td>
                        <td class="py-2.5 pl-4 text-right tabular-nums">{{ $match['base']['wickets'] }}</td>
                    </tr>
                    <tr class="border-b border-slate-100">
                        <td class="py-2.5 pr-4">{{ $player['name'] }} removed</td>
                        <td class="py-2.5 text-right tabular-nums">{{ $after['runs'] ?? '—' }}</td>
                        <td class="py-2.5 pl-4 text-right tabular-nums">{{ $after['wickets'] ?? '—' }}</td>
                    </tr>
                    <tr class="font-semibold">
                        <td class="py-2.5 pr-4">Difference</td>
                        <td class="py-2.5 text-right tabular-nums">{{ $difference === null ? '—' : ($difference['runs'] > 0 ? '+' : '').$difference['runs'] }}</td>
                        <td class="py-2.5 pl-4 text-right tabular-nums">{{ $difference === null ? '—' : ($difference['wickets'] > 0 ? '+' : '').$difference['wickets'] }}</td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <p class="mt-3 text-sm leading-6 text-slate-600">
                @if ($standIn)
                    Stand-in: {{ $standIn }}, the next listed {{ $player['role'] }}.
                @else
                    No bench is listed in this file, so the place stays empty.
                @endif
            </p>
        </section>

        <section class="grid grid-cols-1 gap-3 {{ empty($match['other_xi']) ? 'md:grid-cols-2' : 'md:grid-cols-3' }}">
            <div class="rounded-lg border border-slate-200 bg-white px-4 py-4">
                <h2 class="text-sm font-semibold">{{ str_ends_with($match['batting'] ?? 'Original', 'XI') ? ($match['batting'] ?? 'Original') : ($match['batting'] ?? 'Original').' XI' }}</h2>
                <ol class="mt-2 list-decimal space-y-1 pl-5 text-sm leading-6 marker:text-slate-400">
                    @foreach ($original as $name)
                        <li @class(['text-slate-400 line-through decoration-slate-400' => $name === $player['name']])>{{ $name }}</li>
                    @endforeach
                </ol>
            </div>
            <div class="rounded-lg border border-slate-200 bg-white px-4 py-4">
                <h2 class="text-sm font-semibold">Edited XI</h2>
                <ol class="mt-2 list-decimal space-y-1 pl-5 text-sm leading-6 marker:text-slate-400">
                    @foreach ($edited as $name)
                        <li>{{ $name }}</li>
                    @endforeach
                </ol>
            </div>
            @if (!empty($match['other_xi']))
                <div class="rounded-lg border border-slate-200 bg-white px-4 py-4">
                    <h2 class="text-sm font-semibold">{{ $match['bowling'] }} XI</h2>
                    <ol class="mt-2 list-decimal space-y-1 pl-5 text-sm leading-6 marker:text-slate-400">
                        @foreach ($match['other_xi'] as $name)
                            <li>{{ $name }}</li>
                        @endforeach
                    </ol>
                </div>
            @endif
        </section>

        @if (!empty($match['balls']))
            <section class="rounded-lg border border-slate-200 bg-white px-4 py-4">
                <div class="flex items-baseline justify-between gap-3">
                    <h2 class="text-sm font-semibold">First six balls</h2>
                    <p class="text-xs text-slate-500">{{ $match['ball_count'] }} balls in the innings. File from Cricsheet.</p>
                </div>
                <div class="mt-3 overflow-x-auto">
                    <table class="w-full table-fixed border-collapse text-sm">
                        <thead>
                        <tr class="border-b border-slate-200 text-left text-[11px] font-semibold uppercase tracking-wide text-slate-500">
                            <th class="w-20 py-2 pr-4 font-semibold sm:w-28">Ball</th>
                            <th class="py-2 pr-4 font-semibold">Batter</th>
                            <th class="py-2 font-semibold">Bowler</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($match['balls'] as $ball)
                            <tr class="border-b border-slate-100 last:border-b-0">
                                <td class="py-2.5 pr-4 tabular-nums">{{ $ball['ball'] }}</td>
                                <td class="py-2.5 pr-4">{{ $ball['batter'] }}</td>
                                <td class="py-2.5">{{ $ball['bowler'] }}</td>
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
