<?php

declare(strict_types=1);

namespace App\Filament\Resources\JobApplications\Schemas;

use App\Enums\ApplicationPriority;
use App\Enums\ApplicationStatus;
use App\Enums\JobType;
use App\Enums\WorkMode;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class JobApplicationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('company_id')
                    ->relationship('company', 'name', fn (Builder $query) => $query->where('user_id', auth()->id()))
                    ->createOptionForm([
                        TextInput::make('name')->required(),
                        Hidden::make('user_id')->default(fn () => auth()->id()),
                    ]),
                TextInput::make('job_title')
                    ->required()
                    ->maxLength(255),
                Select::make('status')
                    ->options(ApplicationStatus::class)
                    ->required(),
                Select::make('job_type')
                    ->options(JobType::class),
                Select::make('work_mode')
                    ->options(WorkMode::class),
                Select::make('priority')
                    ->options(ApplicationPriority::class),
                DatePicker::make('application_date'),
                DatePicker::make('deadline'),
                TextInput::make('location')
                    ->maxLength(255),
                TextInput::make('source_link')
                    ->url()
                    ->maxLength(255),
                TextInput::make('salary_range')
                    ->maxLength(255),
                RichEditor::make('description')->columnSpanFull(),

                Repeater::make('attachments')
                    ->relationship('attachments')
                    ->schema([
                        FileUpload::make('file_path')
                            ->disk('local')
                            ->directory('attachments')
                            ->storeFileNamesIn('original_name')
                            ->acceptedFileTypes([
                                'application/pdf',
                                'application/msword',
                                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                            ])
                            ->maxSize(12288)
                            ->downloadable()
                            ->openable()
                            ->required(),
                        Select::make('file_type')
                            ->options([
                                'cv' => 'CV',
                                'cover_letter' => 'Cover Letter',
                                'other' => 'Other',
                            ])
                            ->required(),
                    ])->columnSpanFull(),
            ]);
    }
}
