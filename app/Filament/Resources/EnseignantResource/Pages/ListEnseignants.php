<?php

namespace App\Filament\Resources\EnseignantResource\Pages;

use App\Filament\Resources\EnseignantResource;
use Filament\Resources\Pages\ListRecords;

class ListEnseignants extends ListRecords
{
    protected static string $resource = EnseignantResource::class;
    protected static ?string $title = 'قائمة الأساتذة';
} 