<?php

namespace App\Filament\Resources\SeanceResource\Pages;

use App\Filament\Resources\SeanceResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSeance extends CreateRecord
{
    protected static string $resource = SeanceResource::class;
    protected static ?string $title = 'إضافة حصة';
} 