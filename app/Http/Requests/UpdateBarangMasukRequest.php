<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBarangMasukRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'barang' => 'required',
            'opsi' => 'required',
            'alamat' => 'required',
            'jumlah' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'required' => ':attribute masih kosong.',
        ];
    }
}
