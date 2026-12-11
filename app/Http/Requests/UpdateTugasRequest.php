<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTugasRequest extends FormRequest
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
            'mata_kuliah' => ['required', 'string', 'max:100'],
            'judul' => ['required', 'string', 'max:150'],
            'deadline' => ['required', 'date'],
            'kesulitan' => ['required', 'integer', 'between:1,3'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'mata_kuliah.required' => 'Mata kuliah wajib diisi.',
            'mata_kuliah.max' => 'Mata kuliah maksimal 100 karakter.',
            'judul.required' => 'Judul tugas wajib diisi.',
            'judul.max' => 'Judul tugas maksimal 150 karakter.',
            'deadline.required' => 'Deadline wajib diisi.',
            'deadline.date' => 'Deadline harus berupa tanggal yang valid.',
            'kesulitan.required' => 'Kesulitan wajib dipilih.',
            'kesulitan.integer' => 'Kesulitan harus berupa angka.',
            'kesulitan.between' => 'Kesulitan harus bernilai 1 (Mudah), 2 (Sedang), atau 3 (Sulit).',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'mata_kuliah' => 'mata kuliah',
            'judul' => 'judul',
            'deadline' => 'deadline',
            'kesulitan' => 'kesulitan',
        ];
    }
}
