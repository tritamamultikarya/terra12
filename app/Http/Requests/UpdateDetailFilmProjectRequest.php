<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDetailFilmProjectRequest extends FormRequest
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
            'ambil' => 'required',
            'produksi' => 'required',
            'sisa' => 'required',
            'gagal' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'required' => ':attribute masih kosong.',
        ];
    }
}
