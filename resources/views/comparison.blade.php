<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>T20 Lineup Analytics and Innings Comparison System</title>
    <style>
        body { margin: 0; font-family: Arial, Helvetica, sans-serif; color: #1c1c1c; background: #f4f4f4; line-height: 1.4; }
        main { max-width: 920px; margin: 0 auto; padding: 24px 16px 40px; }
        h1 { font-size: 26px; margin: 0 0 6px; }
        h2 { font-size: 18px; margin: 0 0 8px; }
        p { margin: 0 0 12px; }
        .note { color: #444; }
        .row { display: flex; gap: 16px; flex-wrap: wrap; margin-bottom: 12px; }
        label { display: block; font-weight: 700; margin-bottom: 4px; }
        select, input { font: inherit; padding: 6px 8px; min-width: 240px; }
        .card { background: #fff; border: 1px solid #ccc; padding: 14px 14px 4px; margin-bottom: 14px; }
        .tag { display: inline-block; border: 1px solid #1c1c1c; padding: 2px 8px; margin-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        th, td { text-align: left; padding: 8px; border-bottom: 1px solid #ddd; }
        .xi { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        ul { margin: 0 0 12px; padding-left: 18px; }
        .error { color: #8a1f1f; min-height: 1.2em; }
        .note-box { background: #f7f7f7; border: 1px solid #ddd; padding: 10px 12px; margin-bottom: 12px; }
        .note-box input { width: 100%; max-width: 420px; margin: 4px 0 8px; }
        button { font: inherit; padding: 7px 12px; margin-bottom: 12px; }
        @media (max-width: 700px) { .xi { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
<main>
    <h1>T20 Lineup Analytics and Innings Comparison System</h1>
    <p class="note">Laravel page. The two sample innings still use saved figures. A Cricsheet file shows the teams, the XI, and the batter and bowler on each ball. That total is counted from the file.</p>

    <section class="card">
        <span class="tag">{{ ($match['source'] ?? '') === 'cricsheet' ? 'From file' : 'Estimate' }}</span>
        <form method="get" action="{{ url('/') }}">
            <div class="row">
                <div>
                    <label for="match">Match</label>
                    <select id="match" name="match">
                        @foreach ($matches as $item)
                            <option value="{{ $item['id'] }}" @selected($item['id'] === $match['id'] && $typedId === '')>{{ $item['id'] }}  {{ $item['title'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="match-id">Or type a match id</label>
                    <input id="match-id" name="match_id" type="text" value="{{ $typedId }}" placeholder="SAMP-01">
                </div>
                <div>
                    <label for="player">One player unavailable</label>
                    <select id="player" name="player">
                        @foreach ($match['xi'] as $item)
                            <option value="{{ $item['name'] }}" @selected($item['name'] === $player['name'])>{{ $item['name'] }}@if ($item['role'] !== '') ({{ $item['role'] }})@endif</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="note-box">
                <label for="ask">Ask about this comparison</label>
                <input id="ask" name="ask" type="text" value="{{ $asked }}" placeholder="who comes in, or the runs">
                <p>{{ $reply }}</p>
            </div>
            <button type="submit">Show comparison</button>
        </form>
        @if ($standIn)
            <p>Stand-in rule: next listed {{ $player['role'] }} is {{ $standIn }}.</p>
        @else
            <p>Stand-in rule: next listed player of the same role. This file has the XI, but it does not list roles or a bench, so the place is left open.</p>
        @endif
        <p class="error">{{ $error }}</p>
        <table>
            <thead>
            <tr>
                <th></th>
                <th>Runs</th>
                <th>Wickets</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td>Original XI</td>
                <td>{{ $match['base']['runs'] }}</td>
                <td>{{ $match['base']['wickets'] }}</td>
            </tr>
            <tr>
                <td>{{ $player['name'] }} removed</td>
                <td>{{ $after['runs'] ?? '—' }}</td>
                <td>{{ $after['wickets'] ?? '—' }}</td>
            </tr>
            <tr>
                <td>Difference</td>
                <td>{{ $difference === null ? '—' : ($difference['runs'] > 0 ? '+' : '').$difference['runs'] }}</td>
                <td>{{ $difference === null ? '—' : ($difference['wickets'] > 0 ? '+' : '').$difference['wickets'] }}</td>
            </tr>
            </tbody>
        </table>
    </section>

    <section class="xi">
        <div class="card">
            <h2>{{ $match['batting'] ?? 'Original' }} XI</h2>
            <ul>
                @foreach ($original as $name)
                    <li>{{ $name }}</li>
                @endforeach
            </ul>
        </div>
        <div class="card">
            <h2>Edited XI</h2>
            <ul>
                @foreach ($edited as $name)
                    <li>{{ $name }}</li>
                @endforeach
            </ul>
        </div>
    </section>

    @if (!empty($match['other_xi']))
        <section class="card">
            <h2>{{ $match['bowling'] }} XI</h2>
            <ul>
                @foreach ($match['other_xi'] as $name)
                    <li>{{ $name }}</li>
                @endforeach
            </ul>
        </section>
    @endif

    @if (!empty($match['balls']))
        <section class="card">
            <h2>Balls read from the file</h2>
            <p>First innings, {{ $match['ball_count'] }} balls. Batter and bowler on the first six:</p>
            <table>
                <thead>
                <tr>
                    <th>Ball</th>
                    <th>Batter</th>
                    <th>Bowler</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($match['balls'] as $ball)
                    <tr>
                        <td>{{ $ball['ball'] }}</td>
                        <td>{{ $ball['batter'] }}</td>
                        <td>{{ $ball['bowler'] }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <p class="note">Match file from Cricsheet.</p>
        </section>
    @endif
</main>
</body>
</html>
