<?php

    namespace App\Http\Requests;

    use Illuminate\Contracts\Validation\ValidationRule;
    use Illuminate\Foundation\Http\FormRequest;

    class TaskRequest extends FormRequest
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
            return [
                'title'       => 'required|string|min:3|max:255',
                'description' => 'nullable|string|max:1000',
                'status'      => 'boolean',
                'person_id'   => 'nullable|exists:people,id',
                'person_ids'   => 'nullable|array',
                'person_ids.*' => 'exists:people,id',
            ];
        }
        public function messages(): array
        {
            return [
                'title.required' => 'Dê um nome para a tarefa',
                'status.boolean' => 'O status deve ser verdadeiro ou falso.',
            ];
        }
    }
