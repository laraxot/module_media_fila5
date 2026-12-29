<?php

declare(strict_types=1);
?>
<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">
            {{ __('media::convert_widget.heading') }}
        </x-slot>

        <x-slot name="description">
            {{ __('media::convert_widget.description') }}
        </x-slot>

        <p>
            {{ __('media::convert_widget.fields.percentage.label') }}: {{ $percentage }} %
            <span wire:stream="count">{{ $time }}</span>
        </p>

        <x-slot name="footer">
            <div class="flex items-center justify-end gap-x-3">
                <x-filament::loading-indicator class="h-5 w-5" wire:loading wire:target="begin" />
                <x-filament::button wire:click="begin" icon="heroicon-o-play">
                    {{ __('media::convert_widget.actions.begin.label') }}
                </x-filament::button>
            </div>
        </x-slot>
    </x-filament::section>
</x-filament-widgets::widget>
