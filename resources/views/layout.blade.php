<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>T20 Lineup Analytics and Innings Comparison System</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-slate-100 text-slate-900 antialiased">
    @php
        $side = $side ?? 'men';
        $section = request()->routeIs('team') ? 'teams' : (request()->route()?->getName() ?: 'competition');
    @endphp
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl flex-col gap-3 px-4 py-3 lg:flex-row lg:items-center">
            <a href="{{ $side === 'women' ? route('competition', ['side' => 'women']) : route('competition') }}" class="shrink-0 text-sm font-semibold tracking-tight">T20 Lineup</a>
            <nav class="flex flex-wrap items-center gap-x-4 gap-y-2 text-sm lg:ml-6">
                @foreach ([
                    'competition' => 'Competition',
                    'teams' => 'Teams',
                    'players' => 'Players',
                    'matchups' => 'Matchups',
                    'leaderboards' => 'Leaderboards',
                ] as $key => $label)
                    <a href="{{ $side === 'women' ? route($key, ['side' => 'women']) : route($key) }}" class="shrink-0 border-b-2 pb-1 {{ ($page ?? '') === $key ? 'border-blue-600 text-slate-900' : 'border-transparent text-slate-500 hover:text-slate-900' }}">{{ $label }}</a>
                @endforeach
            </nav>
            <div class="flex items-center gap-2 text-sm lg:ml-auto">
                <a href="{{ route($section) }}" class="rounded-full px-3 py-1 {{ $side === 'men' ? 'bg-slate-900 text-white' : 'text-slate-500 hover:text-slate-900' }}">Men's</a>
                <span class="text-slate-300">|</span>
                <a href="{{ route($section, ['side' => 'women']) }}" class="rounded-full px-3 py-1 {{ $side === 'women' ? 'bg-slate-900 text-white' : 'text-slate-500 hover:text-slate-900' }}">Women's</a>
            </div>
        </div>
    </header>
    <main class="mx-auto max-w-6xl space-y-4 px-4 py-5">
        @yield('content')
    </main>
</body>
</html>
