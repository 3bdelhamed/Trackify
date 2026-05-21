<?php

namespace App\Filament\Resources\Companies\Schemas;

use Filament\Schemas\Schema;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;

class CompanyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->required(),
                TextInput::make('industry'),
                TextInput::make('website')->url(),
                TextInput::make('linkedin_url')->url(),
                TextInput::make('location'),
                TextInput::make('hr_contact_name'),
                TextInput::make('hr_email')->email(),
                RichEditor::make('notes')->columnSpanFull(),
            ]);
    }
}
