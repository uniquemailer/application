<?php

namespace App\Filament\Resources\ContactGroupResource\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ContactGroupForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
            ]);
    }
}
