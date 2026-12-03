<?php

namespace App\Filament\Resources;

use App\Models\Bill;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Services\QBillService;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Log;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\BillResource\Pages;

class BillResource extends Resource
{
    protected static ?string $model = Bill::class;

    protected static ?string $navigationIcon = 'heroicon-o-receipt-refund';
    protected static ?string $navigationLabel = 'Bills';
    protected static ?string $pluralModelLabel = 'Bills';
    protected static ?string $modelLabel = 'Bill';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                \Filament\Forms\Components\TextInput::make('name')
                    ->label('Name')
                    ->required(),

                \Filament\Forms\Components\Textarea::make('description')
                    ->label('Description'),

                \Filament\Forms\Components\TextInput::make('amount')
                    ->label('Amount')
                    ->numeric()
                    ->required(),

                \Filament\Forms\Components\Select::make('frequency')
                    ->label('Frequency')
                    ->options([
                        'MONTH' => 'Month',
                        'YEAR' => 'Year',
                    ])
                    ->required(),

                \Filament\Forms\Components\TextInput::make('interval')
                    ->label('Interval')
                    ->numeric()
                    ->default(1),

                \Filament\Forms\Components\TextInput::make('day_count_to_start')
                    ->label('Day Count to Start')
                    ->numeric()
                    ->default(7)
                    ->required(),

                \Filament\Forms\Components\TagsInput::make('day_count_to_notify_before_due_date')
                    ->label('Days Before Due Date to Notify')
                    ->placeholder('e.g. 1, 3, 7')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->sortable(),
                Tables\Columns\TextColumn::make('code')->searchable(),
                Tables\Columns\TextColumn::make('name')->searchable(),
                Tables\Columns\TextColumn::make('amount')->money('myr', true),
                Tables\Columns\TextColumn::make('frequency'),
                Tables\Columns\TextColumn::make('interval'),
                Tables\Columns\IconColumn::make('is_grandfathered')
                    ->boolean(),
                Tables\Columns\TextColumn::make('day_count_to_notify_before_due_date')
                    ->formatStateUsing(fn ($state) => is_array($state) ? implode(', ', $state) : $state),
                Tables\Columns\IconColumn::make('status')
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBills::route('/'),
            'create' => Pages\CreateBill::route('/create'),
            'edit' => Pages\EditBill::route('/{record}/edit'),
        ];
    }
}
