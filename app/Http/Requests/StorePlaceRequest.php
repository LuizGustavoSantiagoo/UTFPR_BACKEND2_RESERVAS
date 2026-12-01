<?php

namespace App\Http\Requests;

use App\Enums\Role;
use App\Models\Place;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePlaceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->role === Role::Admin;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var Place|null $place */
        $place = $this->route('place');

        return [
            'block_id' => ['required', 'integer', 'exists:block,id'],
            'parent_id' => ['nullable', 'integer', 'exists:place,id', Rule::notIn([$place?->id])],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:10000'],
            'min_advance_minutes' => ['nullable', 'integer', 'min:0'],
            'max_advance_days' => ['nullable', 'integer', 'min:1', 'max:365'],
            'max_slots_per_reservation' => ['nullable', 'integer', 'min:1', 'max:127'],
            'is_reservable' => ['boolean'],
            'is_active' => ['boolean'],
            'photos' => ['nullable', 'array', 'max:5'],
            'photos.*' => ['mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'block_id.required' => 'Selecione o bloco.',
            'block_id.exists' => 'O bloco selecionado não existe.',
            'parent_id.exists' => 'O ambiente pai selecionado não existe.',
            'parent_id.not_in' => 'Um ambiente não pode ser pai de si mesmo.',
            'name.required' => 'Informe o nome do lugar.',
            'name.max' => 'O nome deve ter no máximo 255 caracteres.',
            'type.required' => 'Informe o tipo do lugar.',
            'capacity.integer' => 'A capacidade deve ser um número inteiro.',
            'capacity.min' => 'A capacidade deve ser de pelo menos 1.',
            'max_advance_days.max' => 'A antecedência máxima não pode passar de 365 dias.',
            'photos.max' => 'Envie no máximo 5 fotos.',
            'photos.*.mimes' => 'Apenas arquivos jpg,jpeg,png são aceitos.',
            'photos.*.max' => 'Cada foto pode ter no máximo 2 MB.',
        ];
    }
}
