<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Support\ShopText;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('first_name')
                    ->label(ShopText::get('First name'))
                    ->required()
                    ->maxLength(255),
                TextInput::make('last_name')
                    ->label(ShopText::get('Last name'))
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->label(ShopText::get('Email'))
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                TextInput::make('phone')
                    ->label(ShopText::get('Phone'))
                    ->tel()
                    ->required()
                    ->maxLength(40),
                TextInput::make('delivery_address')
                    ->label(ShopText::get('Delivery address'))
                    ->required()
                    ->maxLength(255),
                TextInput::make('password')
                    ->label(ShopText::get('Password'))
                    ->password()
                    ->revealable()
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->maxLength(255),
            ]);
    }
}
