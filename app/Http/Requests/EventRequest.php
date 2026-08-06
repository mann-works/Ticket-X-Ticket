<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EventRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'address' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif', // Max size 2MB
            'description' => 'nullable|string',
            'terms_conditions' => 'nullable|string',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i',
            'category_id' => 'required|exists:categories,id',
            'tickets' => 'required|array',
            'tickets.*.name' => 'required|string|max:255',
            'tickets.*.description' => 'nullable|string|max:255',
            'tickets.*.price' => 'required|numeric|min:0',
            'tickets.*.quantity' => 'required|integer|min:1',
        ];
    }
    public function messages()

    {

        return [
            'name.required' => 'The event name is required.',
            'city.required' => 'The city is required.',
            'address.required' => 'The address is required.',
            'image.image' => 'The file must be an image.',
            'image.mimes' => 'The image must be a file of type: jpeg, png, jpg, gif.',
            'start_date.required' => 'The start date is required.',
            'end_date.required' => 'The end date is required.',
            'start_time.required' => 'The start time is required.',
            'end_time.required' => 'The end time is required.',
            'category_id.required' => 'The category is required.',
            'tickets.required' => 'At least one ticket is required.',
            'tickets.*.description.required' => 'The ticket description is required.',
            'tickets.*.name.required' => 'The ticket name is required.',
            'tickets.*.price.required' => 'The ticket price is required.',
            'tickets.*.quantity.required' => 'The ticket quantity is required.',

        ];
    }
}
