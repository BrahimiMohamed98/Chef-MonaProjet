<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EnseignantResource\Pages;
use App\Models\Enseignant;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class EnseignantResource extends Resource
{
    protected static ?string $model = Enseignant::class;
    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationLabel = 'الأساتذة';
    protected static ?string $modelLabel = 'أستاذ';
    protected static ?string $pluralModelLabel = 'الأساتذة';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('nom')->label('الاسم')->required(),
            Forms\Components\TextInput::make('specialite')->label('التخصص')->required(),
            Forms\Components\TextInput::make('photo')->label('رابط الصورة'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('nom')->label('الاسم')->searchable(),
            Tables\Columns\TextColumn::make('specialite')->label('التخصص')->searchable(),
            Tables\Columns\TextColumn::make('photo')->label('الصورة')->limit(20),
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
            'index' => Pages\ListEnseignants::route('/'),
            'create' => Pages\CreateEnseignant::route('/create'),
            'edit' => Pages\EditEnseignant::route('/{record}/edit'),
        ];
    }
} 