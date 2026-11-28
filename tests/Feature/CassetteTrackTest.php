<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

// Satu lagu contoh sesuai format kontrak antar fitur
function contohLagu(string $youtubeId, string $sisi = 'A'): array
{
    return [
        'title' => "Lagu $youtubeId",
        'artist' => 'Artis',
        'duration_sec' => 200,
        'source_type' => 'youtube',
        'source_id' => $youtubeId,
        'side' => $sisi,
    ];
}

test('kaset disimpan bersama lagunya, urutan dihitung per sisi', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('cassettes.store'), [
            'title' => 'Kaset isi',
            'color' => 'teal',
            'tracks' => [
                contohLagu('aaa', 'A'),
                contohLagu('bbb', 'B'),
                contohLagu('ccc', 'A'),
            ],
        ])
        ->assertRedirect(route('shelf.index'));

    $lagu = $user->cassettes()->first()->tracks()->urut()->get();

    expect($lagu->pluck('source_id')->all())->toBe(['aaa', 'ccc', 'bbb']);
    expect($lagu->pluck('position')->all())->toBe([0, 1, 0]);
});

test('lagu ganda dalam satu kaset ditolak dan kaset tidak tersimpan', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('cassettes.store'), [
            'title' => 'Kaset ganda',
            'color' => 'coral',
            'tracks' => [contohLagu('aaa'), contohLagu('aaa', 'B')],
        ])
        ->assertSessionHasErrors('tracks.0.source_id');

    expect($user->cassettes()->count())->toBe(0);
});

test('lagu lebih dari 30 ditolak', function () {
    $user = User::factory()->create();
    $lagu = collect(range(1, 31))->map(fn ($i) => contohLagu("id$i"))->all();

    $this->actingAs($user)
        ->post(route('cassettes.store'), [
            'title' => 'Kaset penuh',
            'color' => 'coral',
            'tracks' => $lagu,
        ])
        ->assertSessionHasErrors('tracks');

    expect($user->cassettes()->count())->toBe(0);
});

test('mengubah kaset dengan daftar lagu baru mengganti lagu lama', function () {
    $user = User::factory()->create();
    $kaset = $user->cassettes()->create(['title' => 'Lagu galau', 'color' => 'coral']);
    $kaset->tracks()->create(['title' => 'Lama', 'artist' => 'Artis', 'source_id' => 'lama']);

    $this->actingAs($user)
        ->put(route('cassettes.update', $kaset), [
            'title' => 'Lagu galau',
            'color' => 'coral',
            'tracks' => [contohLagu('baru1'), contohLagu('baru2')],
        ])
        ->assertRedirect(route('shelf.index'));

    expect($kaset->tracks()->urut()->pluck('source_id')->all())->toBe(['baru1', 'baru2']);
});

test('mengubah kaset tanpa mengirim lagu tidak menghapus lagu yang ada', function () {
    $user = User::factory()->create();
    $kaset = $user->cassettes()->create(['title' => 'Lagu galau', 'color' => 'coral']);
    $kaset->tracks()->create(['title' => 'Lama', 'artist' => 'Artis', 'source_id' => 'lama']);

    $this->actingAs($user)
        ->put(route('cassettes.update', $kaset), ['title' => 'Judul baru', 'color' => 'teal'])
        ->assertRedirect(route('shelf.index'));

    expect($kaset->tracks()->count())->toBe(1);
    expect($kaset->fresh()->title)->toBe('Judul baru');
});

test('halaman buka kaset mengirim kaset dengan lagu terurut sisi lalu urutan', function () {
    $user = User::factory()->create();
    $kaset = $user->cassettes()->create(['title' => 'Lagu galau', 'color' => 'coral']);
    $kaset->tracks()->create(['title' => 'B satu', 'artist' => 'X', 'source_id' => 'b1', 'side' => 'B', 'position' => 0]);
    $kaset->tracks()->create(['title' => 'A dua', 'artist' => 'X', 'source_id' => 'a2', 'side' => 'A', 'position' => 1]);
    $kaset->tracks()->create(['title' => 'A satu', 'artist' => 'X', 'source_id' => 'a1', 'side' => 'A', 'position' => 0]);

    $this->actingAs($user)
        ->get(route('cassettes.show', $kaset))
        ->assertInertia(fn (Assert $page) => $page
            ->component('Player')
            ->where('cassette.title', 'Lagu galau')
            ->has('cassette.tracks', 3)
            ->where('cassette.tracks.0.title', 'A satu')
            ->where('cassette.tracks.1.title', 'A dua')
            ->where('cassette.tracks.2.title', 'B satu'));
});

test('tamu diarahkan ke login saat membuka kaset', function () {
    $pemilik = User::factory()->create();
    $kaset = $pemilik->cassettes()->create(['title' => 'Lagu galau', 'color' => 'coral']);

    $this->get(route('cassettes.show', $kaset))
        ->assertRedirect(route('login'));
});
