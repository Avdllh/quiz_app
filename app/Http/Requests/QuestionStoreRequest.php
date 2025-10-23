<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class QuestionStoreRequest extends FormRequest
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
        $rules = [
            'quiz_id' => 'required|exists:quizzes,id',
            'question_text' => 'required|string|max:1000',
            'question_type' => 'required|in:multiple_choice,true_false,short_answer,fill_in_blank',
        ];

        if ($this->question_type === 'multiple_choice') {
            $rules['options'] = 'required|array|min:2|max:4';
            $rules['options.*'] = 'required|string|max:255';
            $rules['correct_option'] = 'required|integer|min:0|max:3';
        } elseif ($this->question_type === 'true_false') {
            $rules['correct_option_tf'] = 'required|in:true,false';
        } elseif ($this->question_type === 'short_answer') {
            $rules['correct_answer'] = 'required|string|max:500';
        } elseif ($this->question_type === 'fill_in_blank') {
            $rules['question_text'] = 'required|string|max:1000|regex:/\[.*\]/'; // Must contain blanks
            $rules['correct_answer'] = 'required|string|max:500';
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'question_text.regex' => 'Fill-in-the-blank questions must contain blanks marked with [blank].',
        ];
    }
}
