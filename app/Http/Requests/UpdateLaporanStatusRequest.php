<?php

namespace App\Http\Requests;

use App\Models\Laporan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateLaporanStatusRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = $this->user();
        $laporan = $this->route('laporan');

        if ($user === null || ! $laporan instanceof Laporan) {
            return false;
        }

        return $user->role === 'admin'
            || ($user->role === 'petugas'
                && $user->instansi_id !== null
                && (int) $laporan->instansi_id === (int) $user->instansi_id);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', 'string', Rule::in(array_keys(Laporan::STATUSES))],
            'catatan' => ['nullable', 'required_if:status,ditolak', 'string', 'max:2000'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $laporan = $this->route('laporan');

                if (! $laporan instanceof Laporan || $validator->errors()->has('status')) {
                    return;
                }

                if (! $laporan->canTransitionTo($this->string('status')->toString())) {
                    $validator->errors()->add('status', 'Status laporan tidak dapat diubah ke pilihan tersebut.');
                }
            },
        ];
    }
}
