<x-filament-widgets::widget>
    <x-filament::section>
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm ring-1 ring-gray-950/5 dark:ring-white/10 overflow-hidden hover:shadow-md transition-shadow p-6">
            <div class="space-y-4">
                {{-- 书籍封面 --}}
                <div class="flex justify-center">
                    <div class="w-48 h-64 bg-gray-100 dark:bg-gray-700 rounded-lg shadow-lg overflow-hidden">
                        <img src="{{ asset('images/seller-api-logo.jpg') }}" 
                             alt="商家端接口文档" 
                             class="w-full h-full object-cover">
                    </div>
                </div>

                {{-- 标题和标签 --}}
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">商家端接口文档</h3>
                        <span class="inline-flex items-center gap-x-1 rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset bg-purple-50 text-purple-700 ring-purple-600/10 dark:bg-purple-400/10 dark:text-purple-400 dark:ring-purple-400/30">
                            商家端
                        </span>
                    </div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">已集成授权模块</p>
                </div>

                {{-- 底部操作栏 --}}
                <div class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-gray-700">
                    <span class="text-sm font-medium text-gray-900 dark:text-white">免费</span>
                    <x-filament::button href="/docs/seller-api-docs" tag="a">
                        查看
                    </x-filament::button>
                </div>
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>

