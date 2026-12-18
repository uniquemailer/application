<?php

namespace App\Filament\Resources\ContactResource\Schemas;

use App\Models\ContactGroup;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ContactForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make([
                    Select::make('contact_group_id')
                        ->options(
                            ContactGroup::query()
                                ->pluck('name', 'id')
                                ->toArray()
                        )
                        ->label('Contact Group')
                        ->required(),
                    TextInput::make('email')
                        ->email()
                        ->required(),
                ])->columns(2),

                Section::make([
                    TextInput::make('first_name'),
                    TextInput::make('last_name'),
                ])->columns(2),
            ]);
    }
}
