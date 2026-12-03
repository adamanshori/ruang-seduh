<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MenuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', Rule::in(['Kopi', 'Non-Kopi', 'Makanan', 'Dessert'])],
            'description' => ['required', 'string'],
            'price' => ['required', 'integer', 'min:0'],
            'serving' => ['required', 'string', Rule::in(['Hot', 'Iced', 'Hot & Iced', '-'])],
            'image' => [
                Rule::requiredIf($this->isMethod('post')),
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'is_best_seller' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama menu wajib diisi.',
            'category.required' => 'Kategori menu wajib dipilih.',
            'category.in' => 'Kategori menu tidak valid.',
            'description.required' => 'Deskripsi menu wajib diisi.',
            'price.required' => 'Harga menu wajib diisi.',
            'price.integer' => 'Harga harus berupa angka bulat.',
            'price.min' => 'Harga minimal 0.',
            'serving.required' => 'Jenis penyajian wajib dipilih.',
            'serving.in' => 'Jenis penyajian tidak valid.',
            'image.required' => 'Gambar menu wajib diunggah.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
