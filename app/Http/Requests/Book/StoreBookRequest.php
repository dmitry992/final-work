<?php

namespace App\Http\Requests\Book;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookRequest extends FormRequest
{
    public function authorize(): bool {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'   => 'required|string|max:100',
            'desc'   => 'required|string',
            'genre' => 'required',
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
