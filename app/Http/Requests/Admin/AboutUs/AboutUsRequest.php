<?php

namespace App\Http\Requests\Admin\AboutUs;

use Illuminate\Foundation\Http\FormRequest;

class AboutUsRequest extends FormRequest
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
        return [
            'main_title_en' => 'required|string|max:255',
            'main_title_ar' => 'required|string|max:255',
            'main_description_en' => 'required|string|max:255',
            'main_description_ar' => 'required|string|max:255',
            'title_one_en' => 'required|string|max:255',
            'title_one_ar' => 'required|string|max:255',
            'description_one_ar' => 'required|string|max:255',
            'description_one_en' => 'required|string|max:255',
            'title_two_en' => 'required|string|max:255',
            'title_two_ar' => 'required|string|max:255',
            'description_two_ar' => 'required|string|max:255',
            'description_two_en' => 'required|string|max:255',
            'title_three_en' => 'required|string|max:255',
            'title_three_ar' => 'required|string|max:255',
            'description_three_ar' => 'required|string|max:255',
            'description_three_en' => 'required|string|max:255',
            'title_four_en' => 'required|string|max:255',
            'title_four_ar' => 'required|string|max:255',
            'description_four_ar' => 'required|string|max:255',
            'description_four_en' => 'required|string|max:255',
            'logo' => 'nullable|image',
            'image' => 'nullable|image',

        ];
    }
}
