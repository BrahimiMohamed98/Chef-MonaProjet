<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CoursResource\Pages;
use App\Models\Cours;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CoursResource extends Resource
{
    protected static ?string $model = Cours::class;
    protected static ?string $navigationIcon = 'heroicon-o-book-open';
    protected static ?string $navigationLabel = 'الدورات';
    protected static ?string $modelLabel = 'دورة';
    protected static ?string $pluralModelLabel = 'الدورات';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('titre')->label('العنوان')->required(),
            Forms\Components\Textarea::make('description')->label('الوصف')->required(),
            Forms\Components\TextInput::make('type_cours')->label('نوع الدورة')->required(),
            Forms\Components\TextInput::make('niveau')->label('المستوى')->required(),
            Forms\Components\TextInput::make('nombre_seances')->label('عدد الحصص')->numeric()->required(),
            Forms\Components\TextInput::make('prix_dinar')->label('السعر (دج)')->numeric()->required(),
            Forms\Components\DatePicker::make('start_date')->label('تاريخ الانطلاق')->required(),
            Forms\Components\FileUpload::make('image')
                ->label('صورة الدورة')
                ->image()
                ->directory('courses')
                ->imagePreviewHeight('150')
                ->maxSize(20480)
                ->columnSpanFull(),
            Forms\Components\Toggle::make('featured')
                ->label('دورة مميزة (تظهر في الصفحة الرئيسية)')
                ->helperText('يمكنك اختيار 6 دورات كحد أقصى لتظهر في الصفحة الرئيسية.')
                ->afterStateUpdated(function ($state, callable $set) {
                    if ($state) {
                        $count = \App\Models\Cours::where('featured', 1)->count();
                        if ($count >= 6) {
                            $set('featured', false);
                            \Filament\Notifications\Notification::make()
                                ->title('لا يمكنك اختيار أكثر من 6 دورات مميزة!')
                                ->danger()
                                ->send();
                        }
                    }
                }),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('titre')->label('العنوان')->searchable(),
            Tables\Columns\TextColumn::make('type_cours')->label('النوع')->searchable(),
            Tables\Columns\TextColumn::make('niveau')->label('المستوى')->searchable(),
            Tables\Columns\TextColumn::make('nombre_seances')->label('عدد الحصص')->sortable(),
            Tables\Columns\TextColumn::make('prix_dinar')
                ->label('السعر (دج)')
                ->formatStateUsing(fn($state) => '<span style="direction:ltr; display:inline-block; text-align:left; min-width:60px;">' . number_format((int) ltrim($state, '0'), 0, '', ' ') . '</span>')
                ->html()
                ->sortable(),
            Tables\Columns\TextColumn::make('start_date')
                ->label('تاريخ الانطلاق')
                ->formatStateUsing(function ($state) {
                    if (!$state) return '-';
                    $months = [
                        1 => 'جانفي', 2 => 'فيفري', 3 => 'مارس', 4 => 'أفريل', 5 => 'ماي', 6 => 'جوان',
                        7 => 'جويلية', 8 => 'أوت', 9 => 'سبتمبر', 10 => 'أكتوبر', 11 => 'نوفمبر', 12 => 'ديسمبر'
                    ];
                    $date = \Carbon\Carbon::parse($state);
                    $day = $date->format('d');
                    $month = $months[(int)$date->format('m')];
                    $year = $date->format('Y');
                    $formatted = $day . ' ' . $month . ' ' . $year;
                    return '<span style="direction:rtl; display:inline-block; text-align:right; min-width:110px;">' . $formatted . '</span>';
                })
                ->html()
                ->sortable(),
            Tables\Columns\IconColumn::make('featured')
                ->label('مميزة؟')
                ->boolean()
                ->trueIcon('heroicon-o-star')
                ->falseIcon('heroicon-o-star')
                ->trueColor('warning')
                ->falseColor('gray')
                ->tooltip(fn($state) => $state ? 'مميزة (تظهر في الرئيسية)' : 'غير مميزة'),
        ])->actions([
            Tables\Actions\EditAction::make()->label('تعديل'),
            Tables\Actions\DeleteAction::make()->label('حذف'),
        ])->bulkActions([
            Tables\Actions\DeleteBulkAction::make()->label('حذف المحدد'),
            Tables\Actions\BulkAction::make('setFeatured')
                ->label('تعيين كمميز (الصفحة الرئيسية)')
                ->action(function ($records) {
                    $currentCount = \App\Models\Cours::where('featured', 1)->count();
                    $toSet = min(6 - $currentCount, $records->count());
                    $setCount = 0;
                    foreach ($records as $record) {
                        if ($setCount >= $toSet) break;
                        if (!$record->featured) {
                            $record->featured = 1;
                            $record->save();
                            $setCount++;
                        }
                    }
                    if ($records->count() > $toSet) {
                        \Filament\Notifications\Notification::make()
                            ->title('تم تعيين 6 دورات فقط كمميزة. لا يمكن تجاوز الحد.')
                            ->warning()
                            ->send();
                    }
                }),
            Tables\Actions\BulkAction::make('unsetFeatured')
                ->label('إلغاء التمييز (الصفحة الرئيسية)')
                ->action(function ($records) {
                    foreach ($records as $record) {
                        $record->featured = 0;
                        $record->save();
                    }
                }),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCours::route('/'),
            'create' => Pages\CreateCours::route('/create'),
            'edit' => Pages\EditCours::route('/{record}/edit'),
        ];
    }
} 