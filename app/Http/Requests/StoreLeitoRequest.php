<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLeitoRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /*return [
            'nr_leito'           => 'sometimes|required|regex:/^[A-Z]\d{2}$/|unique:leitos,nr_leito',
            'nr_cpf'             => 'sometimes|required|digits:11|unique:leitos,nr_cpf',
            'bl_status_ocupacao' => 'required|boolean',
        ];*/
        return [];
    }

    protected function prepareForValidation()
    {
        // Captura da rota apenas se eles existirem na URL
        $this->merge([
            'id'  => $this->route('id'),
            'cpf' => $this->route('cpf'),
        ]);
    }

    public function messages(): array
    {
        return [
            'nr_leito.unique' => 'Este identificador de leito já está em uso.',
            'nr_leito.regex'  => 'O formato do leito deve ser LNN (Ex: A01).',
            'nr_cpf.unique'   => 'Este CPF já está vinculado a um leito ocupado.',
            'nr_cpf.digits'   => 'O CPF deve conter exatamente 11 dígitos.',
        ];
    }
}
