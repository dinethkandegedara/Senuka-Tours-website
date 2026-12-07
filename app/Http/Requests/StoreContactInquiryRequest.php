<?php

namespace App\Http\Requests;

use App\Models\ContactInquiry;
use App\Rules\RecaptchaV2Rule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreContactInquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email:rfc', 'max:180'],
            'phone' => ['required', 'string', 'min:7', 'max:50', 'regex:/^[+\d][\d\s\-\(\)\.]{6,49}$/'],
            'subject' => ['required', 'string', Rule::in(ContactInquiry::SUBJECTS)],
            'travel_date' => ['nullable', 'date', 'after_or_equal:today'],
            'travellers' => ['nullable', 'integer', 'min:1', 'max:100'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
            'consent' => ['accepted'],
            'website_url' => ['nullable', 'string', 'max:255'], // Honeypot
            'g-recaptcha-response' => RecaptchaV2Rule::isEnabled() ? ['required', new RecaptchaV2Rule()] : ['nullable'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Please enter your full name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'phone.required' => 'Please enter your phone or WhatsApp number.',
            'phone.regex' => 'Please enter a valid Sri Lankan or international phone number.',
            'subject.required' => 'Please select the type of enquiry.',
            'subject.in' => 'Please select a valid enquiry type.',
            'travel_date.after_or_equal' => 'Preferred travel date cannot be in the past.',
            'travellers.integer' => 'Number of travellers must be a whole number.',
            'travellers.min' => 'Number of travellers must be at least 1.',
            'message.required' => 'Please tell us about your travel plans or question.',
            'message.min' => 'Please share a few more details so we can assist you properly.',
            'consent.accepted' => 'Please confirm that Senuka Tours may use your information to respond to this enquiry.',
            'g-recaptcha-response.required' => 'Please complete the "I\'m not a robot" reCAPTCHA verification.',
        ];
    }
}
