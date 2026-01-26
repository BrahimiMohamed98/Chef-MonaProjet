<?php

namespace App\Filament\Resources\CoursResource\Pages;

use App\Filament\Resources\CoursResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Pages\Actions\CreateAction;

class ListCours extends ListRecords
{
    protected static string $resource = CoursResource::class;
    protected static ?string $title = 'قائمة الدورات';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('إضافة دورة جديدة'),
        ];
    }
} 