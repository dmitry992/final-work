<?php

namespace App\Http\Requests\Book;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
{
    public function authorize(): bool {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'   => 'sometimes|required|string|max:100',
            'desc'   => 'sometimes|required|string',
            'genre' => 'sometimes|required',
            'rating' => 'sometimes|integer|min:0|max:5',
            'adult' => 'boolean',

        ];
    }

    public function messages(): array
    {
        return [
            'name.required'  => 'Напишите название',
            'name.max'  => 'Слишком длинное название',
            'desc.required'       => 'Напишите описание',
            'genre.required' => 'Выберите жанр',
        ];
    }
}
