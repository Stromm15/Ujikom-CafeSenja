<?php

namespace App\Filament\Clusters\Laporan;

use BackedEnum;
use Filament\Clusters\Cluster;
use Filament\Pages\Enums\SubNavigationPosition;
use Filament\Support\Icons\Heroicon;

class LaporanCluster extends Cluster
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPresentationChartLine;

    protected static ?SubNavigationPosition $subNavigationPosition = SubNavigationPosition::Top;
}
