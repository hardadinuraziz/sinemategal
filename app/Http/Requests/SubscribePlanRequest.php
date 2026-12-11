<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubscribePlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string>|string>
     */
    public function rules(): array
    {
        return [
            'plan_code' => ['required', 'string', 'in:cilik_1m,wasgitel_3m,lakalaka_1y'],
            'payment_method' => ['required', 'string', 'in:dompet_bahari,qris,tf_bca,tf_bri,tf_mandiri,tf_bni'],
        ];
    }
}
