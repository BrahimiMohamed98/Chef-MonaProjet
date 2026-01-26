<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InscriptionResource\Pages;
use App\Models\Inscription;
use App\Models\Cours;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class InscriptionResource extends Resource
{
    protected static ?string $model = Inscription::class;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationLabel = 'التسجيلات';
    protected static ?string $modelLabel = 'تسجيل';
    protected static ?string $pluralModelLabel = 'التسجيلات';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('numero_inscription')->label('رقم التسجيل')->required(),
            Forms\Components\TextInput::make('nom_complet')->label('الاسم الكامل')->required(),
            Forms\Components\DatePicker::make('date_naissance')->label('تاريخ الميلاد')->required(),
            Forms\Components\TextInput::make('adresse')->label('العنوان')->required(),
            Forms\Components\TextInput::make('telephone_parent1')->label('هاتف الولي 1')->required(),
            Forms\Components\TextInput::make('telephone_parent2')->label('هاتف الولي 2'),
            Forms\Components\TextInput::make('niveau')->label('المستوى')->required(),
            Forms\Components\DatePicker::make('date_inscription')->label('تاريخ التسجيل')->required(),
            Forms\Components\Select::make('cours_id')->label('الدورة')->relationship('cours', 'titre')->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('numero_inscription')->label('رقم التسجيل')->searchable(),
            Tables\Columns\TextColumn::make('nom_complet')->label('الاسم الكامل')->searchable(),
            Tables\Columns\TextColumn::make('niveau')->label('المستوى')->searchable(),
            Tables\Columns\TextColumn::make('cours.titre')->label('الدورة'),
            Tables\Columns\TextColumn::make('date_inscription')->label('تاريخ التسجيل')->date(),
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
            'index' => Pages\ListInscriptions::route('/'),
            'create' => Pages\CreateInscription::route('/create'),
            'edit' => Pages\EditInscription::route('/{record}/edit'),
        ];
    }
} 