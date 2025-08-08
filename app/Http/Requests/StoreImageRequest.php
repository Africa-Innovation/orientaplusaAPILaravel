<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreImageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Autoriser pour l'instant, vous pouvez ajouter une logique d'authentification plus tard
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'image' => [
                'required',
                'image',
                'mimes:jpeg,png,jpg,gif,svg,webp,bmp,tiff',
                'max:10240' // 10MB maximum
            ],
            'alt_text' => [
                'nullable',
                'string',
                'max:255'
            ]
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'image.required' => 'Une image est requise.',
            'image.image' => 'Le fichier doit être une image.',
            'image.mimes' => 'L\'image doit être de type: jpeg, png, jpg, gif, svg, webp, bmp ou tiff.',
            'image.max' => 'L\'image ne doit pas dépasser 10MB.',
            'alt_text.string' => 'Le texte alternatif doit être une chaîne de caractères.',
            'alt_text.max' => 'Le texte alternatif ne doit pas dépasser 255 caractères.'
        ];
    }
}
