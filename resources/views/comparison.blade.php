<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>T20 Lineup Analytics and Innings Comparison System</title>
    <style>
        body {
            margin: 0;
            color: #24180f;
            font-family: Baskerville, "Iowan Old Style", Palatino, serif;
            background-color: #1b5c34;
            background-image: repeating-linear-gradient(90deg, #1b5c34 0 34px, #166332 34px 68px);
            line-height: 1.45;
        }
        main {
            max-width: 860px;
            margin: 28px auto 48px;
            background: #f4ead8;
            border: 3px solid #1c140c;
            box-shadow: 12px 12px 0 #10140f;
        }
        .top {
            background: #14261c;
            color: #f6efe2;
            padding: 18px 22px 16px;
            border-bottom: 6px solid #e0b15a;
        }
        .kicker {
            margin: 0 0 6px;
            font-family: "Gill Sans", "Avenir Next", sans-serif;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            font-size: 12px;
            color: #e0b15a;
        }
        h1 {
            margin: 0 0 8px;
            font-family: "Gill Sans", "Avenir Next", sans-serif;
            font-weight: 600;
            font-size: 30px;
            letter-spacing: -0.02em;
            line-height: 1.1;
        }
        h2 {
            margin: 0 0 8px;
            font-family: "Gill Sans", "Avenir Next", sans-serif;
            font-size: 18px;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }
        p { margin: 0 0 12px; }
        .note { color: #5c4a36; }
        .top .note { color: #d9cbb6; }
        .sheet { padding: 18px 18px 8px; }
        .row { display: flex; gap: 14px; flex-wrap: wrap; margin-bottom: 12px; }
        label {
            display: block;
            margin-bottom: 4px;
            font-family: "Gill Sans", "Avenir Next", sans-serif;
            font-size: 13px;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }
        select, input {
            font: 16px Baskerville, Palatino, serif;
            padding: 7px 8px;
            min-width: 220px;
            background: #fffaf1;
            color: #24180f;
            border: 2px solid #1c140c;
        }
        .card {
            background: #fffaf1;
            border: 2px solid #1c140c;
            padding: 14px 14px 4px;
            margin-bottom: 14px;
        }
        .tag {
            display: inline-block;
            margin-bottom: 10px;
            padding: 2px 8px;
            border: 2px solid #1c140c;
            background: #e0b15a;
            font-family: "Gill Sans", "Avenir Next", sans-serif;
            font-size: 13px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        th, td { text-align: left; padding: 8px; border-bottom: 1px solid #e4d3b5; }
        .score {
            background: #122017;
            color: #f6efe2;
            border: 2px solid #1c140c;
        }
        .score th, .score td { border-bottom: 1px solid #2c4636; }
        .score td:nth-child(n+2), .score th:nth-child(n+2) {
            font-family: Menlo, "SF Mono", monospace;
            color: #e4ff67;
            text-align: right;
        }
        .score tr:last-child td { color: #e0b15a; }
        .book th, .book td:first-child { font-family: Menlo, "SF Mono", monospace; }
        .xi { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .lineup { list-style: none; margin: 0 0 12px; padding: 0; counter-reset: shirt; }
        .lineup li {
            counter-increment: shirt;
            display: flex;
            gap: 10px;
            padding: 6px 0;
            border-bottom: 1px dashed #c9b48a;
        }
        .lineup li::before {
            content: counter(shirt, decimal-leading-zero);
            font-family: Menlo, "SF Mono", monospace;
            color: #8a5a12;
            width: 1.8em;
        }
        .out { text-decoration: line-through; color: #9a3412; }
        .error { color: #9a3412; min-height: 1.2em; }
        .note-box {
            background: #f7e7c4;
            border: 2px dashed #1c140c;
            padding: 10px 12px;
            margin-bottom: 12px;
        }
        .note-box input { width: 100%; max-width: 460px; margin: 4px 0 8px; }
        button {
            font-family: "Gill Sans", "Avenir Next", sans-serif;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            padding: 8px 14px;
            margin-bottom: 12px;
            background: #c4552a;
            color: #fff8ee;
            border: 2px solid #1c140c;
            box-shadow: 3px 3px 0 #1c140c;
            cursor: pointer;
        }
        @media (max-width: 700px) {
            main { margin: 12px; box-shadow: 6px 6px 0 #10140f; }
            .xi { grid-template-columns: 1fr; }
            h1 { font-size: 24px; }
        }
    </style>
</head>
<body>
<main>
    <header class="top">
        <p class="kicker">6CS007 · innings card</p>
        <h1>T20 Lineup Analytics and Innings Comparison System</h1>
        <p class="note">Laravel page. The two sample innings still use saved figures. A Cricsheet file shows the teams, the XI, and the batter and bowler on each ball. That total is counted from the file.</p>
    </header>
    <div class="sheet">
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
        <table class="score">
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
            <ul class="lineup">
                @foreach ($original as $name)
                    <li @class(['out' => $name === $player['name']])>{{ $name }}</li>
                @endforeach
            </ul>
        </div>
        <div class="card">
            <h2>Edited XI</h2>
            <ul class="lineup">
                @foreach ($edited as $name)
                    <li>{{ $name }}</li>
                @endforeach
            </ul>
        </div>
    </section>

    @if (!empty($match['other_xi']))
        <section class="card">
            <h2>{{ $match['bowling'] }} XI</h2>
            <ul class="lineup">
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
            <table class="book">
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
    </div>
</main>
</body>
</html>
