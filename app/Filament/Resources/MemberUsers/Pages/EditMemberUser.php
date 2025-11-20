<?php

namespace App\Filament\Resources\MemberUsers\Pages;

use App\Filament\Resources\MemberUsers\MemberUserResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Hash;

class EditMemberUser extends EditRecord
{
    protected static string $resource = MemberUserResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // 如果密码为空，则移除该字段，不更新密码
        if (isset($data['password']) && empty($data['password'])) {
            unset($data['password']);
        } elseif (isset($data['password']) && !empty($data['password'])) {
            // 如果设置了新密码，进行加密
            $data['password'] = Hash::make($data['password']);
        }

        return $data;
    }
}

