<?php

namespace App\Filament\Resources\UserResource\Schemas;

use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Flex::make([
                    Section::make([
                        TextInput::make('name')
                            ->label('Full Name')
                            ->required()
                            ->maxLength(250),

                        TextInput::make('email')
                            ->label('Email')
                            ->required()
                            ->maxLength(250)
                            ->unique(User::class, 'email', ignoreRecord: true),

                        Select::make('roles')
                            ->relationship('roles', 'name')
                            ->required(),

                        TextInput::make('password')
                            ->password()
                            ->revealable(),

                        TextInput::make('password_confirmation')
                            ->password()
                            ->autocomplete('password'),
                    ])])])->columns(1);
    }
}
