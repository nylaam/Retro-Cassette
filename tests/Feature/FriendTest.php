<?php

use App\Models\Friendship;
use App\Models\User;

test('kirim permintaan pertemanan lewat email', function () {
    $saya = User::factory()->create();
    $dia = User::factory()->create();

    $this->actingAs($saya)
        ->post(route('friends.store'), ['email' => $dia->email])
        ->assertSessionHasNoErrors();

    $this->assertDatabaseHas('friendships', [
        'requester_id' => $saya->id, 'addressee_id' => $dia->id, 'status' => 'pending',
    ]);
});

test('tidak bisa berteman dengan diri sendiri, email tak dikenal, atau mengirim dua kali', function () {
    $saya = User::factory()->create();
    $dia = User::factory()->create();

    $this->actingAs($saya)->post(route('friends.store'), ['email' => $saya->email])->assertSessionHasErrors('email');
    $this->actingAs($saya)->post(route('friends.store'), ['email' => 'tidakada@example.com'])->assertSessionHasErrors('email');

    $this->actingAs($saya)->post(route('friends.store'), ['email' => $dia->email]);
    $this->actingAs($saya)->post(route('friends.store'), ['email' => $dia->email])->assertSessionHasErrors('email');

    expect(Friendship::count())->toBe(1);
});

test('kalau dia sudah meminta duluan, permintaan balik langsung menjadi teman', function () {
    $saya = User::factory()->create();
    $dia = User::factory()->create();
    Friendship::create(['requester_id' => $dia->id, 'addressee_id' => $saya->id]);

    $this->actingAs($saya)->post(route('friends.store'), ['email' => $dia->email]);

    expect(Friendship::count())->toBe(1);
    expect($saya->isFriendWith($dia))->toBeTrue();
});

test('hanya penerima yang bisa menerima permintaan', function () {
    $pengirim = User::factory()->create();
    $penerima = User::factory()->create();
    $orangLain = User::factory()->create();
    $req = Friendship::create(['requester_id' => $pengirim->id, 'addressee_id' => $penerima->id]);

    $this->actingAs($pengirim)->patch(route('friends.accept', $req))->assertForbidden();
    $this->actingAs($orangLain)->patch(route('friends.accept', $req))->assertForbidden();

    $this->actingAs($penerima)->patch(route('friends.accept', $req))->assertRedirect();
    expect($req->fresh()->status)->toBe('accepted');
});

test('menolak atau memutus pertemanan hanya boleh oleh pihak yang terlibat', function () {
    $a = User::factory()->create();
    $b = User::factory()->create();
    $c = User::factory()->create();
    $req = Friendship::create(['requester_id' => $a->id, 'addressee_id' => $b->id, 'status' => 'accepted']);

    $this->actingAs($c)->delete(route('friends.destroy', $req))->assertForbidden();
    $this->actingAs($b)->delete(route('friends.destroy', $req))->assertRedirect();

    expect(Friendship::count())->toBe(0);
});

test('rak teman hanya berisi kaset publik dan friends, dan hanya bisa dibuka teman', function () {
    $saya = User::factory()->create();
    $teman = User::factory()->create();
    $asing = User::factory()->create();
    Friendship::create(['requester_id' => $teman->id, 'addressee_id' => $saya->id, 'status' => 'accepted']);

    $teman->cassettes()->create(['title' => 'Kaset Publik', 'color' => 'coral', 'visibility' => 'public']);
    $teman->cassettes()->create(['title' => 'Kaset Teman', 'color' => 'teal', 'visibility' => 'friends']);
    $teman->cassettes()->create(['title' => 'Kaset Rahasia', 'color' => 'purple', 'visibility' => 'private']);

    $this->actingAs($saya)
        ->get(route('friends.shelf', $teman))
        ->assertOk()
        ->assertSee('Kaset Publik')
        ->assertSee('Kaset Teman')
        ->assertDontSee('Kaset Rahasia');

    $this->actingAs($asing)->get(route('friends.shelf', $teman))->assertForbidden();
});

test('kaset dengan visibilitas friends hanya bisa dibuka teman pemilik', function () {
    $pemilik = User::factory()->create();
    $teman = User::factory()->create();
    $asing = User::factory()->create();
    Friendship::create(['requester_id' => $pemilik->id, 'addressee_id' => $teman->id, 'status' => 'accepted']);
    $kaset = $pemilik->cassettes()->create(['title' => 'Buat teman', 'color' => 'teal', 'visibility' => 'friends']);

    $this->actingAs($teman)->get(route('cassettes.show', $kaset))->assertOk();
    $this->actingAs($asing)->get(route('cassettes.show', $kaset))->assertForbidden();
});

test('permintaan yang belum diterima belum membuka kaset friends', function () {
    $pemilik = User::factory()->create();
    $calon = User::factory()->create();
    Friendship::create(['requester_id' => $calon->id, 'addressee_id' => $pemilik->id]); // pending
    $kaset = $pemilik->cassettes()->create(['title' => 'Buat teman', 'color' => 'teal', 'visibility' => 'friends']);

    $this->actingAs($calon)->get(route('cassettes.show', $kaset))->assertForbidden();
});

test('halaman friends menampilkan permintaan masuk', function () {
    $saya = User::factory()->create();
    $dia = User::factory()->create(['name' => 'Dita Uji']);
    Friendship::create(['requester_id' => $dia->id, 'addressee_id' => $saya->id]);

    $this->actingAs($saya)->get(route('friends.index'))->assertOk()->assertSee('Dita Uji');
});
