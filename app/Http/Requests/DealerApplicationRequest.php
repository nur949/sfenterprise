<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DealerApplicationRequest extends FormRequest
{
    public const MOBILE = '/^(?:\+?88)?01[3-9]\d{8}$/';

    public function authorize(): bool
    {
        return true;
    }

    /** On a validation error, return to the form rather than the top of the page. */
    protected function getRedirectUrl()
    {
        return url()->previous().'#apply';
    }

    public function rules(): array
    {
        $document = ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'mimetypes:image/jpeg,image/png,image/webp,application/pdf', 'max:5120'];
        $mobile = ['required', 'string', 'regex:'.self::MOBILE];

        return [
            'business_name' => 'required|string|max:150',
            'business_address' => 'required|string|max:255',
            'owner_name' => 'required|string|max:120',
            'phone' => $mobile,
            'other_brands' => 'nullable|string|max:255',
            'bank_name' => 'required|string|max:120',
            'bank_branch' => 'required|string|max:120',
            'account_name' => 'required|string|max:120',
            'account_number' => ['required', 'string', 'regex:/^[0-9\-\s]{6,30}$/'],
            'routing_number' => ['nullable', 'string', 'regex:/^\d{9}$/'],
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:min_width=150,min_height=150'],
            'trade_license' => $document,
            'nid' => $document,
            'has_nearby_dealer' => 'required|boolean',
            'nearby_dealer_location' => 'required_if:has_nearby_dealer,1|nullable|string|max:255',
            'experience' => 'required|string|max:60',
            'nominee1_name' => 'required|string|max:120',
            'nominee1_phone' => $mobile,
            'nominee1_address' => 'required|string|max:255',
            'nominee2_name' => 'required|string|max:120',
            'nominee2_phone' => $mobile,
            'nominee2_address' => 'required|string|max:255',
            'agree' => 'accepted',
            // Spam trap: real visitors never see or fill this field.
            'website' => 'prohibited',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute দিন।',
            'required_if' => ':attribute দিন।',
            'max' => ':attribute অনেক বড় হয়েছে।',
            'phone.regex' => 'সঠিক মোবাইল নম্বর দিন, যেমন 01712345678।',
            'nominee1_phone.regex' => 'নমিনির সঠিক মোবাইল নম্বর দিন।',
            'nominee2_phone.regex' => 'নমিনির সঠিক মোবাইল নম্বর দিন।',
            'account_number.regex' => 'সঠিক একাউন্ট নম্বর দিন।',
            'routing_number.regex' => 'রাউটিং নম্বর ৯ সংখ্যার হয়।',
            'photo.image' => 'ছবি JPG, PNG বা WEBP হতে হবে।',
            'photo.mimes' => 'ছবি JPG, PNG বা WEBP হতে হবে।',
            'photo.max' => 'ছবি ২ MB এর মধ্যে হতে হবে।',
            'photo.dimensions' => 'ছবিটি খুব ছোট, আরও পরিষ্কার ছবি দিন।',
            'trade_license.mimes' => 'ট্রেড লাইসেন্স ছবি (JPG, PNG) বা PDF হতে হবে।',
            'trade_license.mimetypes' => 'ট্রেড লাইসেন্স ছবি (JPG, PNG) বা PDF হতে হবে।',
            'trade_license.max' => 'ট্রেড লাইসেন্স ৫ MB এর মধ্যে হতে হবে।',
            'nid.mimes' => 'এন আই ডি ছবি (JPG, PNG) বা PDF হতে হবে।',
            'nid.mimetypes' => 'এন আই ডি ছবি (JPG, PNG) বা PDF হতে হবে।',
            'nid.max' => 'এন আই ডি ৫ MB এর মধ্যে হতে হবে।',
            'agree.accepted' => 'তথ্যগুলো সঠিক কিনা নিশ্চিত করুন।',
        ];
    }

    public function attributes(): array
    {
        return [
            'business_name' => 'প্রতিষ্ঠানের নাম',
            'business_address' => 'প্রতিষ্ঠানের ঠিকানা',
            'owner_name' => 'মালিকের নাম',
            'phone' => 'মোবাইল নম্বর',
            'other_brands' => 'অন্য কোম্পানির নাম',
            'bank_name' => 'ব্যাংকের নাম',
            'bank_branch' => 'ব্যাংকের ব্রাঞ্চ',
            'account_name' => 'একাউন্টের নাম',
            'account_number' => 'একাউন্ট নম্বর',
            'routing_number' => 'রাউটিং নম্বর',
            'photo' => 'পাসপোর্ট সাইজের ছবি',
            'trade_license' => 'ট্রেড লাইসেন্স',
            'nid' => 'এন আই ডি',
            'has_nearby_dealer' => 'আশেপাশে ডিলার আছে কি না',
            'nearby_dealer_location' => 'ডিলার কোথায় আছে',
            'experience' => 'ব্যাটারি ব্যবসার অভিজ্ঞতা',
            'nominee1_name' => 'প্রথম নমিনির নাম',
            'nominee1_phone' => 'প্রথম নমিনির মোবাইল',
            'nominee1_address' => 'প্রথম নমিনির ঠিকানা',
            'nominee2_name' => 'দ্বিতীয় নমিনির নাম',
            'nominee2_phone' => 'দ্বিতীয় নমিনির মোবাইল',
            'nominee2_address' => 'দ্বিতীয় নমিনির ঠিকানা',
        ];
    }
}
