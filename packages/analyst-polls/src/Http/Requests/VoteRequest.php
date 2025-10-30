<?php

declare(strict_types=1);

namespace TradeEngine\AnalystPolls\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return config('analyst-polls.guest_voting_enabled') || $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'choice' => ['required', 'string', 'in:agree,disagree'],
        ];
    }

    public function messages(): array
    {
        return [
            'choice.required' => 'Please select either agree or disagree.',
            'choice.in' => 'Invalid choice. Please select either agree or disagree.',
        ];
    }
}
