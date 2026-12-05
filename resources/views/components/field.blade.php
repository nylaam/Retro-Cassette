{{-- Input berlabel. Props: hint (teks bantu), toggle (tombol lihat/sembunyikan untuk password). --}}
@props(['name', 'label', 'type' => 'text', 'value' => null, 'bag' => 'default', 'hint' => null, 'toggle' => false])
@php($error = $errors->getBag($bag)->first($name))
<div {{ $attributes->only('class') }} @if($toggle) x-data="{ lihat: false }" @endif>
    <label for="{{ $name }}" class="label">{{ $label }}</label>
    <div class="relative mt-2">
        <input id="{{ $name }}" name="{{ $name }}" @if($toggle) :type="lihat ? 'text' : 'password'" @else type="{{ $type }}" @endif
            @if ($type !== 'password') value="{{ old($name, $value) }}" @endif
            @if ($error) aria-invalid="true" aria-describedby="{{ $name }}-error" @endif
            {{ $attributes->except('class')->merge(['class' => 'field'.($toggle ? ' pr-16' : '').($error ? ' !border-error' : '')]) }}>
        @if ($toggle)
            <button type="button" @click="lihat = !lihat" class="absolute inset-y-0 right-0 px-3.5 text-xs font-semibold text-teal" x-text="lihat ? 'Sembunyi' : 'Lihat'" :aria-pressed="lihat">Lihat</button>
        @endif
    </div>
    @if ($hint && ! $error)<span class="help">{{ $hint }}</span>@endif
    @if ($error)<p id="{{ $name }}-error" class="error" role="alert">{{ $error }}</p>@endif
</div>
