<?php

namespace App\Filament\Desk;

use App\Filament\Desk\WaterGlassResource\Pages;
use App\Models\WaterGlass;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class WaterGlassResource extends Resource
{
    protected static ?string $model = WaterGlass::class;

    protected static ?string $navigationIcon = 'heroicon-o-beaker';

    protected static ?string $navigationLabel = 'Water';

    protected static ?string $modelLabel = 'Water Reminder';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\DatePicker::make('for_date')->label('Date'),
                Forms\Components\TextInput::make('glasses')->label('Glasses')->numeric(),
                Forms\Components\TextInput::make('last_hour')->label('Last hour')->numeric(),
                Forms\Components\TextInput::make('target')->label('Target')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('for_date')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('glasses')->label('Glasses')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('last_hour')->label('Last hour')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('target')->label('Target')->searchable()->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
