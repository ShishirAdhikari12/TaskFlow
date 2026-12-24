<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTaskRequest extends FormRequest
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
            "name" => ['required', 'max:225'],
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
            'image_crop' => ['nullable', 'array:x,y,width,height'],
            'image_crop.x' => ['required_with:image_crop', 'integer', 'min:0'],
            'image_crop.y' => ['required_with:image_crop', 'integer', 'min:0'],
            'image_crop.width' => ['required_with:image_crop', 'integer', 'min:1'],
            'image_crop.height' => ['required_with:image_crop', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
            "due_date" => ['nullable', 'date', 'after_or_equal:today',],
            'project_id'=> ['required', 'exists:projects,id'],
            'assigned_user_id'=>['required', 'exists:users,id'],
            'status' => ['required', Rule::in(['pending', 'in_progress', 'completed'])],
            'priority' => ['required', Rule::in(['high', 'medium', 'low'])],
        ];
    }
}
