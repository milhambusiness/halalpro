<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $productOptions = array_keys((array) __('landing.form.product_options'));
        $schemeOptions = array_unique(array_merge(
            array_keys((array) __('landing.form.scheme_options')),
            ['Self Declare', 'Self Declare Mandiri', 'Self Declare Fasilitasi']
        ));

        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'business_name' => ['nullable', 'string', 'max:160'],
            'whatsapp' => [
                'required',
                'string',
                'max:30',
                'regex:/^(\+?62|0)[\s\-().]*8[1-9][0-9\s\-().]{6,16}$/',
            ],
            'product_type' => ['required', 'string', Rule::in($productOptions)],
            'scheme_interest' => ['required', 'string', Rule::in($schemeOptions)],
            'message' => ['nullable', 'string', 'max:1000'],
            'consent' => ['accepted'],
            'utm_source' => ['nullable', 'string', 'max:120'],
            'utm_medium' => ['nullable', 'string', 'max:120'],
            'utm_campaign' => ['nullable', 'string', 'max:120'],
            'website_url' => ['nullable', 'string', 'max:255'],
        ];
    }

    protected function getRedirectUrl(): string
    {
        return rtrim(route('home'), '/').'/#penawaran';
    }
}
