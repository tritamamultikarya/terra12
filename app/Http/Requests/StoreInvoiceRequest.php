<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreInvoiceRequest extends FormRequest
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
            'nomor' => 'required',
            'project' => 'required',
            'no_telp' => 'required',
            'nominal' => 'required',
            // 'po_number' => 'required',
            // 'kwitansi_number' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'required' => ':attribute masih kosong.',
        ];
    }
}
