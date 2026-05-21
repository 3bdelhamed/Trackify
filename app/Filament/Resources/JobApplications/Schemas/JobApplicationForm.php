<?php

namespace App\Filament\Resources\JobApplications\Schemas;

use Filament\Schemas\Schema;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\FileUpload;

class JobApplicationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('company_id')
                    ->relationship('company', 'name')
                    ->required()
                    ->createOptionForm([
                        TextInput::make('name')->required(),
                    ]),
                TextInput::make('position_title')->required(),
                Select::make('status')
                    ->options(\App\Enums\ApplicationStatus::class)
                    ->required(),
                Select::make('job_type')
                    ->options(\App\Enums\JobType::class),
                Select::make('work_mode')
                    ->options(\App\Enums\WorkMode::class),
                Select::make('priority')
                    ->options(\App\Enums\ApplicationPriority::class),
                DatePicker::make('applied_date'),
                TextInput::make('location'),
                TextInput::make('url')->url(),
                TextInput::make('salary_range'),
                TextInput::make('contact_person'),
                TextInput::make('contact_email')->email(),
                RichEditor::make('notes')->columnSpanFull(),
                
                Repeater::make('attachments')
                    ->relationship('attachments')
                    ->schema([
                        FileUpload::make('file_path')
                            ->disk('local')
                            ->directory('attachments')
                            ->storeFileNamesIn('original_name')
                            ->required(),
                        TextInput::make('file_type')->placeholder('e.g. CV, Cover Letter'),
                    ])->columnSpanFull(),
            ]);
    }
}
