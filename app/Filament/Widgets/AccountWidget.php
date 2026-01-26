<?php

namespace App\Filament\Widgets;

use Filament\Widgets\AccountWidget as BaseAccountWidget;
use Filament\Forms;

class AccountWidget extends BaseAccountWidget
{
    protected function getForms(): array
    {
        return [
            'updateProfileInformation' => $this->makeForm()
                ->schema([
                    Forms\Components\TextInput::make('nom')
                        ->label('الاسم الكامل')
                        ->required(),
                    Forms\Components\TextInput::make('email')
                        ->label('البريد الإلكتروني')
                        ->email()
                        ->required()
                        ->disabled(),
                ])
                ->statePath('data'),
            'updatePassword' => $this->makeForm()
                ->schema([
                    Forms\Components\TextInput::make('current_password')
                        ->label('كلمة المرور الحالية')
                        ->password()
                        ->required(),
                    Forms\Components\TextInput::make('password')
                        ->label('كلمة المرور الجديدة')
                        ->password()
                        ->required()
                        ->confirmed(),
                    Forms\Components\TextInput::make('password_confirmation')
                        ->label('تأكيد كلمة المرور الجديدة')
                        ->password()
                        ->required(),
                ])
                ->statePath('passwordData'),
        ];
    }

    protected function handleUpdateProfileInformation(array $data): void
    {
        $this->getUser()->update([
            'nom' => $data['nom'],
        ]);
    }

    protected function handleUpdatePassword(array $data): void
    {
        $this->getUser()->update([
            'mot_de_passe' => bcrypt($data['password']),
        ]);
    }
} 