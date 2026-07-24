<?php

namespace App\Http\Requests\Server;

use Illuminate\Foundation\Http\FormRequest;

class UpdateServerRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'ip_address' => ['sometimes', 'ipv4'],
            'ssh_port' => ['sometimes', 'integer', 'min:1', 'max:65535'],
        ];
    }
}
