<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TeachingMaterialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $isUpdate = $this->route('teaching_material') !== null;

        return [
            'study_program_id' => ['required', 'exists:study_programs,id'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('teaching_materials', 'slug')->ignore($this->route('teaching_material')?->id)],
            'level' => ['nullable', Rule::in(config('portal.levels'))],
            'subject' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:2000'],
            'file' => $isUpdate
                ? ['nullable', 'file', 'mimes:pdf,docx,pptx', 'max:10240']
                : ['required', 'file', 'mimes:pdf,docx,pptx', 'max:10240'],
            'file_type' => ['nullable', Rule::in(config('portal.file_types'))],
            'is_published' => ['boolean'],
        ];
    }
}
