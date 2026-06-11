<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class StoreCampaignRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isRole('admin') || $this->user()?->isRole('fundraiser');
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:campaign_categories,id'],
            'title' => ['required', 'string', 'max:180'],
            'short_description' => ['required', 'string', 'max:300'],
            'story' => ['required', 'string', 'max:10000'],
            'target_amount' => ['required', 'numeric', 'min:10000', 'max:1000000000'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'gallery' => ['nullable', 'array'],
            'gallery.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'supporting_document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'location' => ['required', 'string', 'max:120'],
            'usage_plan' => ['nullable', 'string', 'max:4000'],
            'bank_name' => ['nullable', 'string', 'max:80'],
            'bank_account_number' => ['nullable', 'string', 'max:80'],
            'bank_account_name' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', 'in:draft,pending,active,completed,rejected'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $story = (string) $this->story;
        if ($this->filled('usage_plan')) {
            $story .= "\n\nRencana Penggunaan Dana:\n".strip_tags((string) $this->usage_plan);
        }
        if ($this->filled('bank_name') || $this->filled('bank_account_number') || $this->filled('bank_account_name')) {
            $story .= "\n\nRekening Pencairan:\n".strip_tags((string) $this->bank_name).' - '.strip_tags((string) $this->bank_account_number).' a.n. '.strip_tags((string) $this->bank_account_name);
        }

        $this->merge([
            'title' => strip_tags((string) $this->title),
            'story' => $story,
            'location' => Str::of((string) $this->location)->stripTags()->trim()->value() ?: 'Sumatera Selatan',
        ]);
    }
}
