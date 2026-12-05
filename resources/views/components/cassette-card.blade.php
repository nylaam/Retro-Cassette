{{-- Kartu kaset di rak. $owner=true: milik sendiri ("Buka kaset →"); false: rak teman ("Putar →" + nama pemilik). --}}
@props(['tape', 'owner' => true, 'by' => null, 'delay' => 0])
<article class="tape-card pop-in" style="--d: {{ $delay }}s">
    <a href="{{ route('cassettes.show', $tape) }}" class="block" aria-label="Buka kaset {{ $tape->title }}">
        <x-cassette-svg :color="$tape->color" :title="$tape->title" class="tape-svg" />
    </a>
    <h2 class="mt-4 truncate text-lg font-medium">{{ $tape->title }}</h2>
    <p class="mt-1.5 text-xs text-muted">
        {{ $tape->tracks_count }} lagu · {{ \App\Support\Duration::format($tape->tracks_sum_duration_sec) }}
        @if ($owner) <span class="mx-1">/</span> Sisi A + B @else · oleh {{ $by }} @endif
    </p>
    <div class="mt-3 flex items-center justify-between gap-3">
        <x-badge :visibility="$tape->visibility" />
        @if ($owner)
            <a href="{{ route('cassettes.show', $tape) }}" class="text-xs font-semibold text-teal hover:underline">Buka kaset →</a>
        @else
            <a href="{{ route('cassettes.show', $tape) }}" class="btn-secondary !h-12 !px-8 !text-sm">Putar →</a>
        @endif
    </div>
</article>
