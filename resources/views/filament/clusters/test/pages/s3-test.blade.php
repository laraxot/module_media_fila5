{{-- Prove del disco S3 (solo APP_ENV=local): form con allegato ed esito, un pulsante per prova. --}}
<x-filament-panels::page>
    <form wire:submit="test01">
        <x-filament::section>
            <x-slot name="heading">
                {{ __('media::s3_test.sections.page.title') }}
            </x-slot>

            <x-slot name="description">
                {{ __('media::s3_test.sections.page.description') }}
            </x-slot>

            {{ $this->form }}

            <x-slot name="footer">
                <x-filament::actions :actions="$this->getFormActions()" />
            </x-slot>
        </x-filament::section>
    </form>
</x-filament-panels::page>
