<?php

namespace App\Filament\Desk;

use App\Filament\Desk\HomeBudgetResource\Pages;
use App\Models\HomeBudget;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HomeBudgetResource extends Resource
{
    protected static ?string $model = HomeBudget::class;

    protected static ?string $navigationIcon = 'heroicon-o-home';

    protected static ?string $navigationLabel = 'Home budget';

    protected static ?string $modelLabel = 'Personal Budget';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('month')->label('Month')->required()->maxLength(180),
                Forms\Components\TextInput::make('rent')->label('Rent')->numeric(),
                Forms\Components\TextInput::make('food')->label('Food')->numeric(),
                Forms\Components\TextInput::make('left_over')->label('Left')->numeric(),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('month')->label('Month')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('rent')->label('Rent')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('food')->label('Food')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('left_over')->label('Left')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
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
