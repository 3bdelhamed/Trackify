<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ApplicationPriority;
use App\Enums\ApplicationStatus;
use App\Enums\JobType;
use App\Enums\WorkMode;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'company_id',
        'job_title',
        'location',
        'salary_range',
        'source_link',
        'description',
        'application_date',
        'deadline',
        'status',
        'job_type',
        'work_mode',
        'priority',
    ];

    protected $casts = [
        'application_date' => 'date',
        'deadline' => 'date',
        'status' => ApplicationStatus::class,
        'job_type' => JobType::class,
        'work_mode' => WorkMode::class,
        'priority' => ApplicationPriority::class,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function interviews(): HasMany
    {
        return $this->hasMany(Interview::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class);
    }
}
