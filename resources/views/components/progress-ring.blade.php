@props(['percentage' => 0, 'size' => 60, 'color' => 'primary'])

@php
    $pct = min(max((float)$percentage, 0), 100);
    $radius = ($size / 2) - 4;
    $circumference = 2 * M_PI * $radius;
    $offset = $circumference - ($pct / 100) * $circumference;

    $colorMap = [
        'primary' => 'var(--accent-primary)',
        'secondary' => 'var(--accent-secondary)',
        'danger' => 'var(--accent-danger)',
        'success' => 'var(--accent-success)',
    ];
    $strokeColor = $colorMap[$color] ?? $colorMap['primary'];

    if ($pct >= 95) $strokeColor = 'var(--accent-danger)';
    elseif ($pct >= 80) $strokeColor = 'var(--accent-secondary)';
@endphp

<div class="inline-flex items-center justify-center relative" style="width: {{ $size }}px; height: {{ $size }}px;">
    <svg width="{{ $size }}" height="{{ $size }}" class="transform -rotate-90">
        <circle cx="{{ $size / 2 }}" cy="{{ $size / 2 }}" r="{{ $radius }}" stroke="var(--border-glass)" stroke-width="4" fill="none" />
        <circle cx="{{ $size / 2 }}" cy="{{ $size / 2 }}" r="{{ $radius }}" stroke="{{ $strokeColor }}" stroke-width="4" fill="none"
            stroke-dasharray="{{ $circumference }}" stroke-dashoffset="{{ $offset }}" stroke-linecap="round"
            style="transition: stroke-dashoffset 0.5s ease;" />
    </svg>
    <span class="absolute text-xs font-semibold" style="color: var(--text-primary);">{{ number_format($pct, 0) }}%</span>
</div>
