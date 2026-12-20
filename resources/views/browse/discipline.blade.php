<div class="flex gap-4 text-sm">
    @foreach (['batting' => 'Batting', 'bowling' => 'Bowling'] as $key => $label)
        <a href="{{ route($page, array_filter(['side' => $side === 'women' ? 'women' : null, 'competition' => $competition, 'season' => $season, 'view' => $key === 'batting' ? null : $key])) }}" class="border-b-2 pb-1 {{ $view === $key ? 'border-link text-link' : 'border-transparent text-faint' }}">{{ $label }}</a>
    @endforeach
</div>
