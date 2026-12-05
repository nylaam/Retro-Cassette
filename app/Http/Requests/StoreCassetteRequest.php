<?php

namespace App\Http\Requests;

use App\Models\Cassette;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCassetteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:40'],
            'color' => ['required', Rule::in(array_keys(Cassette::COLORS))],
            'note' => ['nullable', 'string', 'max:200'],
            'visibility' => ['sometimes', Rule::in(array_keys(Cassette::VISIBILITIES))],

            // Daftar lagu nya kalau tidak dikirim, lagu yang sudah ada tidak diubah.
            'tracks' => ['sometimes', 'array', 'max:30'],
            'tracks.*.title' => ['required', 'string', 'max:255'],
            'tracks.*.artist' => ['required', 'string', 'max:255'],
            'tracks.*.duration_sec' => ['nullable', 'integer', 'min:0'],
            'tracks.*.source_type' => ['required', 'in:youtube'],
            // ID video YouTube selalu 11 karakter. distinct = tolak lagu ganda
            'tracks.*.source_id' => ['required', 'string', 'regex:/^[A-Za-z0-9_-]{11}$/', 'distinct'],
            'tracks.*.side' => ['required', 'in:A,B'],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'judul kaset',
            'color' => 'warna kaset',
            'note' => 'catatan',
            'visibility' => 'visibilitas',
            'tracks' => 'daftar lagu',
            'tracks.*.title' => 'judul lagu',
            'tracks.*.artist' => 'nama artis',
            'tracks.*.source_id' => 'ID video YouTube',
        ];
    }

    public function messages(): array
    {
        return [
            'tracks.max' => 'Maksimal 30 lagu per kaset.',
            'tracks.*.source_id.regex' => 'ID video YouTube tidak valid (11 karakter).',
            'tracks.*.source_id.distinct' => 'Lagu yang sama tidak boleh dua kali dalam satu kaset.',
        ];
    }
}
