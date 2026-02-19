<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBeneficiaryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // Normalize Arabic digits -> English and strip non-digits
        $nid = strtr((string)$this->input('national_id', ''), '٠١٢٣٤٥٦٧٨٩', '0123456789');
        $nid = preg_replace('/\D/', '', $nid);

        $phone = strtr((string)$this->input('phone', ''), '٠١٢٣٤٥٦٧٨٩', '0123456789');
        $phone = preg_replace('/\D/', '', $phone);

        $this->merge([
            'national_id' => $nid,
            'phone'       => $phone,
        ]);
    }

    public function rules(): array
    {
        return [
            'full_name'      => ['required','string','max:150'],
            'national_id'    => ['required','digits:9'],
            'phone'          => ['required','digits:10'],
            'birth_date'     => ['required','date','before:today'],
            'governorate'    => ['required','string','max:100'],
            'family_members' => ['required','integer','min:1','max:11'],
        ];
    }

    public function messages(): array
    {
        return [
            'national_id.digits' => 'رقم الهوية يجب أن يتكون من 9 أرقام.',
            'phone.digits'       => 'رقم الجوال يجب أن يتكون من 10 أرقام.',
            'family_members.max' => 'الحد الأقصى لعدد الأفراد هو 11.',
            'birth_date.before'  => 'تاريخ الميلاد يجب أن يكون قبل اليوم.',
        ];
    }
}
