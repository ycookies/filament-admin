<?php

namespace App\Filament\Resources\MemberUsers\Schemas;

use App\Models\MemberUserLevel;
use App\Models\Store;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MemberUserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('基本信息')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('username')
                                    ->label('用户名')
                                    ->required()
                                    ->maxLength(50)
                                    ->unique(ignoreRecord: true)
                                    ->columnSpan(1),

                                TextInput::make('nickname')
                                    ->label('昵称')
                                    ->maxLength(100)
                                    ->columnSpan(1),

                                TextInput::make('phone')
                                    ->label('手机号')
                                    ->tel()
                                    ->maxLength(20)
                                    ->unique(ignoreRecord: true)
                                    ->columnSpan(1),

                                TextInput::make('email')
                                    ->label('邮箱')
                                    ->email()
                                    ->maxLength(100)
                                    ->unique(ignoreRecord: true)
                                    ->columnSpan(1),

                                TextInput::make('password')
                                    ->label('密码')
                                    ->password()
                                    ->maxLength(100)
                                    ->dehydrated(fn ($state) => filled($state))
                                    ->required(fn ($context) => $context === 'create')
                                    ->helperText('创建时必填，编辑时留空则不修改密码')
                                    ->columnSpan(2),
                            ]),
                    ]),

                Section::make('个人资料')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                FileUpload::make('avatar')
                                    ->label('头像(小)')
                                    ->image()
                                    ->directory('avatars')
                                    ->maxSize(2048)
                                    ->columnSpan(1),
                                Select::make('gender')
                                    ->label('性别')
                                    ->options([
                                        0 => '未知',
                                        1 => '男',
                                        2 => '女',
                                    ])
                                    ->columnSpan(1),

                                TextInput::make('realname')
                                    ->label('真实姓名')
                                    ->maxLength(20)
                                    ->columnSpan(1),

                                TextInput::make('signature')
                                    ->label('个性签名')
                                    ->maxLength(255)
                                    ->columnSpan(2),
                            ]),
                    ])
                    ->collapsible(),

                Section::make('账户信息')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('store_id')
                                    ->label('所属店铺')
                                    ->relationship('store', 'store_name')
                                    ->searchable()
                                    ->preload()
                                    ->columnSpan(1),

                                Select::make('vipId')
                                    ->label('VIP等级')
                                    ->relationship('level', 'level_name')
                                    ->searchable()
                                    ->preload()
                                    ->columnSpan(1),

                                DatePicker::make('vipExpire')
                                    ->label('VIP过期时间')
                                    ->columnSpan(1),

                                TextInput::make('balance')
                                    ->label('余额')
                                    ->numeric()
                                    ->default(0)
                                    ->prefix('¥')
                                    ->columnSpan(1),

                                TextInput::make('freeze_price')
                                    ->label('冻结金额')
                                    ->numeric()
                                    ->default(0)
                                    ->prefix('¥')
                                    ->columnSpan(1),

                                TextInput::make('groupId')
                                    ->label('所属分组')
                                    ->numeric()
                                    ->columnSpan(1),
                            ]),
                    ])
                    ->collapsible(),

                Section::make('状态设置')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Toggle::make('status')
                                    ->label('状态')
                                    ->default(true)
                                    ->columnSpan(1),

                                Toggle::make('phoneVerified')
                                    ->label('手机已验证')
                                    ->columnSpan(1),

                                Toggle::make('emailVerified')
                                    ->label('邮箱已验证')
                                    ->columnSpan(1),

                                Toggle::make('is_certified')
                                    ->label('实名认证')
                                    ->columnSpan(1),

                                Toggle::make('is_active')
                                    ->label('激活状态')
                                    ->default(true)
                                    ->columnSpan(1),

                                Toggle::make('isDeleted')
                                    ->label('已删除')
                                    ->columnSpan(1),
                            ]),
                    ])
                    ->collapsible(),

                Section::make('其他信息')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('parent_id')
                                    ->label('上级用户ID')
                                    ->numeric()
                                    ->columnSpan(1),

                                TextInput::make('registerIp')
                                    ->label('注册IP')
                                    ->maxLength(20)
                                    ->columnSpan(1),

                                TextInput::make('lastLoginIp')
                                    ->label('最后登录IP')
                                    ->maxLength(20)
                                    ->columnSpan(1),

                                DatePicker::make('lastLoginTime')
                                    ->label('最后登录时间')
                                    ->columnSpan(1),

                                TextInput::make('messageCount')
                                    ->label('未读消息数')
                                    ->numeric()
                                    ->default(0)
                                    ->columnSpan(1),
                            ]),
                    ])
                    ->collapsible()
                    ->collapsed(),
            ]);
    }
}

