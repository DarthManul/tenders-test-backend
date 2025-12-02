<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TenderIndexRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'offset' => $this->offset ?? 0,
            'limit' => $this->limit ?? 100,
        ]);
    }

    public function rules(): array
    {
        return [
            'offset' => 'integer|min:0',
            'limit' => 'integer|min:1',
            'date' => 'date|date_format:Y-m-d|nullable',
            'name' => 'string|nullable',
        ];
    }
}
