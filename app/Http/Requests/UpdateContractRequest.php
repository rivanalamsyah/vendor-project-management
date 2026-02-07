<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateContractRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $contractId = $this->route('contract') ? $this->route('contract')->id : null;

        return [
            'contract_number' => 'sometimes|required|string|unique:contracts,contract_number,' . $contractId,
            'title' => 'sometimes|required|string|max:255',
            'value' => 'sometimes|required|numeric|min:0',
            'start_date' => 'sometimes|required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'sometimes|required|string',
        ];
    }
}
