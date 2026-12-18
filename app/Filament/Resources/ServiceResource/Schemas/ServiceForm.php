<?php

namespace App\Filament\Resources\ServiceResource\Schemas;

use App\Models\Template;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Components\Section;
 
use Filament\Schemas\Schema;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Flex::make([
                    Section::make([
                        TextInput::make('name')
                            ->required(),

                        TextInput::make('slug')
                            ->visibleOn('view')
                            ->label('Enpoint URL')
                            ->required(),

                        Select::make('template_id')
                            ->options(
                                Template::query()
                                    ->pluck('name', 'id')
                                    ->toArray()
                            )
                            ->label('Template')
                            ->required(),

                        Select::make('email_type')
                            ->label('Email format')
                            ->options([
                                'HTML' => 'HTML',
                                'TEXT' => 'TEXT',
                            ])
                            ->required(),

                        Select::make('contact_groups')
                            ->multiple()
                            ->searchable()
                            ->label('Contact Group')
                            ->relationship('contactGroups', 'name'),
                    ]),
                ]),
            ])->columns(1);
    }
}
