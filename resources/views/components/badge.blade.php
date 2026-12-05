{{-- Badge visibilitas kaset: Privat = sand, Teman/Publik = lime --}}
@props(['visibility' => 'private'])
<span {{ $attributes->merge(['class' => 'badge '.($visibility === 'private' ? 'badge-private' : 'badge-shared')]) }}>{{ \App\Models\Cassette::visibilityLabel($visibility) }}</span>
