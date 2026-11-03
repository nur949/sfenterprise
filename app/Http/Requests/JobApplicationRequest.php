<?php

namespace App\Http\Requests;

use App\Models\JobApplication;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Full application for a circular, or the short CV drop form (route name decides which). */
class JobApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function isCvDrop(): bool
    {
        return $this->routeIs('careers.cv-drop');
    }

    /** On a validation error, return to the form itself rather than the top of the page. */
    protected function getRedirectUrl()
    {
        return url()->previous().($this->isCvDrop() ? '#cv-drop' : '#apply');
    }

    public function rules(): array
    {
        $cv = ['required', 'file', 'mimes:pdf,doc,docx', 'mimetypes:application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/zip,application/octet-stream', 'max:5120'];
        $common = [
            'name' => 'required|string|max:120',
            'phone' => ['required', 'string', 'regex:/^(?:\+?88)?01[3-9]\d{8}$/'],
            'email' => 'nullable|email:rfc|max:150',
            'message' => 'nullable|string|max:3000',
            'cv' => $cv,
            // Spam trap: real visitors never see or fill this field.
            'website' => 'prohibited',
        ];

        if ($this->isCvDrop()) {
            return $common + ['position' => 'required|string|max:150'];
        }

        return $common + [
            'date_of_birth' => 'nullable|date|before:-15 years|after:-80 years',
            'gender' => ['nullable', Rule::in(array_keys(JobApplication::GENDERS))],
            'address' => 'required|string|max:255',
            'education' => ['required', Rule::in(JobApplication::EDUCATION)],
            'institution' => 'nullable|string|max:150',
            'experience_years' => 'required|integer|min:0|max:50',
            'current_company' => 'nullable|string|max:150',
            'expected_salary' => 'nullable|string|max:60',
            'agree' => 'accepted',
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Enter a valid Bangladeshi mobile number, e.g. 01712345678.',
            'cv.mimes' => 'Upload your CV as a PDF or Word file.',
            'cv.max' => 'The CV must be 5 MB or smaller.',
            'agree.accepted' => 'Please confirm the information is correct.',
            'date_of_birth.before' => 'Please enter a valid date of birth.',
        ];
    }
}
