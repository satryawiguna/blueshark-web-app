<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MasterOptionResource\Pages;
use App\Filament\Resources\MasterOptionResource\RelationManagers;
use App\Models\MasterOption;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextInputColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class MasterOptionResource extends Resource
{
    protected static ?string $model = MasterOption::class;

    protected static ?string $navigationIcon = 'heroicon-o-adjustments-vertical';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('option_name')
                    ->autocomplete('option_name')
                    ->rules(function (Get $get) {
                        return [
                            'required',
                            function (string $attribute, $name, $fail) use ($get) {
                                $value = $get('option_value');
                                if ($name != '' && $value != '' && !MasterOption::ValidCombination($name, $value)) {
                                    $fail("The combination of Name and Value must be unique.");
                                }
                            },
                        ];
                    }),
                TextInput::make('option_value')
                    ->rules(function (Get $get) {
                        return [
                            'required',
                            function (string $attribute, $value, $fail) use ($get) {
                                $name = $get('option_name');
                                if ($name != '' && $value != '' && !MasterOption::ValidCombination($name, $value)) {
                                    $fail("The combination of Name and Value must be unique.");
                                }
                            },
                        ];
                    }),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultPaginationPageOption(25)
            ->defaultGroup('option_name')
            ->columns([
                TextInputColumn::make('option_name')->searchable()
                    ->rules(function ($record) {
                        return [
                            'required',
                            function (string $attribute, $name, $fail) use ($record) {
                                $value = $record->option_value;
                                if ($name != '' && $value != '' && !MasterOption::ValidCombination($name, $value)) {
                                    $fail("The combination of Name and Value must be unique.");
                                }
                            },
                        ];
                    }),
                TextInputColumn::make('option_value')->searchable()
                    ->rules(function ($record) {
                        return [
                            'required',
                            function (string $attribute, $value, $fail) use ($record) {
                                $name = $record->option_name;
                                if ($name != '' && $value != '' && !MasterOption::ValidCombination($name, $value)) {
                                    $fail("The combination of Name and Value must be unique.");
                                }
                            },
                        ];
                    }),
            ])
            ->filters([
                SelectFilter::make('option_name')->options(MasterOption::all()->pluck('option_name', 'option_name')->unique())->multiple(),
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

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMasterOptions::route('/'),
            'create' => Pages\CreateMasterOption::route('/create'),
            'edit' => Pages\EditMasterOption::route('/{record}/edit'),
        ];
    }
}
