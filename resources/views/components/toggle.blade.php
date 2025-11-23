@props(['label' => ''])

<button 
wire:ignore
class="flex items-center" x-data="{
    active: @entangle($attributes->wire('model')).live,
}" x-on:click="active =!active">
    <i class="fa fa-toggle-off text-4xl"
        :class="{
            'fa-toggle-on text-indigo-400': active,
            'fa-toggle-off text-gray-400': !active,
        
        }"></i>

    <span class="text-sm ml-2">
        {{ $label }}
    </span>

</button>
