<?php

use App\Models\User;
use Illuminate\Support\Facades\Http;

test('lirik ditemukan, tidak ditemukan, dan butuh login', function () {
    $this->getJson(route('lyrics.show', ['artist' => 'a', 'title' => 'b']))->assertUnauthorized();

    Http::fake([
        'api.lyrics.ovh/v1/Adele/Hello' => Http::response(['lyrics' => "Hello, it's me"]),
        'api.lyrics.ovh/*' => Http::response(['error' => 'No lyrics found'], 404),
    ]);
    $user = User::factory()->create();

    $this->actingAs($user)->getJson(route('lyrics.show', ['artist' => 'Adele', 'title' => 'Hello']))
        ->assertOk()->assertJsonPath('lyrics', "Hello, it's me");

    $this->actingAs($user)->getJson(route('lyrics.show', ['artist' => 'Nobody', 'title' => 'Nothing']))
        ->assertOk()->assertJsonPath('lyrics', null);
});

test('judul dengan embel-embel dibersihkan sebelum mencari lirik', function () {
    $finder = new \App\Services\LyricsFinder;

    expect($finder->bersihkanJudul('Hello (Official Music Video) [HD]'))->toBe('Hello');
    expect($finder->bersihkanJudul('Fix You - Remastered 2011'))->toBe('Fix You');
    expect($finder->bersihkanJudul('Uptown Funk feat. Bruno Mars'))->toBe('Uptown Funk');
    expect($finder->artisUtama('Mark Ronson, Bruno Mars'))->toBe('Mark Ronson');
});

test('lirik ketemu lewat varian judul yang sudah dibersihkan', function () {
    Http::fake([
        'api.lyrics.ovh/v1/Coldplay/Fix%20You' => Http::response(['lyrics' => 'When you try your best']),
        'api.lyrics.ovh/*' => Http::response(['error' => 'No lyrics found'], 404),
    ]);

    $this->actingAs(User::factory()->create())
        ->getJson(route('lyrics.show', ['artist' => 'Coldplay', 'title' => 'Fix You (Official Video)']))
        ->assertOk()->assertJsonPath('lyrics', 'When you try your best');
});

test('lirik ketemu lewat saran lyrics.ovh bila judul tidak persis', function () {
    Http::fake([
        'api.lyrics.ovh/suggest/*' => Http::response(['data' => [['title' => 'Sampai Jadi Debu', 'artist' => ['name' => 'Banda Neira']]]]),
        'api.lyrics.ovh/v1/Banda%20Neira/Sampai%20Jadi%20Debu' => Http::response(['lyrics' => 'Sampai jadi debu']),
        'api.lyrics.ovh/*' => Http::response(['error' => 'No lyrics found'], 404),
    ]);

    $this->actingAs(User::factory()->create())
        ->getJson(route('lyrics.show', ['artist' => 'bandaneira', 'title' => 'sampai jadi debu lirik']))
        ->assertOk()->assertJsonPath('lyrics', 'Sampai jadi debu');
});

test('perintah cek embed melaporkan video yang tidak bisa diputar', function () {
    $kaset = User::factory()->create()->cassettes()->create(['title' => 'K', 'color' => 'coral']);
    $kaset->tracks()->create(['title' => 'Bisa', 'artist' => 'A', 'source_id' => 'aaaaaaaaaaa', 'side' => 'A', 'position' => 0]);
    $kaset->tracks()->create(['title' => 'Diblokir', 'artist' => 'B', 'source_id' => 'bbbbbbbbbbb', 'side' => 'A', 'position' => 1]);
    Http::fake([
        'www.youtube.com/oembed*aaaaaaaaaaa*' => Http::response(['title' => 'x']),
        'www.youtube.com/oembed*' => Http::response('', 401),
    ]);

    $this->artisan('tracks:check-embed')
        ->expectsOutputToContain('B — Diblokir')
        ->expectsOutputToContain('1 lagu tidak bisa diputar')
        ->assertSuccessful();
});
