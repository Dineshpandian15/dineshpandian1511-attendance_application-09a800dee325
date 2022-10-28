<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAttendanceRequest extends FormRequest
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
            //
            'date' => 'required',
            'description' => 'required',
            'project' => 'required',
            'task' => 'required',
            'choose_time' => 'required'
        ];
    }

    public function messages()
    {
        return [
            'date.required' => 'Enter date',
            'description.required' => 'Enter description',
            'project.required' => 'Enter project name',
            'task.required' => 'Enter Task name',
            'choose_time.required' => 'Enter time'
        ];
    }
}
