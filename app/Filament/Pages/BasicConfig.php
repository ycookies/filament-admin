<?php

namespace App\Filament\Pages;

use App\Models\SystemSetting;
use Filament\Actions\Action;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Grid;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Cache;
use Filament\Schemas\Schema;
use UnitEnum;
use Filament\Facades\Filament;
use App\Models\AdminSetting;
use Filament\Forms\Components\Radio;
use Livewire\Component;
use App\Filament\Infolists\Components\AlertEntry;
use Guava\IconPicker\Forms\Components\IconPicker;
class BasicConfig extends Page
{
    protected string $view = 'filament.pages.basic-config';

    protected static ?string $title = '基础配置';

    protected static ?string $navigationLabel = '基础配置';

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string | UnitEnum | null $navigationGroup = '系统管理';

    protected static ?int $navigationSort = 1;

    protected $refresh_sidebar = false;
    public static function canAccess(): bool
    {
        // Only allow access in the admin panel
        return Filament::getCurrentPanel()?->getId() === 'admin';
    }

    public static function shouldRegisterNavigation(): bool
    {
        // Only show in navigation for the admin panel
        return Filament::getCurrentPanel()?->getId() === 'admin';
    }

    public static function getUrl(array $parameters = [], bool $isAbsolute = true, ?string $panel = null, ?\Illuminate\Database\Eloquent\Model $tenant = null): string
    {
        // Only generate URL for admin panel to prevent route errors
        if ((Filament::getCurrentPanel()?->getId() ?? $panel) !== 'admin') {
            return '#';
        }

        return parent::getUrl($parameters, $isAbsolute, $panel, $tenant);
    }

    public ?array $data = [];
    
    public function mount(): void
    {
        $this->loadSettings();
    }
    
    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('基础配置')
                    ->tabs([
                        // 系统配置 Tab
                        self::systemTab(),
                        // 短信配置 Tab
                        self::smsTab(),
                        // OSS 配置 Tab
                        Tabs\Tab::make('OSS 配置')
                            ->icon('heroicon-o-cloud-arrow-up')
                            ->schema([
                                Section::make('阿里云 OSS 配置')
                                    ->description('配置阿里云对象存储服务参数')
                                    ->schema([
                                        Toggle::make('oss_enabled')
                                            ->label('启用 OSS 服务')
                                            ->default(false),
                                            
                                        TextInput::make('oss_access_key_id')
                                            ->label('Access Key ID')
                                            ->placeholder('请输入阿里云 Access Key ID')
                                            ->maxLength(255),
                                            
                                        TextInput::make('oss_access_key_secret')
                                            ->label('Access Key Secret')
                                            ->placeholder('请输入阿里云 Access Key Secret')
                                            ->maxLength(255),
                                            
                                        TextInput::make('oss_bucket')
                                            ->label('存储桶名称')
                                            ->placeholder('请输入 OSS 存储桶名称')
                                            ->maxLength(100),
                                            
                                        TextInput::make('oss_endpoint')
                                            ->label('OSS 端点')
                                            ->placeholder('oss-cn-hangzhou.aliyuncs.com')
                                            ->maxLength(255),
                                            
                                        TextInput::make('oss_region')
                                            ->label('OSS 区域')
                                            ->placeholder('cn-hangzhou')
                                            ->maxLength(50),
                                            
                                        TextInput::make('oss_domain')
                                            ->label('自定义域名')
                                            ->placeholder('https://your-domain.com')
                                            ->url()
                                            ->maxLength(255)
                                            ->helperText('可选：自定义 OSS 访问域名'),
                                    ])
                                    ->columns(2),
                                    
                                Section::make('文件上传配置')
                                    ->schema([
                                        TextInput::make('oss_max_file_size')
                                            ->label('最大文件大小(MB)')
                                            ->numeric()
                                            ->default(10)
                                            ->minValue(1)
                                            ->maxValue(1000)
                                            ->helperText('单个文件最大上传大小'),
                                            
                                        Textarea::make('oss_allowed_extensions')
                                            ->label('允许的文件扩展名')
                                            ->placeholder('jpg,jpeg,png,gif,pdf,doc,docx')
                                            ->helperText('用逗号分隔多个扩展名'),
                                            
                                        TextInput::make('oss_path_prefix')
                                            ->label('文件路径前缀')
                                            ->placeholder('uploads/')
                                            ->maxLength(100)
                                            ->helperText('文件在 OSS 中的存储路径前缀'),
                                    ])
                                    ->columns(1),

                                    Action::make('save_oss')
                                    ->label('保存')
                                    ->icon('heroicon-o-check')
                                    //->color('success')
                                    ->action('saveOssConfig'),
                            ]),
                            
                        // 微信支付配置 Tab
                        Tabs\Tab::make('微信支付')
                            ->icon('heroicon-o-credit-card')
                            ->schema([
                                Section::make('微信支付配置')
                                    ->description('配置微信支付服务参数')
                                    ->schema([
                                        Toggle::make('wechat_pay_enabled')
                                            ->label('启用微信支付')
                                            ->default(false),
                                            
                                        TextInput::make('wechat_pay_app_id')
                                            ->label('微信 App ID')
                                            ->placeholder('请输入微信 App ID')
                                            ->maxLength(100),
                                            
                                        TextInput::make('wechat_pay_mch_id')
                                            ->label('商户号')
                                            ->placeholder('请输入微信支付商户号')
                                            ->maxLength(50),
                                            
                                        TextInput::make('wechat_pay_api_key')
                                            ->label('API 密钥')
                                            ->placeholder('请输入微信支付 API 密钥')
                                            ->maxLength(255)
                                            ->password(),
                                            
                                        TextInput::make('wechat_pay_cert_path')
                                            ->label('证书路径')
                                            ->placeholder('/path/to/cert.pem')
                                            ->maxLength(500)
                                            ->helperText('微信支付证书文件路径'),
                                            
                                        TextInput::make('wechat_pay_key_path')
                                            ->label('私钥路径')
                                            ->placeholder('/path/to/key.pem')
                                            ->maxLength(500)
                                            ->helperText('微信支付私钥文件路径'),
                                            
                                        Select::make('wechat_pay_environment')
                                            ->label('支付环境')
                                            ->options([
                                                'sandbox' => '沙箱环境',
                                                'production' => '生产环境',
                                            ])
                                            ->default('sandbox'),
                                            
                                        TextInput::make('wechat_pay_notify_url')
                                            ->label('支付回调地址')
                                            ->placeholder('https://your-domain.com/api/wechat/pay/notify')
                                            ->url()
                                            ->maxLength(500)
                                            ->helperText('微信支付结果通知地址'),
                                    ])
                                    ->columns(2),
                                    Action::make('save_wechat_pay')
                                    ->label('保存')
                                    ->icon('heroicon-o-check')
                                    //->color('success')
                                    ->action('saveWechatPayConfig'),
                            ]),
                            
                        // 支付宝支付配置 Tab
                        Tabs\Tab::make('支付宝支付')
                            ->icon('heroicon-o-banknotes')
                            ->schema([
                                Section::make('支付宝支付配置')
                                    ->description('配置支付宝支付服务参数')
                                    ->schema([
                                        Toggle::make('alipay_enabled')
                                            ->label('启用支付宝支付')
                                            ->default(false),
                                            
                                        TextInput::make('alipay_app_id')
                                            ->label('支付宝 App ID')
                                            ->placeholder('请输入支付宝 App ID')
                                            ->maxLength(100),
                                            
                                        TextInput::make('alipay_private_key')
                                            ->label('应用私钥')
                                            ->placeholder('请输入应用私钥')
                                            ->maxLength(2000)
                                            ->helperText('支付宝应用私钥，支持多行输入'),
                                            
                                        TextInput::make('alipay_public_key')
                                            ->label('支付宝公钥')
                                            ->placeholder('请输入支付宝公钥')
                                            ->maxLength(2000)
                                            ->helperText('支付宝公钥，支持多行输入'),
                                            
                                        TextInput::make('alipay_gateway_url')
                                            ->label('支付网关地址')
                                            ->placeholder('https://openapi.alipay.com/gateway.do')
                                            ->url()
                                            ->maxLength(500)
                                            ->helperText('支付宝支付网关地址'),
                                            
                                        Select::make('alipay_environment')
                                            ->label('支付环境')
                                            ->options([
                                                'sandbox' => '沙箱环境',
                                                '生产环境' => '生产环境',
                                            ])
                                            ->default('sandbox'),
                                            
                                        TextInput::make('alipay_notify_url')
                                            ->label('支付回调地址')
                                            ->placeholder('https://your-domain.com/api/alipay/notify')
                                            ->url()
                                            ->maxLength(500)
                                            ->helperText('支付宝支付结果通知地址'),
                                            
                                        TextInput::make('alipay_return_url')
                                            ->label('支付返回地址')
                                            ->placeholder('https://your-domain.com/payment/return')
                                            ->url()
                                            ->maxLength(500)
                                            ->helperText('支付完成后跳转地址'),
                                    ])
                                    ->columns(2),
                                    Action::make('save_alipay')
                                    ->label('保存')
                                    ->icon('heroicon-o-check')
                                    //->color('success')
                                    ->action('saveAlipayConfig'),
                            ])
                        ])
                    ->persistTabInQueryString()
                    ->columnSpanFull()->vertical()
            ])
            ->statePath('data');
    }

    // SystemTab 系统配置
    public static function systemTab(){
        return Tabs\Tab::make('系统配置')
        ->icon('heroicon-o-cog')
        ->schema([
            AlertEntry::make('alerts')
                        ->dismissible()        // default dismissible flag
                        ->softColor()          // use the pastel palette unless alert overrides it
                        ->alertClasses(['shadow-lg']) // extra Tailwind/utility classes for every alert
                        ->state(fn ($record) => [
                            [
                                'style' => 'success',
                                'title' => '操作成功',
                                'message' => '新插件已经成功安装。',
                                'links' => [
                                    ['label' => '查看详情', 'url' => '#'],
                                ],
                            ]
                        ]),
                        // 选择图标
                        IconPicker::make('system_menu_icon')
                            ->label('菜单图标')
                            ->helperText('选择菜单图标')
                            ->default('heroicon-o-home'),
             //菜单图标展示方式 分组展示，子级展示 使用select选择
            Radio::make('system_menu_icon_display')->inline()->helperText('filament 只支持展示其中一种，请选择一种展示方式')
                ->label('菜单图标展示方式')
                ->options([
                    'group' => '父级菜单 展示图标',
                    'child' => '子级菜单 展示图标',
                ])
                ->default('group'),
                Action::make('save_system')
                    ->label('保存')
                    ->icon('heroicon-o-check')
                    //->color('success')
                    ->action('saveSystem'),
        ]);
    }
    // SmsTab
    public static function smsTab(){
        return Tabs\Tab::make('短信配置')
        ->icon('heroicon-o-chat-bubble-left-right')
        ->schema([
            Section::make('阿里云短信配置')
                ->description('配置阿里云短信服务参数')
                ->schema([
                    Toggle::make('sms_enabled')
                        ->label('启用短信服务')
                        ->default(false),
                        
                    TextInput::make('sms_access_key_id')
                        ->label('Access Key ID')
                        ->placeholder('请输入阿里云 Access Key ID')
                        ->maxLength(255),
                        
                    TextInput::make('sms_access_key_secret')
                        ->label('Access Key Secret')
                        ->placeholder('请输入阿里云 Access Key Secret')
                        ->maxLength(255),
                        
                    TextInput::make('sms_sign_name')
                        ->label('短信签名')
                        ->placeholder('请输入短信签名')
                        ->maxLength(100),
                        
                    TextInput::make('sms_template_code')
                        ->label('短信模板代码')
                        ->placeholder('请输入短信模板代码')
                        ->maxLength(100),
                        
                    TextInput::make('sms_endpoint')
                        ->label('短信服务端点')
                        ->placeholder('dysmsapi.aliyuncs.com')
                        ->default('dysmsapi.aliyuncs.com')
                        ->maxLength(255),
                ])
                ->columns(2),
                
            Section::make('短信发送配置')
                ->schema([
                    TextInput::make('sms_daily_limit')
                        ->label('每日发送限制')
                        ->numeric()
                        ->default(100)
                        ->minValue(1)
                        ->maxValue(10000)
                        ->helperText('单个手机号每日最大发送次数'),
                        
                    TextInput::make('sms_interval')
                        ->label('发送间隔(秒)')
                        ->numeric()
                        ->default(60)
                        ->minValue(1)
                        ->maxValue(3600)
                        ->helperText('同一手机号发送短信的最小间隔时间'),
                ])
                ->columns(2),
                Action::make('save_sms')
                    ->label('保存')
                    ->icon('heroicon-o-check')
                    //->color('success')
                    ->action('saveSmsConfig'),
                ]);
                
    }


    public function loadSettings(): void
    {
        $systemdata = AdminSetting::getByGroup('system');
        $smsdata = AdminSetting::getByGroup('sms');
        $ossdata = AdminSetting::getByGroup('oss');
        $wechat_paydata = AdminSetting::getByGroup('wechat_pay');
        $alipaydata = AdminSetting::getByGroup('alipay');
        $this->data = array_merge(
            $systemdata,
            $smsdata,
            $ossdata,
            $wechat_paydata,
            $alipaydata
        );
    }

    public function saveSystem(): void
    {
        $this->refresh_sidebar = true;
        $this->saveConfigGroup('system', [
            'system_menu_icon_display',
        ]);
        
    }
    
    public function saveSmsConfig(): void
    {
        $this->saveConfigGroup('sms', [
            'sms_enabled',
            'sms_access_key_id',
            'sms_access_key_secret',
            'sms_sign_name',
            'sms_template_code',
            'sms_endpoint',
            'sms_daily_limit',
            'sms_interval',
        ]);
    }
    
    public function saveOssConfig(): void
    {
        $this->saveConfigGroup('oss', [
            'oss_enabled',
            'oss_access_key_id',
            'oss_access_key_secret',
            'oss_bucket',
            'oss_endpoint',
            'oss_region',
            'oss_domain',
            'oss_max_file_size',
            'oss_allowed_extensions',
            'oss_path_prefix',
        ]);
    }
    
    public function saveWechatPayConfig(): void
    {
        $this->saveConfigGroup('wechat_pay', [
            'wechat_pay_enabled',
            'wechat_pay_app_id',
            'wechat_pay_mch_id',
            'wechat_pay_api_key',
            'wechat_pay_cert_path',
            'wechat_pay_key_path',
            'wechat_pay_environment',
            'wechat_pay_notify_url',
        ]);
    }
    
    public function saveAlipayConfig(): void
    {
        $this->saveConfigGroup('alipay', [
            'alipay_enabled',
            'alipay_app_id',
            'alipay_private_key',
            'alipay_public_key',
            'alipay_gateway_url',
            'alipay_environment',
            'alipay_notify_url',
            'alipay_return_url',
        ]);
    }
    
    public function saveAllConfig(): void
    {
        $this->saveSmsConfig();
        $this->saveOssConfig();
        $this->saveWechatPayConfig();
        $this->saveAlipayConfig();
        
        Notification::make()
            ->success()
            ->title('所有配置保存成功')
            ->body('基础配置已全部保存完成')
            ->send();
    }
    
    private function saveConfigGroup(string $group, array $keys): void
    {
        $savedCount = 0;
    
        $group_data = [];
        foreach ($keys as $key) {
            if (isset($this->data[$key])) {
                $value = $this->data[$key];
                $type = $this->getValueType($value);
                $group_data[$key] = $value;
                //SystemSetting::set($key, $value, $type);
                $savedCount++;
            }
        }
        AdminSetting::groupSave($group, $group_data);
        
        // 清除缓存
        Cache::forget('system_settings');
        
        Notification::make()
            ->success()
            ->title('配置保存成功')
            ->body("已保存 {$savedCount} 个 {$group} 配置项")
            ->send();

        if($this->refresh_sidebar){
            $this->dispatch('refresh-sidebar');
        }
    }
    
    private function getValueType($value): string
    {
        if (is_bool($value)) {
            return 'boolean';
        } elseif (is_numeric($value)) {
            return is_float($value) ? 'float' : 'integer';
        } elseif (is_array($value)) {
            return 'array';
        } else {
            return 'string';
        }
    }
}
