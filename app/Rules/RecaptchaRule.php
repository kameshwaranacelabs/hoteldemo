<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use App\Services\RecaptchaService;

class RecaptchaRule implements Rule
{
    protected RecaptchaService $service;
    protected string $messageText = 'reCAPTCHA verification failed.';

    public function __construct(RecaptchaService $service = null)
    {
        $this->service = $service ?? app(RecaptchaService::class);
    }

    public function passes($attribute, $value): bool
    {

        $result = $this->service->verify((string) $value, request()->ip());

        if (! $result['ok']) {

            $this->messageText = 'Please complete the reCAPTCHA verification.';
            return false;
        }
        return true;
    }

    public function message(): string
    {
        return $this->messageText;
    }
}
