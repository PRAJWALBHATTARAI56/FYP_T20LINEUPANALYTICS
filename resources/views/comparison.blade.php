<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>T20 Lineup Analytics and Innings Comparison System</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-slate-100 text-slate-900">
    <header class="bg-green-800 text-white">
        <div class="max-w-3xl mx-auto px-4 py-4">
            <p class="text-sm text-green-200">6CS007</p>
            <h1 class="text-2xl font-semibold">T20 Lineup Analytics and Innings Comparison System</h1>
            <p class="mt-2 text-sm text-green-100">Laravel page. The two sample innings still use saved figures. A Cricsheet file shows the teams, the XI, and the batter and bowler on each ball. That total is counted from the file.</p>
        </div>
    </header>

    <main class="max-w-3xl mx-auto px-4 py-4">
        <section class="bg-white border border-slate-300 p-4">
            <p class="text-sm font-medium text-green-800 mb-3">
                {{ ($match['source'] ?? '') === 'cricsheet' ? 'From the match file' : 'Saved example' }}
            </p>
            <form method="get" action="{{ url('/') }}">
                <div class="grid gap-3 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="match" class="block text-sm mb-1">Match</label>
                        <select id="match" name="match" class="w-full border border-slate-400 bg-white px-2 py-1">
                            @foreach ($matches as $item)
                                <option value="{{ $item['id'] }}" @selected($item['id'] === $match['id'] && $typedId === '')>{{ $item['id'] }}  {{ $item['title'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="match-id" class="block text-sm mb-1">Or type a match id</label>
                        <input id="match-id" name="match_id" type="text" value="{{ $typedId }}" placeholder="SAMP-01" class="w-full border border-slate-400 px-2 py-1">
                    </div>
                    <div>
                        <label for="player" class="block text-sm mb-1">One player unavailable</label>
                        <select id="player" name="player" class="w-full border border-slate-400 bg-white px-2 py-1">
                            @foreach ($match['xi'] as $item)
                                <option value="{{ $item['name'] }}" @selected($item['name'] === $player['name'])>{{ $item['name'] }}@if ($item['role'] !== '') ({{ $item['role'] }})@endif</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mt-3 bg-amber-50 border border-amber-300 p-3">
                    <label for="ask" class="block text-sm mb-1">Ask about this comparison</label>
                    <input id="ask" name="ask" type="text" value="{{ $asked }}" placeholder="who comes in, or the runs" class="w-full border border-slate-400 px-2 py-1">
                    <p class="mt-2 text-sm">{{ $reply }}</p>
                </div>
                <button type="submit" class="mt-3 bg-green-800 text-white px-3 py-2 text-sm">Show comparison</button>
            </form>

            @if ($standIn)
                <p class="mt-3 text-sm">Stand-in rule: next listed {{ $player['role'] }} is {{ $standIn }}.</p>
            @else
                <p class="mt-3 text-sm">Stand-in rule: next listed player of the same role. This file has the XI, but it does not list roles or a bench, so the place is left open.</p>
            @endif
            <p class="text-sm text-red-700">{{ $error }}</p>

            <table class="w-full text-sm border border-slate-300 mt-2">
                <thead class="bg-green-800 text-white">
                <tr>
                    <th class="text-left px-2 py-1 font-medium"></th>
                    <th class="text-right px-2 py-1 font-medium">Runs</th>
                    <th class="text-right px-2 py-1 font-medium">Wickets</th>
                </tr>
                </thead>
                <tbody>
                <tr class="border-t border-slate-300">
                    <td class="px-2 py-1">Original XI</td>
                    <td class="px-2 py-1 text-right">{{ $match['base']['runs'] }}</td>
                    <td class="px-2 py-1 text-right">{{ $match['base']['wickets'] }}</td>
                </tr>
                <tr class="border-t border-slate-300 bg-slate-50">
                    <td class="px-2 py-1">{{ $player['name'] }} removed</td>
                    <td class="px-2 py-1 text-right">{{ $after['runs'] ?? '—' }}</td>
                    <td class="px-2 py-1 text-right">{{ $after['wickets'] ?? '—' }}</td>
                </tr>
                <tr class="border-t border-slate-300">
                    <td class="px-2 py-1">Difference</td>
                    <td class="px-2 py-1 text-right">{{ $difference === null ? '—' : ($difference['runs'] > 0 ? '+' : '').$difference['runs'] }}</td>
                    <td class="px-2 py-1 text-right">{{ $difference === null ? '—' : ($difference['wickets'] > 0 ? '+' : '').$difference['wickets'] }}</td>
                </tr>
                </tbody>
            </table>
        </section>

        <section class="grid gap-4 sm:grid-cols-2 mt-4">
            <div class="bg-white border border-slate-300 p-4">
                <h2 class="font-semibold mb-2">{{ $match['batting'] ?? 'Original' }} XI</h2>
                <ol class="list-decimal ml-5 text-sm">
                    @foreach ($original as $name)
                        <li @class(['line-through text-red-700' => $name === $player['name']])>{{ $name }}</li>
                    @endforeach
                </ol>
            </div>
            <div class="bg-white border border-slate-300 p-4">
                <h2 class="font-semibold mb-2">Edited XI</h2>
                <ol class="list-decimal ml-5 text-sm">
                    @foreach ($edited as $name)
                        <li>{{ $name }}</li>
                    @endforeach
                </ol>
            </div>
        </section>

        @if (!empty($match['other_xi']))
            <section class="bg-white border border-slate-300 p-4 mt-4">
                <h2 class="font-semibold mb-2">{{ $match['bowling'] }} XI</h2>
                <ol class="list-decimal ml-5 text-sm columns-2">
                    @foreach ($match['other_xi'] as $name)
                        <li>{{ $name }}</li>
                    @endforeach
                </ol>
            </section>
        @endif

        @if (!empty($match['balls']))
            <section class="bg-white border border-slate-300 p-4 mt-4">
                <h2 class="font-semibold">Balls read from the file</h2>
                <p class="text-sm mt-1 mb-2">First innings, {{ $match['ball_count'] }} balls. Batter and bowler on the first six:</p>
                <table class="w-full text-sm border border-slate-300">
                    <thead class="bg-slate-200">
                    <tr>
                        <th class="text-left px-2 py-1 font-medium">Ball</th>
                        <th class="text-left px-2 py-1 font-medium">Batter</th>
                        <th class="text-left px-2 py-1 font-medium">Bowler</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($match['balls'] as $ball)
                        <tr class="border-t border-slate-300">
                            <td class="px-2 py-1">{{ $ball['ball'] }}</td>
                            <td class="px-2 py-1">{{ $ball['batter'] }}</td>
                            <td class="px-2 py-1">{{ $ball['bowler'] }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                <p class="text-sm text-slate-600 mt-2">Match file from Cricsheet.</p>
            </section>
        @endif
    </main>
</body>
</html>
