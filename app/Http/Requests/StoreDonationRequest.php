<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDonationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'donor_name' => ['required_unless:is_anonymous,1', 'nullable', 'string', 'max:120'],
            'donor_email' => ['required', 'email', 'max:180'],
            'donor_phone' => ['nullable', 'string', 'max:30'],
            'amount' => ['required', 'numeric', 'min:10000', 'max:500000000'],
            'message' => ['nullable', 'string', 'max:500'],
            'is_anonymous' => ['nullable', 'boolean'],
            'payment_method' => ['required', Rule::in(['qris', 'gopay', 'ovo', 'dana', 'linkaja', 'bca', 'mandiri', 'bri', 'bni', 'sumselbabel'])],
            'bank_name' => ['nullable', 'string', 'max:80'],
            'account_name' => ['nullable', 'string', 'max:120'],
            'transfer_date' => ['nullable', 'date', 'before_or_equal:today'],
            'proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $paymentMethod = strtolower((string) $this->input('payment_method', 'qris'));
        $methodLabels = [
            'qris' => 'QRIS',
            'gopay' => 'GoPay',
            'ovo' => 'OVO',
            'dana' => 'DANA',
            'linkaja' => 'LinkAja',
            'bca' => 'BCA',
            'mandiri' => 'Mandiri',
            'bri' => 'BRI',
            'bni' => 'BNI',
            'sumselbabel' => 'Bank Sumsel Babel',
        ];

        $this->merge([
            'donor_name' => $this->boolean('is_anonymous') ? 'Orang Baik' : strip_tags((string) $this->donor_name),
            'message' => strip_tags((string) $this->message),
            'payment_method' => $paymentMethod,
            'bank_name' => $this->input('bank_name') ?: ($methodLabels[$paymentMethod] ?? 'QRIS'),
            'account_name' => $this->input('account_name') ?: strip_tags((string) ($this->donor_name ?: 'Donatur')),
            'transfer_date' => $this->input('transfer_date') ?: now()->toDateString(),
        ]);
    }
}
