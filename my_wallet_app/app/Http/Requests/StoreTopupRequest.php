<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreTopupRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check();
    }

    public function rules()
    {
        return [
            'amount' => 'required|numeric|min:1000|max:10000000',
            'payment_method' => 'required|string|max:50',
            'notes' => 'nullable|string|max:500',
        ];
    }

    public function messages()
    {
        return [
            'amount.required' => 'Jumlah topup harus diisi',
            'amount.numeric' => 'Jumlah topup harus berupa angka',
            'amount.min' => 'Jumlah topup minimal Rp 1.000',
            'amount.max' => 'Jumlah topup maksimal Rp 10.000.000',
            'payment_method.required' => 'Metode pembayaran harus dipilih',
            'notes.max' => 'Catatan maksimal 500 karakter',
        ];
    }
}
