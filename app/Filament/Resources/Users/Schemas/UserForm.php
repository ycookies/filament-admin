<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\URL;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Illuminate\Support\Facades\Storage;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Infolists\Components\TextEntry;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('基本信息')
                    ->schema([
                        FileUpload::make('avatar')
                            ->label('用户头像')
                            ->disk('cos')
                            ->visibility('public')
                            ->image()
                            ->avatar()
                            ->imageEditor()
                            ->circleCropper()
                            ->directory('avatars')
                            ->maxSize(2048)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/gif', 'image/webp'])
                            ->helperText('支持 JPG、PNG、GIF、WebP 格式，大小不超过 2MB')
                            ->required('请设置用户头像'),

                        TextInput::make('name', '用户名')
                            ->label('用户名')
                            ->required('请输入用户名')
                            ->maxLength(255, '用户名长度不能超过255个字符'),

                        Select::make('roles')
                            ->relationship('roles', 'alias')
                            ->getOptionLabelFromRecordUsing(fn ($record) => $record->alias ?? $record->name ?? '未命名角色')
                            ->multiple()
                            ->preload()
                            ->searchable()
                            ->label('角色')
                            ->required('请选择角色'),

                        // Select::make('identity', '身份')
                        //     ->required('请选择身份')
                        //     ->label('身份')
                        //     ->default('2')
                        //     ->options([
                        //         '0' => '管理员',
                        //         '1' => '教师',
                        //         '2' => '学生',
                        //         '3' => '家长',
                        //     ]),

                        TextInput::make('phone', '手机号')
                            ->required('请输入手机号')
                            ->label('手机号')
                            ->numeric('请输入有效的手机号码')
                            ->minLength(11, '手机号长度必须为11位')
                            ->maxLength(11, '手机号长度必须为11位')
                            ->unique('users', 'phone', ignoreRecord: true),

                        TextInput::make('email', '邮箱')
                            ->label('邮箱')
                            ->email('请输入有效的邮箱地址')
                            ->maxLength(255, '邮箱长度不能超过255个字符')
                            ->visible(fn(string $operation) => $operation === 'create'),

                        Select::make('sex', '性别')
                            ->required('请选择性别')
                            ->label('性别')
                            ->default('0')
                            ->options([
                                '0' => '男',
                                '1' => '女',
                            ]),
                    ])
                    ->columns(2),

                Section::make('账号状态')
                    ->schema([
                        Toggle::make('is_active')
                            ->label('启用状态')
                            ->helperText('关闭后用户将无法登录系统')
                            ->default(true)
                            ->inline(false),

                        Select::make('status')
                            ->label('账号状态')
                            ->options([
                                '1' => '已激活',
                                '0' => '封禁',
                                '2' => '未通过',
                                '3' => '待验证',
                                '4' => '待审核',
                            ])
                            ->default('1')
                            ->required(),

                        Placeholder::make('last_login_at')
                            ->label('最后登录时间')
                            ->content(fn($record) => $record?->last_login_at ? $record->last_login_at->diffForHumans() : '从未登录')
                            ->visible(fn(string $operation) => $operation === 'edit'),

                        TextEntry::make('created_at')
                            ->label('创建时间')
                            ->formatStateUsing(fn($state) => $state ? $state->format('Y-m-d H:i:s') : '-')
                            ->visible(fn(string $operation) => $operation === 'edit')

                    ])
                    ->columns(2),

                Section::make('密码设置')
                    ->schema([
                        Toggle::make('enable_password_setting')
                            ->label('登录密码设置')
                            ->helperText('开启后可以设置或修改用户登录密码')
                            ->default(fn (string $operation) => $operation === 'create')
                            ->live()
                            ->inline(false)->columnSpanFull(),

                        TextInput::make('password')
                            ->label('新密码')
                            ->password()

                            ->revealable()
                            ->minLength(6, '密码长度至少6位')
                            ->maxLength(255, '密码长度不能超过255个字符')
                            ->required(fn($get) => $get('enable_password_setting'))
                            ->helperText('密码需至少包含6个字符，建议使用字母、数字、符号组合')
                            ->visible(fn($get) => $get('enable_password_setting')),

                        TextInput::make('confirm_password')
                            ->label('确认密码')
                            ->password()
                            ->revealable()
                            ->same('password')
                            ->dehydrated(false)
                            ->required(fn($get) => $get('enable_password_setting'))
                            ->visible(fn($get) => $get('enable_password_setting')),
                    ])
                    ->columns(2)
                    ->collapsible(),

            ]);
    }
}
