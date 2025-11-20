<?php

namespace App\Filament\Resources\AdminUsers\Schemas;

use App\Models\AdminUser;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;
use Filament\Forms\Components\FileUpload;

class AdminUserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(trans('admin-users.sections.basic'))
                    ->schema([
                        FileUpload::make('avatar')
                            ->label(trans('admin-users.fields.avatar'))
                            ->disk('public')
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
                        TextInput::make('name')
                            ->label(trans('admin-users.fields.name'))
                            ->required()
                            ->maxLength(50),
                        TextInput::make('username')
                            ->label(trans('admin-users.fields.username'))
                            ->required()
                            ->maxLength(50)
                            ->unique(ignoreRecord: true),
                        TextInput::make('email')->required()
                            ->label(trans('admin-users.fields.email'))
                            ->email()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),

                    ])
                    ->columns(2),

                Section::make(trans('admin-users.sections.security'))
                    ->schema([
                        TextInput::make('password')
                            ->label(trans('admin-users.fields.password'))
                            ->password()
                            ->revealable()
                            ->required(fn (string $context): bool => $context === 'create')
                            ->confirmed()
                            ->dehydrated(fn (?string $state): bool => filled($state))
                            ->dehydrateStateUsing(fn (?string $state) => filled($state) ? Hash::make($state) : null),
                        TextInput::make('password_confirmation')
                            ->label(trans('admin-users.fields.password_confirmation'))
                            ->password()
                            ->revealable()
                            ->required(fn (string $context): bool => $context === 'create')
                            ->dehydrated(false),
                        ToggleButtons::make('is_active')
                            ->label(trans('admin-users.fields.is_active'))
                            ->boolean()
                            ->inline()
                            ->grouped()
                            ->default(true)
                            ->options(trans('admin-users.options.status')),
                    ])
                    ->columns(2),
            ]);
    }
}
