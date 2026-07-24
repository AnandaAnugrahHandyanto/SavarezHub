<?php

namespace App\Http\Requests\Server;

use Illuminate\Foundation\Http\FormRequest;

class RegisterServerRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'ip_address' => ['required', 'ipv4'],
            'ssh_port' => ['integer', 'min:1', 'max:65535'],
        ];
    }
}
