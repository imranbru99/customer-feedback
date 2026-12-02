<?php

namespace App\Filament\Desk;

use App\Filament\Desk\FeedbackNoteResource\Pages;
use App\Models\FeedbackNote;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FeedbackNoteResource extends Resource
{
    protected static ?string $model = FeedbackNote::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-bottom-center-text';

    protected static ?string $navigationLabel = 'Feedback';

    protected static ?string $modelLabel = 'Customer Feedback';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('customer')->label('Customer')->required()->maxLength(180),
                Forms\Components\Textarea::make('said')->label('Said')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('score')->label('Score')->numeric(),
                Forms\Components\Toggle::make('replied')->label('Replied'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('customer')->label('Customer')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('said')->label('Said')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('score')->label('Score')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('replied')->label('Replied')->boolean(),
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
