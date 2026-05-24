<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Support\Icons\Heroicon;

class Dashboard extends BaseDashboard
{
    // Define your desired Heroicon here cleanly
    protected static  string|BackedEnum|null $navigationIcon =  Heroicon::ChartBar;
    protected static ?string $navigationLabel = 'Overview';
}