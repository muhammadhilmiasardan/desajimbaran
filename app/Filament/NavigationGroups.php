<?php

namespace App\Filament;

use Filament\Navigation\NavigationGroup;

enum NavigationGroups: string
{
    case KontenPublik  = 'Konten Publik';
    case Pemerintahan  = 'Pemerintahan';
    case Informasi     = 'Informasi';
    case Pengaturan    = 'Pengaturan';
}
