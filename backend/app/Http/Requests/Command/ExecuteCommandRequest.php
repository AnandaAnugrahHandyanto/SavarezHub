<?php

namespace App\Http\Requests\Command;

use Illuminate\Foundation\Http\FormRequest;

class ExecuteCommandRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'command' => ['required', 'string'],
            'workingDirectory' => ['nullable', 'string'],
            'timeout' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
