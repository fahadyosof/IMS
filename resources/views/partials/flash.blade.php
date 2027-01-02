@foreach (['success' => 'border-emerald-200 bg-emerald-50 text-emerald-800', 'error' => 'border-red-200 bg-red-50 text-red-800'] as $type => $tone)
    @if (session($type))
        <div role="{{ $type === 'error' ? 'alert' : 'status' }}"
             class="mb-6 flex items-center justify-between gap-4 rounded-2xl border p-4 text-sm font-medium {{ $tone }}">
            <span>{{ session($type) }}</span>
            <button type="button" aria-label="Dismiss" class="rounded-lg px-2 py-1 hover:bg-black/5"
                    onclick="this.parentElement.remove()">&#10005;</button>
        </div>
    @endif
@endforeach