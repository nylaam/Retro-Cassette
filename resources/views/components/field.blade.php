@props(['name', 'label', 'type' => 'text', 'value' => null, 'bag' => 'default', 'hint' => null])
@php($error = $errors->getBag($bag)->first($name))
<div {{ $attributes->only('class') }}>
    <label for="{{ $name }}" class="block text-sm font-bold">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
        @if ($type !== 'password') value="{{ old($name, $value) }}" @endif
        {{ $attributes->except('class')->merge(['class' => 'field mt-2']) }}>
    @if ($hint)<span class="mt-1 block text-[11px] text-muted">{{ $hint }}</span>@endif
    @if ($error)<p class="mt-1 text-xs text-error">{{ $error }}</p>@endif
</div>
