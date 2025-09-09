<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AcademicYearRegistrationResource\Pages;
use App\Filament\Resources\AcademicYearRegistrationResource\RelationManagers;
use App\Models\AcademicYearRegistration;
use DateTime;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Get;
use Filament\Tables\Columns\TextColumn;

class AcademicYearRegistrationResource extends Resource
{
    protected static ?string $model = AcademicYearRegistration::class;


    protected static ?string $navigationGroup = 'Pendaftaran Siswa';
    protected static ?string $navigationIcon = 'heroicon-s-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                TextInput::make('academic_year')->required()->label('Tahun Ajaran')->integer(),
                
                Toggle::make('isWave')->required()->label('Pendaftaran Bergelombang')->default(true)->live(),
                TextInput::make('wave')->label('Gelombang No.')->integer()->maxValue(10)->default(1)->prefix('Gelombang')->visible(fn (Get $get) => $get('isWave')),
                
                DatePicker::make('registration_from')->native(false)->label('Tanggal Buka Registrasi')->default(now()),
                DatePicker::make('registration_until')->native(false)->label('Tanggal Tutup Registrasi')->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('academic_year')->searchable()->sortable()->label('Tahun Ajaran')->prefix('Tahun Ajaran '),
                TextColumn::make('wave')->label('Gelombang')->prefix('Gelombang '),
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
            'index' => Pages\ListAcademicYearRegistrations::route('/'),
            'create' => Pages\CreateAcademicYearRegistration::route('/create'),
            // 'edit' => Pages\EditAcademicYearRegistration::route('/{record}/edit'),
        ];
    }
}
