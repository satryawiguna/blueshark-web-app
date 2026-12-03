<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CustomerResource\Pages;
use App\Models\User;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CustomerResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Customers';

    protected static ?string $label = 'Customer';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Personal Information')->schema([
                    TextInput::make('name')->required(),
                    TextInput::make('phone_no')
                        ->tel()
                        ->label('Phone Number')
                        ->placeholder('+601234567890')
                        ->startsWith(['+'])
                        ->rules(['regex:/^\+?[0-9]+$/'])
                        ->rule('unique:users,phone_no')
                        ->required(),
                    TextInput::make('email')
                        ->email()
                        ->label('Email Address (Optional)'),

                ])->columns(3),
                Section::make('Documents')->schema([
                    TextInput::make('extension.nric')->label('NRIC')->columnSpan(2)->required(),
                    TextInput::make('extension.driving_license')
                        ->label('Driving License')
                        ->columnSpan(2),
                    FileUpload::make('extension.front_nric_image')
                        ->label('Front NRIC Image')
                        ->image()
                        ->disk('local')
                        ->directory('kyc/front-nric-images')
                        ->helperText('Image size must be less than 5MB')
                        ->maxSize(5120)
                        ->required(),
                    FileUpload::make('extension.back_nric_image')
                        ->label('Back NRIC Image')
                        ->image()
                        ->disk('local')
                        ->directory('kyc/back-nric-images')
                        ->helperText('Image size must be less than 5MB')
                        ->maxSize(5120)
                        ->required(),
                    FileUpload::make('extension.driving_license_image')
                        ->label('Driving License Image')
                        ->image()
                        ->disk('local')
                        ->directory('kyc/driving-license-images')
                        ->helperText('Image size must be less than 5MB')
                        ->maxSize(5120),
                    FileUpload::make('extension.marii_cas_qr_file')
                        ->label('Mari-Cass QR File')
                        ->disk('local')
                        ->directory('kyc/marii-cas-qr')
                        ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png'])
                        ->helperText('PDF or image, less than 5MB')
                        ->maxSize(5120),

                ])->columns(4),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name'),
                Tables\Columns\TextColumn::make('phone_no'),
                Tables\Columns\TextColumn::make('email'),
                // Tables\Columns\TextColumn::make('extension.nric'),
                // Tables\Columns\TextColumn::make('extension.driving_license'),
                // Tables\Columns\TextColumn::make('extension.marii_cas_qr'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListCustomers::route('/'),
            'create' => Pages\CreateCustomer::route('/create'),
            'edit' => Pages\EditCustomer::route('/{record}/edit'),
        ];
    }
}
