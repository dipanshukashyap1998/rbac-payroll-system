<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLeaveRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'leave_type_id' => ['required', 'exists:leave_types,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'session_start' => ['nullable', 'in:full_day,first_half,second_half'],
            'session_end' => ['nullable', 'in:full_day,first_half,second_half'],
            'reason' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
