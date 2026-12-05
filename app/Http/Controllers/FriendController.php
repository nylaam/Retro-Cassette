<?php

namespace App\Http\Controllers;

use App\Models\Cassette;
use App\Models\Friendship;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FriendController extends Controller
{
    public function index(Request $request): View
    {
        $me = $request->user();
        $friends = $me->acceptedFriendships();

        // Jumlah kaset yang dibagikan (publik + teman) tiap teman, satu query untuk semua
        $sharedCounts = Cassette::query()
            ->whereIn('user_id', $friends->map(fn ($f) => $f->other($me->id)->id))
            ->whereIn('visibility', ['public', 'friends'])
            ->selectRaw('user_id, count(*) as total')
            ->groupBy('user_id')
            ->pluck('total', 'user_id');

        return view('friends.index', [
            'friends' => $friends,
            'sharedCounts' => $sharedCounts,
            'incoming' => $me->receivedRequests()->pending()->with('requester')->latest()->get(),
            'sent' => $me->sentRequests()->pending()->with('addressee')->latest()->get(),
        ]);
    }

    // Kirim permintaan pertemanan lewat email. Kalau sudah mengirim permintaan ke kita, langsung diterima.
    public function store(Request $request): RedirectResponse
    {
        $me = $request->user();
        $data = $request->validate(['email' => ['required', 'email', 'max:255']]);

        $target = User::where('email', $data['email'])->first();

        if (! $target) {
            return back()->withErrors(['email' => 'Tidak ada pengguna dengan email itu.'])->withInput();
        }
        if ($target->id === $me->id) {
            return back()->withErrors(['email' => 'Kamu tidak bisa berteman dengan dirimu sendiri.'])->withInput();
        }

        $existing = Friendship::where(fn ($q) => $q
            ->where(fn ($w) => $w->where('requester_id', $me->id)->where('addressee_id', $target->id))
            ->orWhere(fn ($w) => $w->where('requester_id', $target->id)->where('addressee_id', $me->id)))
            ->first();

        if ($existing?->isAccepted()) {
            return back()->withErrors(['email' => $target->name.' sudah menjadi temanmu.'])->withInput();
        }

        if ($existing) {
            if ($existing->addressee_id === $me->id) { 
                $existing->update(['status' => Friendship::ACCEPTED]);

                return back()->with('status', 'Kamu dan '.$target->name.' sekarang berteman.');
            }

            return back()->withErrors(['email' => 'Permintaan ke '.$target->name.' sudah terkirim, tinggal menunggu.'])->withInput();
        }

        $me->sentRequests()->create(['addressee_id' => $target->id]);

        return back()->with('status', 'Permintaan pertemanan dikirim ke '.$target->name.'.');
    }

    // Hanya penerima yang boleh menerima permintaan
    public function accept(Request $request, Friendship $friendship): RedirectResponse
    {
        abort_unless($friendship->addressee_id === $request->user()->id && ! $friendship->isAccepted(), 403);

        $friendship->update(['status' => Friendship::ACCEPTED]);

        return back()->with('status', 'Kamu sekarang berteman dengan '.$friendship->requester->name.'.');
    }

    // Tolak (penerima), batalkan (pengirim), atau putus pertemanan
    public function destroy(Request $request, Friendship $friendship): RedirectResponse
    {
        $me = $request->user()->id;
        abort_unless(in_array($me, [$friendship->requester_id, $friendship->addressee_id], true), 403);

        $friendship->delete();

        return back()->with('status', 'Selesai.');
    }

    // Rak milik teman, hanya kaset yang boleh dilihat (publik + friends)
    public function shelf(Request $request, User $user): View
    {
        $me = $request->user();
        abort_unless($me->id !== $user->id && $me->isFriendWith($user), 403);

        $cassettes = $user->cassettes()
            ->whereIn('visibility', ['public', 'friends'])
            ->withCount('tracks')
            ->withSum('tracks', 'duration_sec')
            ->latest()->latest('id')
            ->get();

        return view('friends.shelf', ['friend' => $user, 'cassettes' => $cassettes]);
    }
}
