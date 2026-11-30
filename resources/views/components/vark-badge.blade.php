@props(['kode', 'nama' => null])

@php
    $meta = config("vark.category_meta.{$kode}", ['color' => 'secondary', 'icon' => 'bi-tag']);
@endphp

<span {{ $attributes->merge(['class' => "badge text-bg-{$meta['color']}"]) }}>
    <i class="bi {{ $meta['icon'] }} me-1"></i>{{ $kode }}{{ $nama ? " - {$nama}" : '' }}
</span>
