<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class RecaptchaService
{
    protected string $secret;

    public function __construct()
    {
        $this->secret = (string) config('services.recaptcha.secret', '');
    }

   
    public function verify(?string $token, ?string $ip = null): array
    {
        
        if (empty($this->secret) || empty($token)) {
            return [
                'ok'   => false,
                'body' => ['error' => 'missing_credentials_or_token'],
            ];
        }

       
        $response = Http::timeout(5)->asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret'   => $this->secret,
            'response' => $token,
            'remoteip' => $ip,
        ]);

        if (! $response->ok()) {
            return [
                'ok'   => false,
                'body' => [
                    'error'  => 'recaptcha_unreachable',
                    'status' => $response->status(),
                ],
            ];
        }

        $body = $response->json();

        $success = isset($body['success']) && $body['success'] === true;

        return [
            'ok'   => $success,
            'body' => $body,
        ];
    }
}
