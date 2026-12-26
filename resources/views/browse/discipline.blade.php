<div class="inline-flex rounded-lg bg-white p-1 text-sm shadow-[0_8px_24px_rgba(40,36,24,0.04)] ring-1 ring-line">
    @foreach (['batting' => 'Batting', 'bowling' => 'Bowling'] as $key => $label)
        <a href="{{ route($page, array_filter(['side' => $side === 'women' ? 'women' : null, 'competition' => $competition, 'season' => $season, 'view' => $key === 'batting' ? null : $key])) }}" class="rounded-md px-4 py-1.5 {{ $view === $key ? 'bg-link font-medium text-white' : 'text-faint hover:text-ink' }}">{{ $label }}</a>
    @endforeach
</div>
