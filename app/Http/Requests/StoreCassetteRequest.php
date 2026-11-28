<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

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
            'color' => ['required', 'in:coral,teal,purple,mustard'],
            'note' => ['nullable', 'string', 'max:200'],
            'visibility' => ['sometimes', 'in:private,friends,public'],

            // Daftar lagu nya kalau tidak dikirim, lagu yang sudah ada tidak diubah.
            'tracks' => ['sometimes', 'array', 'max:30'],
            'tracks.*.title' => ['required', 'string', 'max:255'],
            'tracks.*.artist' => ['required', 'string', 'max:255'],
            'tracks.*.duration_sec' => ['nullable', 'integer', 'min:0'],
            'tracks.*.source_type' => ['required', 'in:youtube'],
            'tracks.*.source_id' => ['required', 'string', 'max:255', 'distinct'], // distinct = tolak lagu ganda
            'tracks.*.side' => ['required', 'in:A,B'],
        ];
    }
}