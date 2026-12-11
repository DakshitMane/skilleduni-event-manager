<?php

namespace App\Http\Requests;

use App\Models\Event;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates the payload used when creating a new event.
 */
class StoreEventRequest extends FormRequest
{
    /**
     * Determine if the user is authorised to make this request.
     *
     * Admin access is enforced by the "admin" route middleware; reaching this
     * point already implies an authenticated administrator.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'type' => ['required', Rule::in(array_keys(Event::TYPES))],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * Custom, user friendly validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'end_date.after_or_equal' => 'The end date must be on or after the start date.',
            'type.in' => 'The selected type is invalid.',
        ];
    }

    /**
     * Prepare the data for validation (normalise the boolean checkbox).
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('is_active')) {
            $this->merge([
                'is_active' => $this->boolean('is_active'),
            ]);
        }
    }
}
