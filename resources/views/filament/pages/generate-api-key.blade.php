<x-filament-panels::page>
    <div class="w-full" x-data="{ copied: false }">
        <form wire:submit="generateApiKey">
            <div style="margin-bottom: 1rem;">
                <x-filament::input.wrapper class="w-full">
                    <x-filament::input
                        id="key"
                        type="text"
                        readonly
                        placeholder="*************************************"
                        value="{{ $key }}"
                    />
                </x-filament::input.wrapper>
            </div>

            <div style="display: flex; align-items: center; gap: 0.75rem;">
                <x-filament::button type="submit">
                    Generate New API Key
                </x-filament::button>

                @if ($hasGeneratedKey)
                    <x-filament::button
                        type="button"
                        color="gray"
                        x-on:click="
                            navigator.clipboard.writeText($wire.key);
                            copied = true;
                            setTimeout(() => copied = false, 2000);
                        "
                    >
                        <span x-show="!copied">Copy</span>
                        <span x-show="copied" x-cloak>Copied!</span>
                    </x-filament::button>
                @endif
            </div>
        </form>
    </div>
</x-filament-panels::page>
