<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SafeRequestResource\Pages;
use App\Models\SafeRequest;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SafeRequestResource extends Resource
{
    protected static ?string $model = SafeRequest::class;
    protected static ?string $navigationIcon = 'heroicon-o-shield-check';
    protected static ?string $navigationLabel = 'Звернення';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')->label('Ім\'я')->required(),
                Forms\Components\TextInput::make('type')->label('Тип проблеми')->required(),
                Forms\Components\TextInput::make('contact')->label('Контакт'),
                Forms\Components\Textarea::make('description')->label('Опис')->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('created_at')->label('Дата')->dateTime()->sortable(),
                Tables\Columns\TextColumn::make('name')->label('Ім\'я')->searchable(),
                Tables\Columns\TextColumn::make('type')->label('Проблема')->badge()->color('danger'),
                Tables\Columns\TextColumn::make('contact')->label('Контакт'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSafeRequests::route('/'),
            'create' => Pages\CreateSafeRequest::route('/create'),
            'edit' => Pages\EditSafeRequest::route('/{record}/edit'),
        ];
    }
}