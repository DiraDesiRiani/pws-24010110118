<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rule = $this->isMethod('put') ? 'required' : 'sometimes';
        $cityId = $this->route('city')->id;

        return [
            'province_id' => [$rule, 'integer', Rule::exists('provinces', 'id')->whereNull('deleted_at')],
            'code' => [$rule, 'string', 'max:10', Rule::unique('cities', 'code')->ignore($cityId)],
            'name' => [$rule, 'string', 'max:100'],
        ];
    }
}