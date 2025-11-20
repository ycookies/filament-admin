<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use App\Filament\Pages\Dashboard;
use App\Models\AdminMenu;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Resma\FilamentAwinTheme\FilamentAwinTheme;
use App\Filament\DiyWidgets\AdminApiDocsWidget;
use App\Filament\DiyWidgets\SellerApiDocsWidget;
use App\Filament\DiyWidgets\MemberApiDocsWidget;
use Filament\Navigation\NavigationBuilder;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            //->authGuard('admin')
            ->login()
            ->colors([
                'primary' => Color::Blue,
                'gray'    => Color::Slate,
            ])
            ->renderHook(
                'panels::head.end', // 在 HTML head 标签的末尾注入
                fn (): string => '<style>
                    .fi-sidebar .fi-sidebar-nav-groups {
                        row-gap: 0 !important; /* 使用 !important 确保覆盖 */
                    }
                    .fi-sidebar{
                        background-color:#ffffff;
                        box-shadow: 8px 1px 5px 0px rgb(0 0 0 / 4%);
                    }
                    /* 处理暗色模式 */
                    .dark .fi-sidebar {
                        background-color:transparent;
                        box-shadow: 8px 1px 5px 0px rgb(248 243 243 / 7%);
                    }
                        
                        
                </style>',
            )
            ->sidebarWidth('14rem')
            //->sidebarFullyCollapsibleOnDesktop() //完全折叠
            ->sidebarCollapsibleOnDesktop()
            ->brandName('速码邦后台')
            ->brandLogo(fn()=>view('filament.logo.brand',['name'=>'速码邦']))
            // ->navigation(
            //     AdminMenu::generate()
            //         ->panel($panel->getId())
            //         ->cacheTime(0)
            //         ->toClosure()
            // )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->discoverWidgets(in: app_path('Filament/DiyWidgets'), for: 'App\Filament\DiyWidgets')
            ->widgets([
                AccountWidget::class,
                // AdminApiDocsWidget::class,
                // SellerApiDocsWidget::class,
                // MemberApiDocsWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->plugins([
                FilamentShieldPlugin::make(),
                FilamentAwinTheme::make(),
                // \Biostate\FilamentMenuBuilder\FilamentMenuBuilderPlugin::make(),
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
