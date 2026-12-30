<x-filament-widgets::widget>
    <x-filament::section>
        <div class="space-y-5">

            {{-- Header --}}
            <div class="flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div
                        class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary-50 text-primary-600 dark:bg-primary-400/10 dark:text-primary-400">
                        
                    </div>

                    <div>
                        <h2 class="text-lg font-bold text-gray-950 dark:text-white">
                            اعتبار پنل پیامکی
                        </h2>

                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            مدیر پیامک (IPPanel)
                        </p>
                    </div>
                </div>

                <x-filament::button wire:click="refreshCredit" color="gray" size="sm" outlined
                    icon="heroicon-m-arrow-path" wire:loading.attr="disabled" wire:target="refreshCredit">
                    بروزرسانی
                </x-filament::button>
            </div>

            {{-- Loading --}}
            <div wire:loading wire:target="loadCredit,refreshCredit"
                class="rounded-xl bg-gray-50 p-6 text-center dark:bg-gray-800">
                <x-filament::loading-indicator class="mx-auto h-8 w-8" />

                <p class="mt-3 text-sm text-gray-500">
                    در حال دریافت اطلاعات اعتبار...
                </p>
            </div>

            {{-- Error --}}
            @if ($errorMessage)
                <div
                    class="rounded-xl border border-danger-200 bg-danger-50 p-4 dark:border-danger-800 dark:bg-danger-950">
                    <div class="flex items-center gap-2 text-danger-700 dark:text-danger-400">
                        <x-heroicon-o-exclamation-triangle class="h-5 w-5" />

                        <span class="text-sm font-medium">
                            {{ $errorMessage }}
                        </span>
                    </div>
                </div>
            @endif

            {{-- Credit Data --}}
            @if ($creditData)
                <div wire:loading.remove wire:target="loadCredit,refreshCredit">

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

                        {{-- Current Credit --}}
                        <div
                            class="rounded-xl border border-primary-200 bg-primary-50 p-5 dark:border-primary-800 dark:bg-primary-950">
                            <p class="text-sm font-medium text-primary-700 dark:text-primary-300">
                                اعتبار فعلی
                            </p>

                            <div class="mt-3 flex items-baseline gap-2">
                                <span class="text-2xl font-black text-primary-700 dark:text-primary-300">
                                    {{ number_format((float) $creditData['credit']) }}
                                </span>

                                <span class="text-sm text-primary-600 dark:text-primary-400">
                                    ریال
                                </span>
                            </div>
                        </div>

                        {{-- Yesterday Credit --}}
                        <div
                            class="rounded-xl border border-gray-200 bg-gray-50 p-5 dark:border-gray-700 dark:bg-gray-800">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                                اعتبار روز گذشته
                            </p>

                            <div class="mt-3 flex items-baseline gap-2">
                                <span class="text-2xl font-black text-gray-950 dark:text-white">
                                    {{ number_format((float) ($creditData['yesterday_credit'] ?? 0)) }}
                                </span>

                                <span class="text-sm text-gray-500">
                                    ریال
                                </span>
                            </div>
                        </div>

                        {{-- Gift Credit --}}
                        <div
                            class="rounded-xl border border-success-200 bg-success-50 p-5 dark:border-success-800 dark:bg-success-950">
                            <p class="text-sm font-medium text-success-700 dark:text-success-300">
                                اعتبار هدیه
                            </p>

                            <div class="mt-3 flex items-baseline gap-2">
                                <span class="text-2xl font-black text-success-700 dark:text-success-300">
                                    {{ number_format((float) ($creditData['gift'] ?? 0)) }}
                                </span>

                                <span class="text-sm text-success-600 dark:text-success-400">
                                    ریال
                                </span>
                            </div>
                        </div>

                    </div>

                    {{-- Footer --}}
                    <div
                        class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-gray-200 pt-4 dark:border-gray-700">

                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            آخرین بروزرسانی:
                            {{ $creditData['updated_at'] ?? 'نامشخص' }}
                        </p>

                        @if (!empty($creditData['gift_expires_at']))
                            <p class="text-xs text-success-600 dark:text-success-400">
                                انقضای اعتبار هدیه:
                                {{ $creditData['gift_expires_at'] }}
                            </p>
                        @endif

                    </div>
                </div>
            @endif

        </div>
    </x-filament::section>
</x-filament-widgets::widget>
