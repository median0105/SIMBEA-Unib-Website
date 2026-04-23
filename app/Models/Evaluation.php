<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'evaluation_period_id',
    'student_id',
    'ip_semester_1',
    'ip_semester_2',
    'ipk_two_years',
    'krs_continuity',
    'community_report',
    'community_report_notes',
    'review_notes',
    'evaluated_by',
    'evaluated_at',
])]
class Evaluation extends Model
{
    protected function casts(): array
    {
        return [
            'krs_continuity' => 'boolean',
            'community_report' => 'boolean',
            'evaluated_at' => 'datetime',
        ];
    }

    public function period(): BelongsTo
    {
        return $this->belongsTo(EvaluationPeriod::class, 'evaluation_period_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function evaluator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'evaluated_by');
    }

    public function result(): HasOne
    {
        return $this->hasOne(EvaluationResult::class);
    }
}
