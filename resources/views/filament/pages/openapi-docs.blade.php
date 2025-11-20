<x-filament-panels::page>
    <x-filament::section>
        <x-slot name="heading">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">开放接口文档 全部</h2>
        </x-slot>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            {{-- 管理端接口文档卡片 --}}
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm ring-1 ring-gray-950/5 dark:ring-white/10 overflow-hidden hover:shadow-md transition-shadow p-6">
                <div class="space-y-4">
                    {{-- 书籍封面 --}}
                    <div class="flex justify-center">
                        <div class="w-48 h-64 bg-gray-100 dark:bg-gray-700 rounded-lg shadow-lg overflow-hidden">
                            <img src="{{ asset('images/admin-api-logo.jpg') }}" 
                                 alt="管理端接口文档" 
                                 class="w-full h-full object-cover">
                        </div>
                    </div>

                    {{-- 标题和标签 --}}
                    <div>
                        <div class="flex items-center gap-2 mb-2">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">管理端接口文档</h3>
                            <span class="inline-flex items-center gap-x-1 rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset bg-blue-50 text-blue-700 ring-blue-600/10 dark:bg-blue-400/10 dark:text-blue-400 dark:ring-blue-400/30">
                                管理端
                            </span>
                        </div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">已集成授权模块</p>
                    </div>

                    {{-- 底部操作栏 --}}
                    <div class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-gray-700">
                        <span class="text-sm font-medium text-gray-900 dark:text-white">免费</span>
                        <a href="#" class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-semibold shadow-sm ring-1 transition-colors bg-blue-600 text-white ring-gray-950/10 hover:bg-blue-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 dark:ring-white/20 dark:hover:bg-blue-500">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            查看
                        </a>
                    </div>
                </div>
            </div>

            {{-- 商家端接口文档卡片 --}}
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm ring-1 ring-gray-950/5 dark:ring-white/10 overflow-hidden hover:shadow-md transition-shadow p-6">
                <div class="space-y-4">
                    {{-- 书籍封面 --}}
                    <div class="flex justify-center">
                        <div class="w-48 h-64 bg-gray-100 dark:bg-gray-700 rounded-lg shadow-lg overflow-hidden">
                            <img src="{{ asset('images/member-api-logo.jpg') }}" 
                                 alt="商家端接口文档" 
                                 class="w-full h-full object-cover">
                        </div>
                    </div>

                    {{-- 标题和标签 --}}
                    <div>
                        <div class="flex items-center gap-2 mb-2">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">商家端接口文档</h3>
                            <span class="inline-flex items-center gap-x-1 rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset bg-blue-50 text-blue-700 ring-blue-600/10 dark:bg-blue-400/10 dark:text-blue-400 dark:ring-blue-400/30">
                                商家端
                            </span>
                        </div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">已集成授权模块</p>
                    </div>

                    {{-- 底部操作栏 --}}
                    <div class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-gray-700">
                        <span class="text-sm font-medium text-gray-900 dark:text-white">免费</span>
                        <a href="#" class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-semibold shadow-sm ring-1 transition-colors bg-blue-600 text-white ring-gray-950/10 hover:bg-blue-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600 dark:ring-white/20 dark:hover:bg-blue-500">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            查看
                        </a>
                    </div>
                </div>
            </div>

            {{-- C端接口文档卡片 --}}
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm ring-1 ring-gray-950/5 dark:ring-white/10 overflow-hidden hover:shadow-md transition-shadow p-6">
                <div class="space-y-4">
                    {{-- 书籍封面 --}}
                    <div class="flex justify-center">
                        <div class="w-48 h-64 bg-gray-100 dark:bg-gray-700 rounded-lg shadow-lg overflow-hidden">
                            <img src="{{ asset('images/seller-api-logo.jpg') }}" 
                                 alt="C端接口文档" 
                                 class="w-full h-full object-cover">
                        </div>
                    </div>

                    {{-- 标题和标签 --}}
                    <div>
                        <div class="flex items-center gap-2 mb-2">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">C端接口文档</h3>
                            <span class="inline-flex items-center gap-x-1 rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset bg-green-50 text-green-700 ring-green-600/10 dark:bg-green-400/10 dark:text-green-400 dark:ring-green-400/30">
                                用户端
                            </span>
                        </div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">已集成授权模块</p>
                    </div>

                    {{-- 底部操作栏 --}}
                    <div class="flex items-center justify-between pt-4 border-t border-gray-200 dark:border-gray-700">
                        <span class="text-sm font-medium text-gray-900 dark:text-white">免费</span>
                        <a href="#" class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-semibold shadow-sm ring-1 transition-colors bg-green-600 text-white ring-gray-950/10 hover:bg-green-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-green-600 dark:ring-white/20 dark:hover:bg-green-500">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            查看
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </x-filament::section>
</x-filament-panels::page>
