<?php

namespace App\Http\Requests;

use App\Enums\TenderStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TenderStoreRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'string|min:1|max:255',
            'number' => 'string|min:1|max:255|unique:tenders,number',
            'status' => Rule::enum(TenderStatus::class),
            'updated_at' => 'date:Y-m-d|nullable',
        ];
    }
}
