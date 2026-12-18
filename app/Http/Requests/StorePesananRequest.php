<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePesananRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_pelanggan' => ['nullable', 'string', 'max:100'],
            'items' => ['required', 'array', 'min:1'],
            'items.*' => ['nullable', 'integer', 'min:0', 'max:50'],
            'varian' => ['nullable', 'array'],
            'varian.*' => ['nullable', 'string', 'max:80'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $items = $this->input('items', []);
            $totalDipilih = collect($items)->filter(fn ($qty) => (int) $qty > 0)->count();

            if ($totalDipilih === 0) {
                $validator->errors()->add('items', 'Pilih minimal 1 menu dengan jumlah lebih dari 0.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'nama_pelanggan.max' => 'Nama pelanggan maksimal 100 karakter.',
            'items.required' => 'Daftar menu pesanan tidak boleh kosong.',
            'items.*.integer' => 'Jumlah menu harus berupa angka bulat.',
            'items.*.min' => 'Jumlah menu tidak boleh negatif.',
            'items.*.max' => 'Jumlah maksimal per menu adalah 50 porsi.',
        ];
    }
}