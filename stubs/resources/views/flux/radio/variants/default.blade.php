@blaze(fold: true)

@props([
    'name' => $attributes->whereStartsWith('wire:model')->first(),
])

<flux:with-inline-field variant="inline" :$attributes>
    {{-- We have to put tabindex="-1" here because otherwise, Livewire requests will wipe out tabindex state, --}}
    {{-- even with durable attributes for some reason... --}}
    {{-- We are redundantly setting the size of this container to 1.125rem so that the focus outline isn't oblong. --}}
    {{-- The 18px size has no specificity, so any size class, such as size-[15px], replaces it. --}}
    {{-- Next to a label, the circle centers on the label's first line at any size: down half a line, up half its own height. --}}
    <ui-radio {{ $attributes->class('flex [:where(&)]:size-[1.125rem] rounded-full mt-px outline-offset-2 [:where(&)]:text-sm [[data-flux-field]>&]:mt-0 [[data-flux-field]>&]:translate-y-[calc(0.5lh-50%)]') }} data-flux-control data-flux-radio tabindex="-1">
        <flux:radio.indicator class="size-full" />
    </ui-radio>
</flux:with-inline-field>
