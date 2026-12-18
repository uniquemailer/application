<?php

namespace App\Filament\Resources\ServiceResource\Tables;

use App\Models\ContactGroup;
use App\Models\Service;
use App\Models\Template;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ServicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->query(Service::with(['template', 'contactGroups']))
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('template_name')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('contactGroups.name')
                    ->badge(),
            ])
            ->filters([
                SelectFilter::make('template_id')
                    ->placeholder('Filter by Template')
                    ->label('Template:')
                    ->options(
                        Template::query()
                            ->pluck('name', 'id')
                            ->toArray()
                    ),

                SelectFilter::make('contact_group_id')
                    ->placeholder('Filter by Contact Group')
                    ->label('Contact Group')
                    ->relationship('contactGroups', 'name')
                    ->options(
                        ContactGroup::query()
                            ->pluck('name', 'id')
                            ->toArray()
                    ),
            ])
            ->recordActions([
                EditAction::make(),
                ViewAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
