<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'max:255', 'unique:registrations,email'],
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'regex:/^01[0-9]{9}$/'],
            'university' => ['required', 'string', 'max:255'],
            'major' => ['required', 'string', 'max:255'],
            'academic_year' => ['required', 'in:freshman,sophomore,junior,senior,graduate'],
            'governorate' => ['required', 'in:cairo,giza,alexandria,port_said,suez,ismailia,damietta,dakahlia,sharqia,qalyubia,kafr_el_sheikh,gharbia,monufia,beheira,fayoum,beni_suef,minya,asyut,sohag,qena,luxor,aswan,red_sea,new_valley,matrouh,north_sinai,south_sinai'],
            'subscription' => ['required', 'in:daypass,full,premium,elite,mock'],
            'items' => ['required', 'array', 'min:1'],
            'items.*' => ['required', 'in:day1,day2,break1,break2,book,mock1,mock2'],
            'payment_screenshot' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered.',
            'full_name.required' => 'Full name is required.',
            'phone.required' => 'Phone number is required.',
            'phone.regex' => 'Please enter a valid Egyptian phone number (01XXXXXXXXX).',
            'university.required' => 'University name is required.',
            'major.required' => 'Faculty/Major is required.',
            'academic_year.required' => 'Academic year is required.',
            'governorate.required' => 'Governorate is required.',
            'subscription.required' => 'Subscription type is required.',
            'items.required' => 'Please select at least one item.',
            'items.min' => 'Please select at least one item.',
            'payment_screenshot.required' => 'Payment screenshot is required.',
            'payment_screenshot.file' => 'Payment screenshot must be a file.',
            'payment_screenshot.mimes' => 'Payment screenshot must be a JPG, JPEG, PNG, or PDF file.',
            'payment_screenshot.max' => 'Payment screenshot must not exceed 10MB.',
            'comment.max' => 'Comment must not exceed 1000 characters.',
        ];
    }
}
