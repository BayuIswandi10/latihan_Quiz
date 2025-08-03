<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'name'=>['required','max:100'],
            'alamat'=>['required'],
            'score'=>['required'],
            'teacher_id'=>['required'],
            'activity_ids'=>['required','array','min:2'],
            'pas_foto' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ];
    }
}
