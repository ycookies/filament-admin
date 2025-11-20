@if ($user)
    <div class="flex items-center gap-3">
        <div class="text-sm leading-5 text-gray-700 dark:text-gray-300">
            <div class="font-medium">
                {{ $user->nickname ?? $user->username ?? $user->email }}
            </div>
            @if ($user->vipExpire)
                <div class="text-xs text-gray-500 dark:text-gray-400">
                    VIP 到期：{{ $user->vipExpire->format('Y-m-d') }}
                </div>
            @endif
        </div>

        <x-filament::button
            icon="heroicon-o-user-circle"
            :href="$profileUrl"
            size="sm"
        >
            个人中心
        </x-filament::button>

        <form method="POST" action="{{ $logoutUrl }}">
            @csrf
            <x-filament::button
                type="submit"
                color="gray"
                size="sm"
            >
                退出
            </x-filament::button>
        </form>
    </div>
@else
    <x-filament::button
        icon="heroicon-o-arrow-right-on-rectangle"
        :href="$loginUrl"
    >
        会员登录
    </x-filament::button>
@endif

