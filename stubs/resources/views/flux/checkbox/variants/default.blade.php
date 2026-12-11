@blaze(fold: true)

@props([
    'name' => null,
])

@php
// We only want to show the name attribute on the checkbox if it has been set
// manually, but not if it has been set from the wire:model attribute...
$showName = isset($name);

if (! isset($name)) {
    $name = $attributes->whereStartsWith('wire:model')->first();
}

$classes = Flux::classes()
    // The 18px size has no specificity, so any size class, such as size-[15px], replaces it...
    ->add('flex [:where(&)]:size-[1.125rem] rounded-[.3rem] mt-px outline-offset-2')
    // Next to a label, the box centers on the label's first line at any size: down half a line, up half its own height...
    ->add('[:where(&)]:text-sm [[data-flux-field]>&]:mt-0 [[data-flux-field]>&]:translate-y-[calc(0.5lh-50%)]')
    ;
@endphp

<flux:with-inline-field :$attributes>
    <ui-checkbox {{ $attributes->class($classes) }} @if($showName) name="{{ $name }}" @endif data-flux-control data-flux-checkbox>
        <flux:checkbox.indicator class="size-full" />
    </ui-checkbox>
</flux:with-inline-field>
