<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>T20 Lineup Analytics and Innings Comparison System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-pitch font-sans text-ink antialiased">
    @php
        $side = $side ?? 'men';
        $section = request()->routeIs('team') ? 'teams' : (request()->route()?->getName() ?: 'competition');
    @endphp
    <header class="sticky top-0 z-20 border-b border-line bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-6xl flex-col gap-3 px-5 py-3.5 lg:flex-row lg:items-center">
            <a href="{{ $side === 'women' ? route('competition', ['side' => 'women']) : route('competition') }}" class="flex shrink-0 items-center gap-2.5">
                <span class="logo-3d grid h-8 w-8 place-items-center rounded-lg bg-link text-[11px] font-bold tracking-wide text-white">T20</span>
                <span>
                    <span class="block text-[15px] font-semibold tracking-tight text-ink">Lineup Analytics</span>
                    <span class="block text-[11px] text-faint">Innings comparison</span>
                </span>
            </a>
            <nav class="flex flex-wrap items-center gap-x-5 gap-y-2 text-sm lg:ml-5">
                @foreach ([
                    'competition' => 'Competition',
                    'teams' => 'Teams',
                    'players' => 'Players',
                    'matchups' => 'Matchups',
                    'leaderboards' => 'Leaderboards',
                ] as $key => $label)
                    <a href="{{ $side === 'women' ? route($key, ['side' => 'women']) : route($key) }}" class="shrink-0 border-b-2 pb-1 {{ ($page ?? '') === $key ? 'border-link font-medium text-link' : 'border-transparent text-ink/70 hover:text-ink' }}">{{ $label }}</a>
                @endforeach
            </nav>
            <div class="flex items-center rounded-full bg-pitch p-1 text-sm lg:ml-auto">
                <a href="{{ route($section) }}" class="rounded-full px-3.5 py-1 {{ $side === 'men' ? 'bg-link font-medium text-white' : 'text-faint hover:text-ink' }}">Men's</a>
                <a href="{{ route($section, ['side' => 'women']) }}" class="rounded-full px-3.5 py-1 {{ $side === 'women' ? 'bg-link font-medium text-white' : 'text-faint hover:text-ink' }}">Women's</a>
            </div>
        </div>
    </header>
    <main class="scene mx-auto max-w-6xl space-y-5 px-5 py-8">
        @yield('content')
    </main>
    <footer class="mx-auto max-w-6xl px-5 pb-10 pt-2 text-xs leading-5 text-faint">
        Contains information from
        <a href="https://cricsheet.org" class="text-link" rel="noopener noreferrer" target="_blank">Cricsheet</a>,
        made available under the
        <a href="https://opendatacommons.org/licenses/by/1-0/" class="text-link" rel="noopener noreferrer" target="_blank">Open Data Commons Attribution License</a>.
    </footer>
</body>
</html>
