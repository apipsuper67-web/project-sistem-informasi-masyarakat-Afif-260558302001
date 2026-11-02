<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLaporanRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->role === 'warga';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:150'],
            'kategori_id' => ['required', Rule::exists('kategoris', 'id')->where('is_active', true)],
            'deskripsi' => ['required', 'string', 'min:20', 'max:10000'],
            'lokasi' => ['required', 'string', 'max:500'],
            'latitude' => ['required', 'numeric', 'between:-11,6.2'],
            'longitude' => ['required', 'numeric', 'between:95,141'],
            'foto' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,mp4,mov', 'extensions:jpg,jpeg,png,webp,mp4,mov', 'max:10240'],
            'is_anonymous' => ['sometimes', 'boolean'],
            'website' => ['prohibited'],
        ];
    }
}
