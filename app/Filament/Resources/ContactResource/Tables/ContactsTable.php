<?php

namespace App\Filament\Resources\ContactResource\Tables;

use App\Models\Contact;
use App\Models\ContactGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ContactsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->query(Contact::with('contact_group'))
            ->columns([
                TextColumn::make('contact_name')
                    ->searchable(['first_name', 'last_name']),
                TextColumn::make('contact_group.name'),
                TextColumn::make('email')
                    ->searchable(),
            ])
            ->filters([
                SelectFilter::make('contact_group_id')
                    ->placeholder('Filter by Contact Group')
                    ->label('Contact Group')
                    ->options(
                        ContactGroup::query()
                            ->pluck('name', 'id')
                            ->toArray()
                    ),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    // DeleteBulkAction::make(),
                ]),
            ]);
    }
}
