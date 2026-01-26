<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SeanceResource\Pages;
use App\Models\Seance;
use App\Models\Cours;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SeanceResource extends Resource
{
    protected static ?string $model = Seance::class;
    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationLabel = 'الحصص';
    protected static ?string $modelLabel = 'حصة';
    protected static ?string $pluralModelLabel = 'الحصص';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('cours_id')->label('الدورة')->relationship('cours', 'titre')->required(),
            Forms\Components\DatePicker::make('date')->label('تاريخ الحصة')->required(),
            Forms\Components\TextInput::make('heure')->label('الساعة')->required(),
            Forms\Components\TextInput::make('duree')->label('المدة (دقائق)')->numeric()->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('cours.titre')->label('الدورة'),
            Tables\Columns\TextColumn::make('date')->label('تاريخ الحصة')->date(),
            Tables\Columns\TextColumn::make('heure')->label('الساعة'),
            Tables\Columns\TextColumn::make('duree')->label('المدة (دقائق)'),
            Tables\Columns\TextColumn::make('created_at')->label('تاريخ الإضافة')->dateTime()->sortable(),
        ])->actions([
            Tables\Actions\EditAction::make()->label('تعديل'),
            Tables\Actions\DeleteAction::make()->label('حذف'),
        ])->bulkActions([
            Tables\Actions\DeleteBulkAction::make()->label('حذف المحدد'),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSeances::route('/'),
            'create' => Pages\CreateSeance::route('/create'),
            'edit' => Pages\EditSeance::route('/{record}/edit'),
        ];
    }
} 