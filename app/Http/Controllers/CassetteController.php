<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCassetteRequest;
use App\Models\Cassette;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
            ->withSum('tracks', 'duration_sec')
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
        DB::transaction(function () use ($request) {
            $data = $request->validated();
            $daftarLagu = $data['tracks'] ?? [];
            unset($data['tracks']);

            $kaset = $request->user()->cassettes()->create($data);
            $this->simpanLagu($kaset, $daftarLagu);
        });

        return redirect()->route('shelf.index')->with('status', 'Kaset berhasil disimpan');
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

        $cassette->load(['tracks' => fn ($query) => $query->urut()]);

        return view('cassettes.form', ['cassette' => $cassette]);
    }

    public function update(StoreCassetteRequest $request, Cassette $cassette)
    {
        Gate::authorize('update', $cassette); // bukan pemilik = 403

        DB::transaction(function () use ($request, $cassette) {
            $data = $request->validated();
            $daftarLagu = $data['tracks'] ?? null; // null = form tidak mengirim lagu
            unset($data['tracks']);

            $cassette->update($data);

            // Kalau lagu dikirim, daftar lama diganti seluruhnya dengan yang baru
            if ($daftarLagu !== null) {
                $cassette->tracks()->delete();
                $this->simpanLagu($cassette, $daftarLagu);
            }
        });

        return redirect()->route('shelf.index')->with('status', 'Perubahan berhasil disimpan');
    }

    public function destroy(Cassette $cassette)
    {
        Gate::authorize('delete', $cassette); // bukan pemilik = 403

        $cassette->delete();

        return redirect()->route('shelf.index')->with('status', 'Kaset dihapus');
    }

    // Simpan lagu ke kaset. Urutan (position) dihitung dari urutan array, terpisah untuk tiap sisi.
    private function simpanLagu(Cassette $cassette, array $daftarLagu): void
    {
        $urutanPerSisi = ['A' => 0, 'B' => 0];

        foreach ($daftarLagu as $lagu) {
            $lagu['duration_sec'] = $lagu['duration_sec'] ?? 0;
            $lagu['position'] = $urutanPerSisi[$lagu['side']]++;

            $cassette->tracks()->create($lagu);
        }
    }
}
