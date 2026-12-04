<?php

use App\Models\User;
use App\Services\YouTubeSearch;
use Illuminate\Support\Facades\Http;

test('tamu tidak bisa mencari lagu', function () {
    $this->getJson(route('songs.search', ['q' => 'adele']))->assertUnauthorized();
});

test('pencarian tanpa API key memberi pesan yang jelas', function () {
    config(['services.youtube.key' => null]);

    $this->actingAs(User::factory()->create())
        ->getJson(route('songs.search', ['q' => 'adele']))
        ->assertStatus(503)
        ->assertJsonPath('message', fn ($m) => str_contains($m, 'YOUTUBE_API_KEY'));
});

test('pencarian memetakan hasil YouTube menjadi judul, artis, durasi, dan ID', function () {
    config(['services.youtube.key' => 'kunci-uji']);
    Http::fake([
        'googleapis.com/youtube/v3/search*' => Http::response(['items' => [['id' => ['videoId' => 'hLQl3WQQoQ0']]]]),
        'googleapis.com/youtube/v3/videos*' => Http::response(['items' => [[
            'id' => 'hLQl3WQQoQ0',
            'snippet' => ['title' => 'Adele - Someone Like You (Official Music Video)', 'channelTitle' => 'AdeleVEVO', 'thumbnails' => ['default' => ['url' => 'https://img/x.jpg']]],
            'contentDetails' => ['duration' => 'PT4M45S'],
        ]]]),
    ]);

    $this->actingAs(User::factory()->create())
        ->getJson(route('songs.search', ['q' => 'someone like you']))
        ->assertOk()
        ->assertJsonPath('results.0.source_id', 'hLQl3WQQoQ0')
        ->assertJsonPath('results.0.artist', 'Adele')
        ->assertJsonPath('results.0.title', 'Someone Like You')
        ->assertJsonPath('results.0.duration_sec', 285);
});

test('query minimal 2 karakter', function () {
    $this->actingAs(User::factory()->create())->getJson(route('songs.search', ['q' => 'a']))->assertUnprocessable();
});

test('helper: ekstrak ID video, pecah judul, dan parse durasi', function () {
    expect(YouTubeSearch::extractVideoId('https://youtu.be/hLQl3WQQoQ0?t=3'))->toBe('hLQl3WQQoQ0');
    expect(YouTubeSearch::extractVideoId('https://www.youtube.com/watch?v=hLQl3WQQoQ0&list=x'))->toBe('hLQl3WQQoQ0');
    expect(YouTubeSearch::extractVideoId('hLQl3WQQoQ0'))->toBe('hLQl3WQQoQ0');
    expect(YouTubeSearch::extractVideoId('adele hello'))->toBeNull();

    expect(YouTubeSearch::splitTitle('Coldplay - Fix You (Official Video)', 'Coldplay'))->toBe(['Coldplay', 'Fix You']);
    expect(YouTubeSearch::splitTitle('Hello', 'Adele - Topic'))->toBe(['Adele', 'Hello']);

    expect(YouTubeSearch::parseDuration('PT1H2M3S'))->toBe(3723);
    expect(YouTubeSearch::parseDuration('PT45S'))->toBe(45);
    expect(YouTubeSearch::parseDuration('rusak'))->toBe(0);
});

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
