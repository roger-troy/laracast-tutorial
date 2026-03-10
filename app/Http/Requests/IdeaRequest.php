<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IdeaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {

        return true; //anyone is auth
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {


    return [
            'description'=>['required', 'min:10'] //Laravel Validation Rules
        ];
    }

    public function messages(){
        return [
            'description.required' => 'Description is required for :attribute'
        ];
    }

}
