<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Filament\Resources\ProductResource\RelationManagers;
use App\Models\Accessory;
use App\Models\MasterOption;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TagsColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make(4)->schema([
                    TextInput::make('code')->required()->autocapitalize('characters')->unique(ignoreRecord: true),
                    TextInput::make('name')
                        ->readOnly(function ($get, $livewire) {
                            if (property_exists($livewire, 'record') && $livewire->record) {
                                return $get('name') === 'Promo Solo Bike';
                            }
                            return false;
                        }),
                    TextInput::make('price')->numeric()->label('Price (RM)')
                        ->minValue(0)->required(),
                    TextInput::make('stock')->numeric()->required(),
                    TextInput::make('code')->label('Code'),
                    Select::make('colour_ids')->options(MasterOption::where('option_name', Product::PRODUCT_COLOURS)->pluck('option_value', 'id')->toArray())
                        ->multiple()
                        ->required()
                        ->label('Colours')
                        ->createOptionForm([
                            TextInput::make('option_name')->default(Product::PRODUCT_COLOURS)->disabled()->required(),
                            TextInput::make('option_value')->rules(function () {
                                return [
                                    'required',
                                    function (string $attribute, $value, $fail) {
                                        $name = Product::PRODUCT_COLOURS;
                                        if ($name != '' && $value != '' && !MasterOption::ValidCombination($name, $value)) {
                                            $fail("Colour already exists.");
                                        }
                                    },
                                ];
                            }),
                        ])
                        ->createOptionUsing(function (array $data) {
                            $data['option_name'] = Product::PRODUCT_COLOURS;
                            return MasterOption::create($data)->id;
                        }),
                    Select::make('accessories')
                        ->label('Accessories')
                        ->multiple()
                        ->relationship('accessories', 'name')
                        ->preload(),

                    Toggle::make('is_active')->label('Active')->inline(false)->default(true),

                ]),
                Textarea::make('description')->columnSpanFull(),
                Repeater::make('images')
                    ->relationship('images')
                    ->schema([
                        FileUpload::make('image_path')
                            ->label('Product Image')
                            ->image()
                            ->directory('product-images')
                            ->maxSize(4096)
                            ->helperText('Image size must be less than 4MB')
                            ->preserveFilenames(),
                    ])
                    ->reorderable()
                    ->columns(1)
                    ->label('Product Images')
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')->searchable()->sortable(),
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('price')->label('Price (RM)')->numeric(decimalPlaces: 2)->alignRight()->sortable(),
                TextColumn::make('stock')->sortable(),
                TextColumn::make('code')->searchable()->sortable(),
                TextColumn::make('colour_ids')
                    ->badge()
                    ->label('Colours')
                    ->listWithLineBreaks()
                    ->formatStateUsing(function ($state) {
                        $colour = MasterOption::find($state);

                        return ucwords($colour?->option_value);
                    }),
                TextColumn::make('accessories.name')
                    ->badge()
                    ->label('Accessories')
                    ->listWithLineBreaks(),
                ToggleColumn::make('is_active')
                    ->label('Active'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()->hidden(function (Product $record) {
                    return $record->name === 'Promo Solo Bike';
                }),
            ])
            ->bulkActions([]);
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
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
