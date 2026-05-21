<?php

declare(strict_types=1);

namespace App\Filament\Resources\JobApplications\Tables;

use App\Enums\ApplicationPriority;
use App\Enums\ApplicationStatus;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class JobApplicationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('company.name')->searchable()->sortable(),
                TextColumn::make('job_title')->searchable()->sortable(),
                TextColumn::make('status')->searchable()->sortable()->badge(),
                TextColumn::make('priority')->searchable()->sortable()->badge(),
                TextColumn::make('application_date')->date()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(ApplicationStatus::class),
                SelectFilter::make('priority')
                    ->options(ApplicationPriority::class),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
