<form method="get" action="{{ url()->current() }}" class="card p-4">
    @if ($side === 'women')
        <input type="hidden" name="side" value="women">
    @endif
    @if (!empty($view))
        <input type="hidden" name="view" value="{{ $view }}">
    @endif
    <div class="grid grid-cols-1 items-end gap-3 sm:grid-cols-[minmax(0,1fr)_minmax(0,10rem)_auto]">
        <div class="min-w-0">
            <label for="competition" class="mb-1.5 block text-xs leading-5 text-faint">Competition</label>
            <select id="competition" name="competition" class="select-chevron field pr-8">
                <option value="">All competitions</option>
                @foreach ($events as $event)
                    <option value="{{ $event }}" @selected($event === $competition)>{{ $event }}</option>
                @endforeach
            </select>
        </div>
        <div class="min-w-0">
            <label for="season" class="mb-1.5 block text-xs leading-5 text-faint">Season</label>
            <select id="season" name="season" class="select-chevron field pr-8">
                <option value="">All seasons</option>
                @foreach ($seasons as $item)
                    <option value="{{ $item }}" @selected($item === $season)>{{ $item }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn px-5">Apply</button>
    </div>
</form>
