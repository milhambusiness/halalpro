@props([
    'name',
    'sizeClass' => 'size-9',
    'duotoneClass' => 'text-brand-700',
    'fillClass' => 'text-brand-500',
])

<span {{ $attributes->merge(['class' => "bento-icon-wrap {$sizeClass}"]) }} aria-hidden="true">
    @svg("phosphor-{$name}-duotone", "icon-duotone {$sizeClass} {$duotoneClass}", ['aria-hidden' => 'true'])
    @svg("phosphor-{$name}-fill", "icon-fill {$sizeClass} {$fillClass}", ['aria-hidden' => 'true'])
</span>
