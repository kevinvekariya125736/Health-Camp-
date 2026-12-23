<?php

namespace App\Http\Requests;

use App\Models\HealthCamp;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class HealthCampRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $campId = $this->route('health_camp')?->id;

        return [
            'category_id' => ['required', 'exists:camp_categories,id'],
            'camp_code' => ['required', 'string', 'max:20',
                Rule::unique('health_camps', 'camp_code')->ignore($campId)],
            'camp_name' => ['required', 'string', 'min:3', 'max:150'],
            'organizer_name' => ['required', 'string', 'max:150'],
            'location' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'camp_date' => $campId ? ['required', 'date']
                : ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'doctor_name' => ['required', 'string', 'max:100'],
            'specialization' => ['nullable', 'string', 'max:100'],
            'max_participants' => ['required', 'integer', 'min:1', 'max:5000'],
            'contact_phone' => ['required', 'digits:10'],
            'contact_email' => ['nullable', 'email', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', Rule::in(HealthCamp::STATUSES)],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Please select a camp category.',
            'camp_code.unique' => 'This camp code is already in use.',
            'camp_date.after_or_equal' => 'The camp date must be a date after or equal to today.',
            'end_time.after' => 'End time must be later than start time.',
            'contact_phone.digits' => 'The contact phone must be 10 digits.',
        ];
    }

    protected function prepareForValidation(): void
    {
        // The edit form sends times as HH:MM:SS from the database; keep only HH:MM.
        foreach (['start_time', 'end_time'] as $field) {
            if ($this->filled($field)) {
                $this->merge([$field => substr($this->input($field), 0, 5)]);
            }
        }
    }
}
