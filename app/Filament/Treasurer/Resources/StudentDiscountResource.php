<?php

namespace App\Filament\Treasurer\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use App\Models\StudentDiscount;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Treasurer\Resources\StudentDiscountResource\Pages;
use App\Filament\Treasurer\Resources\StudentDiscountResource\RelationManagers;

class StudentDiscountResource extends Resource
{
    protected static ?string $pluralModelLabel = 'Diskon Siswa';
    protected static ?string $model = StudentDiscount::class;

    protected static ?string $navigationGroup = 'Keuangan Sekolah';
    protected static ?string $navigationIcon = 'heroicon-s-receipt-percent';
    protected static ?string $navigationLabel = 'Diskon Siswa';
    protected static ?string $modelLabel = 'Diskon Siswa';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->label('Discount Name')
                    ->required()
                    ->maxLength(255),

                TextInput::make('percentage')
                    ->label('Jumlah Diskon (%)')
                    ->numeric()
                    ->suffix('%')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Jenis Diskon')->formatStateUsing(fn ($state) => Str::title($state)),
                TextColumn::make('percentage')->label('Diskon (%)')->suffix('%'),
                TextColumn::make('created_at')->dateTime()->label('Created'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStudentDiscounts::route('/'),
            // 'create' => Pages\CreateStudentDiscount::route('/create'),
            // 'edit' => Pages\EditStudentDiscount::route('/{record}/edit'),
        ];
    }
}
