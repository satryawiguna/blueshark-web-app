<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Table;
use App\Models\Subscription;
use pxlrbt\FilamentExcel\Actions\Pages\ExportAction;
use pxlrbt\FilamentExcel\Exports\ExcelExport;

class SubscriptionReport extends Page implements Tables\Contracts\HasTable
{
    use Tables\Concerns\InteractsWithTable;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?string $navigationGroup = 'Report';
    protected static ?string $title = 'Subscription Report';
    protected static string $view = 'filament.pages.subscription-report';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Subscription::query()->with(['user', 'bill'])->latest()
            )
            ->columns([
                Tables\Columns\TextColumn::make('code')->label('Subscription Code'),
                Tables\Columns\TextColumn::make('user.name')->label('User Name'),
                Tables\Columns\TextColumn::make('bill_name')->label('Bill Name'),
                Tables\Columns\TextColumn::make('bill_amount')
                    ->label('Bill Amount (RM)')
                    ->alignEnd()
                    ->sortable(),
                Tables\Columns\TextColumn::make('enrollment_status_label')
                    ->label('Enrollment Status')
                    ->badge()
                    ->colors([
                        'warning' => Subscription::ENROLLMENT_STATUS_PENDING,
                        'success' => Subscription::ENROLLMENT_STATUS_ACTIVE,
                    ]),
                Tables\Columns\TextColumn::make('status_label')
                    ->label('Status')
                    ->badge()
                    ->colors([
                        'warning' => Subscription::STATUS_PENDING,
                        'success' => Subscription::STATUS_ACTIVE,
                        'danger'  => Subscription::STATUS_CANCEL,
                        'gray'    => Subscription::STATUS_PAUSE,
                    ]),
                Tables\Columns\TextColumn::make('bill_start_at')
                    ->label('Subscription Start At')
                    ->sortable()
                    ->date('d M Y'),
                Tables\Columns\TextColumn::make('expired_at')
                    ->label('Expired At')
                    ->sortable()
                    ->date('d M Y'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('enrollment_status')
                    ->options(Subscription::ENROLLMENT_STATUSES),
                Tables\Filters\SelectFilter::make('status')
                    ->options(Subscription::STATUSES),
            ])
            ->defaultSort('created_at', 'desc');
    }

    protected function getHeaderActions(): array
    {
        return [
            ExportAction::make()
                ->label('Download Excel')
                ->exports([
                    ExcelExport::make('table')
                        ->fromTable()
                        ->label('Download Excel')
                        ->withFilename('Subscription Report'),
                ])
                ->color('success')
                ->icon('heroicon-s-arrow-down-tray'),
        ];
    }
}
