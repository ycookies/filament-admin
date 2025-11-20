<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;
    protected static ?string $title = '创建用户';
    
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Strip non-persisted fields
        unset($data['enable_password_setting'], $data['confirm_password']);

        // Ensure password is hashed if provided
        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        return $data;
    }
   protected function afterCreate(): void
    {
        // 重定向到列表页面
        $this->redirect($this->getRedirectUrl());
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

}
