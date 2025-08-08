<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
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
            'description' => 'required|string',
            'price' => 'required|numeric|min:0|regex:/^\d+(\.\d{1,2})?$/',
            'category_id' => 'required|exists:categories,id',
            'is_active' => 'sometimes|boolean',
            'tag_ids' => 'sometimes|array',
            'tag_ids.*' => 'exists:tags,id',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Il nome del prodotto è obbligatorio.',
            'name.max' => 'Il nome del prodotto non può superare i 255 caratteri.',
            'description.required' => 'La descrizione del prodotto è obbligatoria.',
            'price.required' => 'Il prezzo del prodotto è obbligatorio.',
            'price.numeric' => 'Il prezzo deve essere un numero.',
            'price.min' => 'Il prezzo non può essere negativo.',
            'price.regex' => 'Il prezzo può avere al massimo 2 decimali.',
            'category_id.required' => 'La categoria del prodotto è obbligatoria.',
            'category_id.exists' => 'La categoria selezionata non esiste.',
            'tag_ids.array' => 'I tag devono essere un array.',
            'tag_ids.*.exists' => 'Uno o più tag selezionati non esistono.',
        ];
    }
}
