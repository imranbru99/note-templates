<?php

namespace App\Filament\Desk;

use App\Filament\Desk\NoteStencilResource\Pages;
use App\Models\NoteStencil;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class NoteStencilResource extends Resource
{
    protected static ?string $model = NoteStencil::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-duplicate';

    protected static ?string $navigationLabel = 'Stencils';

    protected static ?string $modelLabel = 'Note Templates';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('stencil')->label('Stencil')->required()->maxLength(180),
                Forms\Components\Textarea::make('prompts')->label('Prompts')->rows(4)->columnSpanFull(),
                Forms\Components\Toggle::make('default_on')->label('Default'),
                Forms\Components\TextInput::make('used_for')->label('Used for')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('stencil')->label('Stencil')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('prompts')->label('Prompts')->limit(40)->toggleable(),
                Tables\Columns\IconColumn::make('default_on')->label('Default')->boolean(),
                Tables\Columns\TextColumn::make('used_for')->label('Used for')->searchable()->sortable(),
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
