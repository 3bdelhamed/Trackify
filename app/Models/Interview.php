<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\InterviewType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Interview extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_application_id',
        'type',
        'scheduled_at',
        'meeting_link',
        'notes',
        'outcome_notes',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'type' => InterviewType::class,
    ];

    public function jobApplication(): BelongsTo
    {
        return $this->belongsTo(JobApplication::class);
    }
}
