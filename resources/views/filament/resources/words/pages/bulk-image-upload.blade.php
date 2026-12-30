<x-filament-panels::page>
    <form wire:submit="save" class="space-y-6">
        {{ $this->form }}

        <x-filament::button type="submit" icon="heroicon-o-cloud-arrow-up">
            آپلود تصاویر
        </x-filament::button>
    </form>
</x-filament-panels::page>
