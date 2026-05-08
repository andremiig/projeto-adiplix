<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class PersonRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Pega o ID da pessoa que está na rota (se existir)
    $personId = $this->route('person') ? $this->route('person')->id : null;
        return [
           'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:people,email,' . $personId,
        ];
    }
    public function messages(): array
    {
        return [
            'email.unique' => 'Este e-mail já está cadastrado em nossa base.',
            'name.required' => 'O nome é obrigatório.',
        ];
    }
}
