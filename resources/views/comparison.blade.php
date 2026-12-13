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
        <div class="max-w-5xl mx-auto px-4 py-4">
            <h1 class="text-xl font-semibold leading-snug">T20 Lineup Analytics and Innings Comparison System</h1>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 py-5 space-y-4">
        <section class="bg-white border border-slate-300 p-4">
            <p class="text-sm text-green-800 mb-3">
                {{ ($match['source'] ?? '') === 'cricsheet' ? 'Counted from the Cricsheet file.' : 'Saved example figures.' }}
            </p>
            <form method="get" action="{{ url('/') }}" class="space-y-3">
                <div class="grid gap-3 md:grid-cols-6 md:items-end">
                    <div class="md:col-span-2">
                        <label for="match" class="block text-sm mb-1">Match</label>
                        <select id="match" name="match" onchange="document.getElementById('match-id').value=''; this.form.submit()" class="w-full h-10 border border-slate-400 bg-white px-2">
                            @foreach ($matches as $item)
                                <option value="{{ $item['id'] }}" @selected($item['id'] === $match['id'] && $typedId === '')>{{ $item['title'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label for="team" class="block text-sm mb-1">Team</label>
                        <select id="team" name="team" onchange="this.form.submit()" class="w-full h-10 border border-slate-400 bg-white px-2">
                            @foreach ($teams as $name)
                                <option value="{{ $name }}" @selected($name === $team)>{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="player" class="block text-sm mb-1">Player out</label>
                        <select id="player" name="player" onchange="this.form.submit()" class="w-full h-10 border border-slate-400 bg-white px-2">
                            @foreach ($match['xi'] as $item)
                                <option value="{{ $item['name'] }}" @selected($item['name'] === $player['name'])>{{ $item['name'] }}@if ($item['role'] !== '') ({{ $item['role'] }})@endif</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="h-10 bg-green-800 text-white px-3 text-sm">Show comparison</button>
                </div>
                <div class="grid gap-3 md:grid-cols-2">
                    <div>
                        <label for="match-id" class="block text-sm mb-1">Match id, if you already know it</label>
                        <input id="match-id" name="match_id" type="text" value="{{ $typedId }}" placeholder="SAMP-01" class="w-full h-10 border border-slate-400 px-2">
                    </div>
                    <div>
                        <label for="ask" class="block text-sm mb-1">Ask: who comes in, runs, or wickets</label>
                        <input id="ask" name="ask" type="text" value="{{ $asked }}" class="w-full h-10 border border-slate-400 px-2">
                    </div>
                </div>
            </form>
            @if ($error)
                <p class="mt-3 text-sm text-red-700">{{ $error }}</p>
            @endif
        </section>

        <section class="bg-white border border-slate-300 p-4">
            <p class="text-sm mb-3">{{ $reply }}</p>
            <table class="w-full text-sm border border-slate-300">
                <thead class="bg-green-800 text-white">
                <tr>
                    <th class="text-left px-3 py-2 font-medium"></th>
                    <th class="text-right px-3 py-2 font-medium w-28">Runs</th>
                    <th class="text-right px-3 py-2 font-medium w-28">Wickets</th>
                </tr>
                </thead>
                <tbody>
                <tr class="border-t border-slate-200">
                    <td class="px-3 py-2">Original XI</td>
                    <td class="px-3 py-2 text-right tabular-nums">{{ $match['base']['runs'] }}</td>
                    <td class="px-3 py-2 text-right tabular-nums">{{ $match['base']['wickets'] }}</td>
                </tr>
                <tr class="border-t border-slate-200 bg-slate-50">
                    <td class="px-3 py-2">{{ $player['name'] }} removed</td>
                    <td class="px-3 py-2 text-right tabular-nums">{{ $after['runs'] ?? '—' }}</td>
                    <td class="px-3 py-2 text-right tabular-nums">{{ $after['wickets'] ?? '—' }}</td>
                </tr>
                <tr class="border-t border-slate-200 font-medium">
                    <td class="px-3 py-2">Difference</td>
                    <td class="px-3 py-2 text-right tabular-nums">{{ $difference === null ? '—' : ($difference['runs'] > 0 ? '+' : '').$difference['runs'] }}</td>
                    <td class="px-3 py-2 text-right tabular-nums">{{ $difference === null ? '—' : ($difference['wickets'] > 0 ? '+' : '').$difference['wickets'] }}</td>
                </tr>
                </tbody>
            </table>
            <p class="text-sm text-slate-600 mt-3">
                @if ($standIn)
                    Stand-in: {{ $standIn }}, the next listed {{ $player['role'] }}.
                @else
                    No bench is listed in this file, so the place stays empty.
                @endif
            </p>
        </section>

        <section class="grid gap-4 {{ empty($match['other_xi']) ? 'md:grid-cols-2' : 'md:grid-cols-3' }}">
            <div class="bg-white border border-slate-300 p-4">
                <h2 class="font-semibold mb-3">{{ $match['batting'] ?? 'Original' }} XI</h2>
                <ol class="list-decimal ml-5 text-sm space-y-1">
                    @foreach ($original as $name)
                        <li @class(['text-red-700 line-through' => $name === $player['name']])>{{ $name }}</li>
                    @endforeach
                </ol>
            </div>
            <div class="bg-white border border-slate-300 p-4">
                <h2 class="font-semibold mb-3">Edited XI</h2>
                <ol class="list-decimal ml-5 text-sm space-y-1">
                    @foreach ($edited as $name)
                        <li>{{ $name }}</li>
                    @endforeach
                </ol>
            </div>
            @if (!empty($match['other_xi']))
                <div class="bg-white border border-slate-300 p-4">
                    <h2 class="font-semibold mb-3">{{ $match['bowling'] }} XI</h2>
                    <ol class="list-decimal ml-5 text-sm space-y-1">
                        @foreach ($match['other_xi'] as $name)
                            <li>{{ $name }}</li>
                        @endforeach
                    </ol>
                </div>
            @endif
        </section>

        @if (!empty($match['balls']))
            <section class="bg-white border border-slate-300 p-4">
                <h2 class="font-semibold">First six balls</h2>
                <p class="text-sm text-slate-600 mt-1 mb-3">{{ $match['ball_count'] }} balls in the innings. File from Cricsheet.</p>
                <table class="w-full text-sm border border-slate-300">
                    <thead class="bg-slate-100">
                    <tr>
                        <th class="text-left px-3 py-2 font-medium w-24">Ball</th>
                        <th class="text-left px-3 py-2 font-medium">Batter</th>
                        <th class="text-left px-3 py-2 font-medium">Bowler</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($match['balls'] as $ball)
                        <tr class="border-t border-slate-200">
                            <td class="px-3 py-2 tabular-nums">{{ $ball['ball'] }}</td>
                            <td class="px-3 py-2">{{ $ball['batter'] }}</td>
                            <td class="px-3 py-2">{{ $ball['bowler'] }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </section>
        @endif
    </main>
</body>
</html>
