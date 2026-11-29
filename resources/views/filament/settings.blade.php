<x-filament-panels::page>
    <form wire:submit="save" class="fi-sc-form">
        {{ $this->form }}

        <x-filament::actions>
            <x-filament::button type="submit" wire:loading.attr="disabled" wire:target="save">
                {{ __('admin.save_settings') }}
            </x-filament::button>
        </x-filament::actions>
    </form>
</x-filament-panels::page>
