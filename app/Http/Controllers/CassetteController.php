<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCassetteRequest;
use App\Models\Cassette;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Contracts\View\View;

class CassetteController extends Controller
{
    // Rak kaset milik user yang login, terbaru di depan
    public function index(Request $request): View
    {
        $cassettes = $request->user()
            ->cassettes()
            ->withCount('tracks')
            ->latest()
            ->latest('id') // pembanding kalau dua kaset dibuat di detik yang sama
            ->get();

        return view('cassettes.index', ['cassettes' => $cassettes]);
    }

    public function create(): View
    {
        return view('cassettes.form', ['cassette' => new Cassette(['color' => 'coral', 'visibility' => 'private'])]);
    }

    public function store(StoreCassetteRequest $request)
    {
        $request->user()->cassettes()->create($request->validated());

        return redirect()->route('shelf.index');
    }

    // Halaman buka kaset: kaset beserta lagunya (data untuk tape player)
    public function show(Cassette $cassette): View
    {
        Gate::authorize('view', $cassette); // privat dan bukan pemilik = 403

        $cassette->load(['tracks' => fn ($query) => $query->urut()]);

        return view('cassettes.show', ['cassette' => $cassette]);
    }

    // Halaman edit: form yang sama dengan buat kaset, tapi sudah terisi
    public function edit(Cassette $cassette): View
    {
        Gate::authorize('update', $cassette); // bukan pemilik = 403

        return view('cassettes.form', ['cassette' => $cassette]);
    }

    public function update(StoreCassetteRequest $request, Cassette $cassette)
    {
        Gate::authorize('update', $cassette); // bukan pemilik = 403

        $cassette->update($request->validated());

        return redirect()->route('shelf.index');
    }

    public function destroy(Cassette $cassette)
    {
        Gate::authorize('delete', $cassette); // bukan pemilik = 403

        $cassette->delete();

        return redirect()->route('shelf.index');
    }
}
