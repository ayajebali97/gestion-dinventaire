@props([])
@php
    $logoSrc = file_exists(public_path('logo.png')) ? asset('logo.png') : asset('logo.svg');
@endphp
<img src="{{ $logoSrc }}" alt="{{ config('app.name') }}" {{ $attributes->merge(['class' => 'block object-contain']) }} />
