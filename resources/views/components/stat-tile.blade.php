@props(['label', 'value', 'subtitle' => null, 'accent' => 'primary'])

@php
    $accentClasses = [
        'primary' => 'border-l-4 border-l-accent-primary',
        'secondary' => 'border-l-4 border-l-accent-secondary',
        'danger' => 'border-l-4 border-l-accent-danger',
        'success' => 'border-l-4 border-l-accent-success',
    ];
    $accentClass = $accentClasses[$accent] ?? $accentClasses['primary'];
@endphp

<div class="glass-card p-5 {{ $accentClass }}">
    <p class="text-sm" style="color: var(--text-muted);">{{ $label }}</p>
    <p class="text-2xl font-bold mt-1" style="color: var(--text-primary);">{{ $value }}</p>
    @if($subtitle)
        <p class="text-xs mt-1" style="color: var(--text-muted);">{{ $subtitle }}</p>
    @endif
</div>
