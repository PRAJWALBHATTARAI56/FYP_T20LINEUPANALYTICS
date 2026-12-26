@if (($pages ?? 1) > 1)
    <nav class="flex flex-wrap items-center justify-between gap-3 text-sm">
        <p class="text-faint">{{ $from }}–{{ $to }} of {{ $total }}</p>
        <div class="flex gap-2">
            @if ($pageNo > 1)
                <a href="{{ request()->fullUrlWithQuery(['page' => $pageNo - 1]) }}" class="rounded-lg border border-line bg-white px-3 py-2 text-ink hover:border-link">Previous</a>
            @endif
            @if ($pageNo < $pages)
                <a href="{{ request()->fullUrlWithQuery(['page' => $pageNo + 1]) }}" class="rounded-lg border border-line bg-white px-3 py-2 text-ink hover:border-link">Next</a>
            @endif
        </div>
    </nav>
@endif
