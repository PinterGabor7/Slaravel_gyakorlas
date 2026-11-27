<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class StoreTrainingRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'=>'required|string|max:100',
            'trainer'=>'required|string|max:100',
            'starts_at'=>'required|after:now',
            'duration'=>'integer|min:15|max:180',
            'price'=>'integer|min:0',
            'free_spots'=>'sometimes|integer|between:0,50'
        ];
    }

        
    #[Override]
    public function messages()
    {
        return [
            'after:now'=>':attribute csak jövőbeli dátum lehet!'
        ];
    }
}
