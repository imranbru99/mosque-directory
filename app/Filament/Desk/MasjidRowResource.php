<?php

namespace App\Filament\Desk;

use App\Filament\Desk\MasjidRowResource\Pages;
use App\Models\MasjidRow;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MasjidRowResource extends Resource
{
    protected static ?string $model = MasjidRow::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-library';

    protected static ?string $navigationLabel = 'Directory';

    protected static ?string $modelLabel = 'Mosque Directory';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('masjid_name')->label('Masjid')->required()->maxLength(180),
                Forms\Components\TextInput::make('imam_name')->label('Imam')->required()->maxLength(180),
                Forms\Components\TextInput::make('jumuah_time')->label('Jumuah')->required()->maxLength(180),
                Forms\Components\TextInput::make('phone_no')->label('Phone')->required()->maxLength(180),
                Forms\Components\TextInput::make('city_name')->label('City')->required()->maxLength(180),
                Forms\Components\Toggle::make('active')->label('Active'),
                Forms\Components\DatePicker::make('updated_on')->label('Updated'),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('masjid_name')->label('Masjid')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('imam_name')->label('Imam')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('jumuah_time')->label('Jumuah')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('phone_no')->label('Phone')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('city_name')->label('City')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('active')->label('Active')->boolean(),
                Tables\Columns\TextColumn::make('updated_on')->label('Updated')->date()->sortable(),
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
