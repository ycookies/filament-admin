<?php

namespace App\Filament\Pages;

use DanHarrin\LivewireRateLimiting\Exceptions\TooManyRequestsException;
use DanHarrin\LivewireRateLimiting\WithRateLimiting;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Schemas\Components\Form;
use Filament\Auth\Http\Responses\Contracts\LoginResponse;
use Filament\Models\Contracts\FilamentUser;
use Filament\Notifications\Notification;
use Filament\Pages\SimplePage;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;
use Illuminate\Validation\ValidationException;
use Filament\Schemas\Schema;

class AccountLogin extends SimplePage
{
    use WithRateLimiting;
    use InteractsWithForms;

    protected string $view = 'filament.pages.account-login';

    public ?array $data = [];

    public function mount(): void
    {
        $this->extraBodyAttributes = [
            'class' => 'login-custom-class',
        ];
        if (Filament::auth()->check()) {
            redirect()->intended(Filament::getUrl());
        }

        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('phone')
                    ->label('手机号')
                    ->placeholder('请输入您的手机号')
                    ->required()
                    ->autocomplete()
                    ->autofocus()
                    ->prefixIcon('heroicon-m-phone')
                    ->maxLength(11)
                    ->rule('regex:/^1[3456789]\d{9}$/')
                    ->validationMessages([
                        'regex' => '请输入有效的手机号码',
                    ])
                    ->extraInputAttributes(['tabindex' => 1]),
                
                TextInput::make('password')
                    ->label('密码')
                    ->password()
                    ->revealable()
                    ->required()
                    ->autocomplete('current-password')
                    ->prefixIcon('heroicon-m-lock-closed')
                    ->extraInputAttributes(['tabindex' => 2]),
                
                Checkbox::make('remember')
                    ->label('记住我'),
            ])
            ->statePath('data');
    }

    public function authenticate(): ?LoginResponse
    {
        try {
            $this->rateLimit(5);
        } catch (TooManyRequestsException $exception) {
            Notification::make()
                ->title('尝试次数过多')
                ->body("请等待 {$exception->secondsUntilAvailable} 秒后重试")
                ->danger()
                ->send();

            return null;
        }

        $data = $this->form->getState();

        if (! Filament::auth()->attempt([
            'phone' => $data['phone'],
            'password' => $data['password'],
        ], $data['remember'] ?? false)) {
            throw ValidationException::withMessages([
                'data.phone' => '邮箱或密码错误',
            ]);
        }

        $user = Filament::auth()->user();

        if ($user instanceof FilamentUser && ! $user->canAccessPanel(Filament::getCurrentPanel())) {
            Filament::auth()->logout();
            
            throw ValidationException::withMessages([
                'data.phone' => '您没有权限访问此面板',
            ]);
        }

        session()->regenerate();

        return app(LoginResponse::class);
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('authenticate')
                ->label('登录')
                ->submit('authenticate'),
        ];
    }

    public function getRegisterAction(): Action
    {
        return Action::make('register')
            ->link()
            ->label('报名')
            ->url(filament()->getRegistrationUrl());
    }

    public function getTitle(): string|Htmlable
    {
        return '登录 智慧校园管理系统';
    }

    public function getHeading(): string|Htmlable
    {
        return '登录 智慧校园管理系统';
    }

    public function getSubheading(): string|Htmlable|null
    {
        if (! filament()->hasRegistration()) {
            return null;
        }

        return new HtmlString('没有帐户？ ' . $this->getRegisterAction()->toHtml());
    }

    protected function hasFullWidthFormActions(): bool
    {
        return true;
    }
}