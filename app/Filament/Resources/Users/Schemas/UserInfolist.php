<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\RepeatableEntry\TableColumn;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

/** @package App\Filament\Resources\Users\Schemas */
class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name'),

                Grid::make(2)
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        // Without Section
                        RepeatableEntry::make('relatedUsers')
                            ->hiddenLabel()
                            ->table([
                                TableColumn::make('User'),
                                TableColumn::make('Related Users Count'),
                            ])
                            ->schema([
                                TextEntry::make('name'),
                                TextEntry::make('relatedUsers_count')
                                    ->numeric()
                                    ->state(fn ($record) => rand(1, 10)),
                            ]),

                        // With Section
                        Section::make('Related Users')
                            ->schema([
                                RepeatableEntry::make('relatedUsers')
                                    ->hiddenLabel()
                                    ->table([
                                        TableColumn::make('User'),
                                        TableColumn::make('Related Users Count'),
                                    ])
                                    ->schema([
                                        TextEntry::make('name'),
                                        TextEntry::make('relatedUsers_count')
                                            ->numeric()
                                            ->state(fn ($record) => rand(1, 10)),
                                    ]),
                            ]),
                        ]),
            ]);
    }
}
