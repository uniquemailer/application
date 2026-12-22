<?php

namespace App\Filament\Resources\TemplateResource\Schemas;

use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TemplateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Flex::make([
                    Section::make([
                        TextInput::make('name')
                            ->required(),
                        TextInput::make('subject'),

                        TagsInput::make('placeholders')
                            ->separator(',')
                            ->placeholder('Placeholders')
                            ->columnSpanFull(),
                        TagsInput::make('sensitive_placeholders')
                            ->separator(',')
                            ->placeholder('Sensitive Placeholders')
                            ->columnSpanFull(),

                        Textarea::make('html_template')
                            ->autosize()
                            ->columnSpanFull(),
                        Textarea::make('text_template')
                            ->autosize()
                            ->columnSpanFull(),
                    ]), ])->columnSpanFull(),
            ]);
    }
}
