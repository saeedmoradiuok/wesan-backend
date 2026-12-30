<x-filament-panels::page>
    <form wire:submit="save" class="space-y-6">
        {{ $this->form }}

        <x-filament::button type="submit" icon="heroicon-o-cloud-arrow-up">
            ذخیره فایل‌های صوتی
        </x-filament::button>
    </form>
</x-filament-panels::page>
