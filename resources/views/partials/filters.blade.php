<form method="get" action="{{ url()->current() }}" class="rounded-md border border-line bg-card p-4">
    @if ($side === 'women')
        <input type="hidden" name="side" value="women">
    @endif
    @if (!empty($view))
        <input type="hidden" name="view" value="{{ $view }}">
    @endif
    <div class="grid grid-cols-1 items-end gap-3 sm:grid-cols-[minmax(0,1fr)_minmax(0,10rem)_auto]">
        <div class="min-w-0">
            <label for="competition" class="mb-1.5 block text-xs leading-5 text-faint">Competition</label>
            <select id="competition" name="competition" class="select-chevron box-border h-12 w-full appearance-none rounded border border-line bg-pitch pl-3 pr-8 text-sm focus:border-link focus:outline-none focus:ring-2 focus:ring-link/30">
                <option value="">All competitions</option>
                @foreach ($events as $event)
                    <option value="{{ $event }}" @selected($event === $competition)>{{ $event }}</option>
                @endforeach
            </select>
        </div>
        <div class="min-w-0">
            <label for="season" class="mb-1.5 block text-xs leading-5 text-faint">Season</label>
            <select id="season" name="season" class="select-chevron box-border h-12 w-full appearance-none rounded border border-line bg-pitch pl-3 pr-8 text-sm focus:border-link focus:outline-none focus:ring-2 focus:ring-link/30">
                <option value="">All seasons</option>
                @foreach ($seasons as $item)
                    <option value="{{ $item }}" @selected($item === $season)>{{ $item }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="h-12 rounded bg-btn px-5 text-sm font-semibold text-white hover:bg-[#2459c7]">Apply</button>
    </div>
</form>
