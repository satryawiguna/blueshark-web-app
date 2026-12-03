<?php

namespace App\Filament\Customer\Pages;

use Filament\Pages\Page;

class Dashboard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-home';

    protected static string $view = 'filament.customer.pages.dashboard';

    protected static string $routePath = '/';

    protected static ?int $navigationSort = -2;

    public static function getNavigationLabel(): string
    {
        return static::$navigationLabel ??
            static::$title ??
            __('filament-panels::pages/dashboard.title');
    }

    public static function getRoutePath(): string
    {
        return static::$routePath;
    }

    // /**
    //  * @return array<class-string<Widget> | WidgetConfiguration>
    //  */
    // public function getWidgets(): array
    // {
    //     return Filament::getWidgets();
    // }

    /**
     * @return array<class-string<Widget> | WidgetConfiguration>
     */
    public function getVisibleWidgets(): array
    {
        return $this->filterVisibleWidgets($this->getWidgets());
    }

    // /**
    //  * @return int | string | array<string, int | string | null>
    //  */
    // public function getColumns(): int | string | array
    // {
    //     return 2;
    // }

    // public function getColumnSpan(): int
    // {
    //     return 2; // atau sesuaikan dengan kebutuhan layout kamu
    // }
}
