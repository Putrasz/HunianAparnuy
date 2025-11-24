<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use Illuminate\Support\Facades\Auth;

class CustomDashboard extends BaseDashboard
{
    public static function shouldRegisterNavigation(): bool
    {
        $user = Auth::user();

        // Tampilkan hanya untuk admin dan super_admin
        return $user && $user->hasAnyRole(['admin', 'super_admin']);
    }
}
