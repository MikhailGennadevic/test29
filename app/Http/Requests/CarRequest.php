<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CarRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        $rules = [
            'car_model_id' => 'sometimes|exists:car_models,id',
            'year' => 'sometimes|integer|min:1900|max:' . date('Y'),
            'run' => 'sometimes|integer|between:0,1000000',
            'color' => 'sometimes|string',
        ];

        switch ($this->getMethod())
        {
            case 'POST':
                $rules['car_model_id'] = 'required|exists:car_models,id';
                break;     
        }
        return $rules;
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {

    }
}