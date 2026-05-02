@props(['class' => ''])

<div {{ $attributes->merge(['class' => 'glass-card p-6 ' . $class]) }}>
    {{ $slot }}
</div>
