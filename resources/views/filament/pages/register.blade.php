<x-filament-panels::page.simple>
    <x-filament::card class="max-w-md mx-auto space-y-6">
        <form wire:submit.prevent="submit" class="space-y-4">
            {{ $this->form }}

            <x-filament::button type="submit" class="w-full">
                Daftar
            </x-filament::button>

            <div class="text-center text-sm text-gray-500">
                Sudah punya akun?
                <a href="/no/login" class="text-primary-600 hover:underline">
                    Login
                </a>
            </div>
        </form>
    </x-filament::card>
</x-filament-panels::page.simple>
