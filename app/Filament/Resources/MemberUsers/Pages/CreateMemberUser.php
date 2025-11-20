<?php

namespace App\Filament\Resources\MemberUsers\Pages;

use App\Filament\Resources\MemberUsers\MemberUserResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Hash;

class CreateMemberUser extends CreateRecord
{
    protected static string $resource = MemberUserResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // 如果设置了密码，进行加密
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        return $data;
    }
}

