<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class LessonAttemptRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'score'                      => ['required', 'integer', 'min:0', 'max:100'],
            'answers'                    => ['required', 'array', 'min:1'],
            'answers.*.question_id'      => ['required', 'integer', 'exists:questions,id'],
            'answers.*.given_answer'     => ['required', 'string', 'in:a,b,c,d,true,false'],
            'answers.*.is_correct'       => ['required', 'boolean'],
            'answers.*.time_seconds'     => ['nullable', 'integer', 'min:0'],
        ];
    }
}
