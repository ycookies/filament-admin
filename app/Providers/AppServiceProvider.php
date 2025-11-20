<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Dedoc\Scramble\Scramble;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\SecurityScheme;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Support\Enums\IconSize;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Enums\FiltersLayout;
class AppServiceProvider extends ServiceProvider
{

    /**
     * @var array
     */
    protected $routeMiddleware = [
        //'admin.apiAuth'     => \App\Http\Middleware\AdminApiAuth::class,
        'member.apiAuth'     => \App\Http\Middleware\MemberApiAuth::class,
    ];
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // 更早执行，避免 boot() 的延迟
        $this->app->afterResolving('view', function ($view) {
            if (file_exists(base_path('config/scramble.php'))) {
                View::composer('scramble::docs', function ($view) {
                    // 重新指定视图路径
                    $view->setPath(resource_path('views/vendor/dedoc-scramble/docs.blade.php'));
                });
            }
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
        $this->mapAdminApiRoutes();
        $this->mapMemberApiRoutes();
        $this->mapSellerApiRoutes();

        Table::configureUsing(function (Table $table) {

            $table->filtersLayout(FiltersLayout::AboveContent)
            ->recordActionsColumnLabel('操作')
            ->filtersApplyAction(function (Action $action): Action {
                return $action
                    ->icon(Heroicon::MagnifyingGlass)   // 自定义图标
                    ->iconSize(IconSize::Medium);         // 若需调整图标大小

            });
        });

        // 注册 admin-api 文档
        $api_path = config('admin.openapi.admin-api.api_path','admin-api');

        \Dedoc\Scramble\Scramble::registerApi($api_path, [
            'api_path' => $api_path,
            'info' => [
                'version' => config('admin.openapi.admin-api.info.version','1.0.0'),
                'description' => config('admin.openapi.admin-api.info.description','管理端api文档'),
            ],
            'ui' => [
                'title' => config('admin.openapi.admin-api.ui.title','B端Api文档'),
            ]
        ])->withDocumentTransformers(function (OpenApi $openApi) {
            $openApi->secure(
                SecurityScheme::http('Bearer','JWT')
            );
        });

        \Dedoc\Scramble\Scramble::registerUiRoute('docs/'.$api_path,$api_path);
        \Dedoc\Scramble\Scramble::registerJsonSpecificationRoute('docs/'.$api_path.'json', $api_path);
        

        // 注册 seller-api 文档
        $seller_api_path = config('admin.openapi.seller-api.api_path','seller-api');

        $api_domain = env('APP_API_URL');
        $api_domain = str_replace('https://','',$api_domain);
        $api_domain = str_replace('http://','',$api_domain);
        \Dedoc\Scramble\Scramble::registerApi($seller_api_path, [
            'api_path' => $seller_api_path,
            //'api_domain' => $api_domain,
            'info' => [
                'version' => config('admin.openapi.seller-api.info.version','1.0.0'),
                'description' => config('admin.openapi.seller-api.info.description','商家端api文档'),
            ],
            'servers' => [
              'Local' => 'seller-api',
              'Prod'=> env('APP_API_URL').'/'.$seller_api_path,
            ],
            'ui' => [
                'title' => config('admin.openapi.seller-api.ui.title','商家端api文档'),
            ]
        ])->withDocumentTransformers(function (OpenApi $openApi) {
            $openApi->secure(
                SecurityScheme::http('Bearer','JWT')
            );
        });

        \Dedoc\Scramble\Scramble::registerUiRoute('docs/'.$seller_api_path,$seller_api_path);
        \Dedoc\Scramble\Scramble::registerJsonSpecificationRoute('docs/'.$seller_api_path.'json', $seller_api_path);

        Scramble::configure()
            ->withDocumentTransformers(function (OpenApi $openApi) {
                $openApi->secure(
                    SecurityScheme::http('Bearer','JWT')
                );
            });
    }

        // Admin api routes
        protected function mapAdminApiRoutes() {
            if(file_exists(base_path('app/Api/AdminApi/routes.php'))){
                \Illuminate\Support\Facades\Route::prefix('admin-api')
                    ->middleware('api')
                    ->namespace('App\Api\AdminApi\Controllers')
                    ->group(base_path('app/Api/AdminApi/routes.php'));
            }
        }

        // Seller api routes
        protected function mapSellerApiRoutes() {
            if(file_exists(base_path('app/Api/SellerApi/routes.php'))){
                \Illuminate\Support\Facades\Route::prefix('seller-api')
                    ->middleware('api')
                    ->namespace('App\Api\SellerApi\Controllers')
                    ->group(base_path('app/Api/SellerApi/routes.php'));
            }
        }
    
        // member api routes
        protected function mapMemberApiRoutes() {
            if(file_exists(base_path('app/Api/MemberApi/routes.php'))){
                \Illuminate\Support\Facades\Route::prefix('member-api')
                    ->middleware('api')
                    ->namespace('App\Api\MemberApi\Controllers')
                    ->group(base_path('app/Api/MemberApi/routes.php'));
            }
        }


}
