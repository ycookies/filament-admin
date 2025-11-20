{{-- <x-filament::button size="sm" icon="heroicon-o-user" wire:click="openUserLoginModal">
    登录
</x-filament::button> --}}
<x-filament::modal alignment="center" width="5xl" slide-over :close-by-clicking-away="false">
    <x-slot name="trigger">
        <x-filament::button>
            登录
        </x-filament::button>
    </x-slot>

    <x-filament::card>
        <div class="flex flex-col items-center justify-center">
            <h1 class="text-2xl font-bold">登录</h1>
            <p class="text-sm text-gray-500">请输入您的手机号和密码</p>
            <x-filament::input name="phone" label="手机号" />
            <x-filament::input name="password" label="密码" type="password" />
            <x-filament::button type="submit">登录</x-filament::button>
        </div>
    </x-filament::card>
</x-filament::modal>