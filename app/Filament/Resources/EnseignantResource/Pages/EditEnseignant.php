<?php

namespace App\Filament\Resources\EnseignantResource\Pages;

use App\Filament\Resources\EnseignantResource;
use Filament\Resources\Pages\EditRecord;

class EditEnseignant extends EditRecord
{
    protected static string $resource = EnseignantResource::class;
    protected static ?string $title = 'تعديل أستاذ';
} 