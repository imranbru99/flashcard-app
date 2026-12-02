<?php

namespace App\Filament\Desk;

use App\Filament\Desk\FlashCardResource\Pages;
use App\Models\FlashCard;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FlashCardResource extends Resource
{
    protected static ?string $model = FlashCard::class;

    protected static ?string $navigationIcon = 'heroicon-o-square-2-stack';

    protected static ?string $navigationLabel = 'Cards';

    protected static ?string $modelLabel = 'Flashcard App';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('front')->label('Front')->required()->maxLength(180),
                Forms\Components\Textarea::make('back')->label('Back')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('deck')->label('Deck')->required()->maxLength(180),
                Forms\Components\Toggle::make('knew')->label('Knew it'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('front')->label('Front')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('back')->label('Back')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('deck')->label('Deck')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('knew')->label('Knew it')->boolean(),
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
