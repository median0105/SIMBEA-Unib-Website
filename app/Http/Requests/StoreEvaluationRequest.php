<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEvaluationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'evaluation_period_id' => ['required', 'exists:evaluation_periods,id'],
            'student_id' => ['required', 'exists:students,id'],
            'ip_semester_1' => ['required', 'numeric', 'min:0', 'max:4'],
            'ip_semester_2' => ['required', 'numeric', 'min:0', 'max:4'],
            'ipk_two_years' => ['required', 'numeric', 'min:0', 'max:4'],
            'krs_continuity' => ['nullable', 'boolean'],
            'community_report' => ['nullable', 'boolean'],
            'community_report_notes' => ['nullable', 'string'],
            'review_notes' => ['nullable', 'string'],
        ];
    }
}
