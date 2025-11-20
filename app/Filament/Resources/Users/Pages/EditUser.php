<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;
    protected static ?string $title = '编辑用户';

    protected function getHeaderActions(): array
    {
        return [
            // 快速重置密码 Action
            Action::make('resetPassword')
                ->label('重置密码')
                ->icon('heroicon-o-key')
                ->color('warning')
                ->requiresConfirmation()
                ->modalHeading('重置用户密码')
                ->modalDescription('密码将被重置为: 123456，请及时通知用户修改密码')
                ->modalSubmitActionLabel('确认重置')
                ->action(function (Model $record) {
                    $record->update([
                        'password' => Hash::make('123456')
                    ]);

                    Notification::make()
                        ->success()
                        ->title('密码重置成功')
                        ->body('用户密码已重置为: 123456')
                        ->send();
                })
                ->visible(fn () => auth()->user()->can('update', $this->record)),

            // 切换用户激活状态
            Action::make('toggleActive')
                ->label(fn (Model $record) => $record->is_active ? '禁用用户' : '启用用户')
                ->icon(fn (Model $record) => $record->is_active ? 'heroicon-o-lock-closed' : 'heroicon-o-lock-open')
                ->color(fn (Model $record) => $record->is_active ? 'danger' : 'success')
                ->requiresConfirmation()
                ->modalHeading(fn (Model $record) => $record->is_active ? '确认禁用用户?' : '确认启用用户?')
                ->modalDescription(fn (Model $record) => $record->is_active
                    ? '禁用后该用户将无法登录系统'
                    : '启用后该用户可以正常登录系统')
                ->action(function (Model $record) {
                    $newStatus = !$record->is_active;
                    $record->update(['is_active' => $newStatus]);

                    Notification::make()
                        ->success()
                        ->title($newStatus ? '用户已启用' : '用户已禁用')
                        ->send();
                })
                ->visible(fn () => auth()->user()->can('update', $this->record)),

            DeleteAction::make()
                ->label('删除用户')
                ->requiresConfirmation()
                ->modalHeading('删除用户')
                ->modalDescription('确定要删除这个用户吗？此操作不可恢复！')
                ->successNotificationTitle('用户已删除'),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // 编辑页面不显示密码字段的值
        $data['password'] = '';
        $data['confirm_password'] = '';
        $data['enable_password_setting'] = false;

        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $passwordChanged = false;

        // 处理密码更新
        if (!empty($data['password']) && !empty($data['enable_password_setting'])) {
            // 验证两次密码是否一致（前端验证的双重保险）
            if (isset($data['confirm_password']) && $data['password'] !== $data['confirm_password']) {
                Notification::make()
                    ->danger()
                    ->title('密码更新失败')
                    ->body('两次输入的密码不一致')
                    ->send();

                // 移除密码相关字段，不更新
                unset($data['password'], $data['confirm_password'], $data['enable_password_setting']);
            } else {
                $data['password'] = Hash::make($data['password']);
                $passwordChanged = true;
            }
        } else {
            // 如果没有启用密码设置或密码为空，则不更新密码字段
            unset($data['password']);
        }

        // 移除不需要保存的字段
        unset($data['confirm_password'], $data['enable_password_setting']);

        // 更新用户记录
        $record->update($data);

        // 如果密码已更改，发送额外的通知
        if ($passwordChanged) {
            Notification::make()
                ->success()
                ->title('密码已更新')
                ->body('用户密码已成功修改，请及时通知用户')
                ->send();
        }

        return $record;
    }

    protected function getSavedNotification(): ?\Filament\Notifications\Notification
    {
        return Notification::make()
            ->success()
            ->title('保存成功')
            ->body('用户信息已更新');
    }

    protected function getRedirectUrl(): string
    {
        // 保存后跳转到列表页
        return $this->getResource()::getUrl('index');
    }

}
